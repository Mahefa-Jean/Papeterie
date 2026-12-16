#!/usr/bin/env bash

set -Eeuo pipefail

SCRIPT_DIR="$(cd -- "$(dirname -- "${BASH_SOURCE[0]}")" && pwd)"
PROJECT_DIR="$(cd -- "$SCRIPT_DIR/.." && pwd)"

if (($# > 1)); then
    printf 'Usage: %s [chemin/vers/base.sqlite]\n' "$0" >&2
    exit 2
fi

DB_FILE="${1:-$PROJECT_DIR/database.sqlite}"
if [[ "$DB_FILE" != /* ]]; then
    DB_FILE="$PROJECT_DIR/$DB_FILE"
fi

if ! command -v sqlite3 >/dev/null 2>&1; then
    printf 'Erreur : la commande sqlite3 est requise pour initialiser la base.\n' >&2
    exit 127
fi

if [[ -d "$DB_FILE" ]]; then
    printf 'Erreur : le chemin de base est un répertoire : %s\n' "$DB_FILE" >&2
    exit 1
fi

mkdir -p -- "$(dirname -- "$DB_FILE")"

sqlite3 "$DB_FILE" <<SQL
.bail on
PRAGMA foreign_keys = ON;
BEGIN IMMEDIATE;
.read "$SCRIPT_DIR/schema.sql"
.read "$SCRIPT_DIR/seed.sql"
COMMIT;
SQL

printf 'Base SQLite initialisée : %s\n' "$DB_FILE"
