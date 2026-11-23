"""Lädt den Inhalt von public/ per SFTP auf IONOS.

Zugangsdaten aus .env.local (siehe .env.example), nie im Repo.

    python -I tools/deploy.py            # hochladen (nur geänderte Dateien)
    python -I tools/deploy.py --dry-run  # nur anzeigen, was hochgeladen würde
    python -I tools/deploy.py --all      # alles neu hochladen

Löscht auf dem Server nichts. Beim ersten Verbinden wird der Host-Schlüssel
angezeigt und in ~/.ssh/known_hosts gespeichert; ändert er sich später, bricht
das Skript ab.
"""
import os
import posixpath
import stat
import sys
from pathlib import Path

import paramiko

ROOT = Path(__file__).resolve().parent.parent
PUBLIC = ROOT / "public"
SKIP = {".DS_Store", "Thumbs.db", "desktop.ini"}
KNOWN_HOSTS = Path.home() / ".ssh" / "known_hosts"


def load_env(path: Path) -> dict:
    if not path.is_file():
        sys.exit(f"{path.name} fehlt. Vorlage: .env.example")
    env = {}
    for line in path.read_text(encoding="utf-8").splitlines():
        line = line.strip()
        if not line or line.startswith("#") or "=" not in line:
            continue
        key, val = line.split("=", 1)
        env[key.strip()] = val.strip().strip('"').strip("'")
    for key in ("SFTP_HOST", "SFTP_USER", "SFTP_PASS"):
        if not env.get(key) or "XXXX" in env[key]:
            sys.exit(f"{key} in {path.name} ist leer.")
    return env


def connect(env: dict) -> paramiko.SFTPClient:
    host, port = env["SFTP_HOST"], int(env.get("SFTP_PORT") or 22)
    client = paramiko.SSHClient()
    if KNOWN_HOSTS.is_file():
        client.load_host_keys(str(KNOWN_HOSTS))

    class Remember(paramiko.MissingHostKeyPolicy):
        def missing_host_key(self, cl, hostname, key):
            print(f"Neuer Host-Schlüssel für {hostname}: {key.get_name()} {key.fingerprint}")
            cl.get_host_keys().add(hostname, key.get_name(), key)
            KNOWN_HOSTS.parent.mkdir(parents=True, exist_ok=True)
            cl.save_host_keys(str(KNOWN_HOSTS))

    client.set_missing_host_key_policy(Remember())
    client.connect(host, port=port, username=env["SFTP_USER"], password=env["SFTP_PASS"],
                   look_for_keys=False, allow_agent=False, timeout=20)
    return client.open_sftp()


def remote_stat(sftp, path):
    try:
        return sftp.stat(path)
    except FileNotFoundError:
        return None


def ensure_dir(sftp, path, made: set, dry: bool):
    if path in ("", ".", "/") or path in made:
        return
    ensure_dir(sftp, posixpath.dirname(path), made, dry)
    st = remote_stat(sftp, path)
    if st is None:
        print(f"  + Ordner {path}")
        if not dry:
            sftp.mkdir(path)
    elif not stat.S_ISDIR(st.st_mode):
        sys.exit(f"{path} existiert auf dem Server, ist aber kein Ordner.")
    made.add(path)


def main():
    sys.stdout.reconfigure(encoding="utf-8")
    dry = "--dry-run" in sys.argv
    force = "--all" in sys.argv
    env = load_env(ROOT / ".env.local")
    base = env.get("SFTP_DIR") or "."

    files = sorted(p for p in PUBLIC.rglob("*") if p.is_file() and p.name not in SKIP)
    sftp = connect(env)
    print(f"Verbunden. Ziel: {base}  ({len(files)} Dateien lokal){'  [dry-run]' if dry else ''}")

    made, sent, skipped, total = set(), 0, 0, 0
    for p in files:
        rel = p.relative_to(PUBLIC).as_posix()
        dest = posixpath.normpath(posixpath.join(base, rel))
        st_local = p.stat()
        st_remote = None if force else remote_stat(sftp, dest)
        if st_remote and st_remote.st_size == st_local.st_size and int(st_remote.st_mtime) == int(st_local.st_mtime):
            skipped += 1
            continue
        ensure_dir(sftp, posixpath.dirname(dest), made, dry)
        print(f"  {rel}")
        if not dry:
            sftp.put(str(p), dest)
            sftp.utime(dest, (int(st_local.st_atime), int(st_local.st_mtime)))
        sent += 1
        total += st_local.st_size

    sftp.close()
    print(f"Fertig: {sent} hochgeladen ({total / 1e6:.1f} MB), {skipped} unverändert.")


if __name__ == "__main__":
    main()
