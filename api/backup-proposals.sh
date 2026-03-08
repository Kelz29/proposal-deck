#!/bin/sh
# Backup proposals.json. Run via cron (e.g. daily) or as a deploy step.
# Usage: ./backup-proposals.sh [backup-dir]
# Retention: keeps last 30 backups by default (override with BACKUP_KEEP=30).

set -e
API_DIR="$(dirname "$0")"
BACKUP_DIR="${1:-$API_DIR/backups}"
KEEP="${BACKUP_KEEP:-30}"
FILE="$API_DIR/proposals.json"
STAMP="$(date +%Y%m%d-%H%M%S)"

mkdir -p "$BACKUP_DIR"
if [ -f "$FILE" ]; then
  cp "$FILE" "$BACKUP_DIR/proposals.$STAMP.json"
  echo "Backed up to $BACKUP_DIR/proposals.$STAMP.json"
  # Keep only last $KEEP backups
  for f in $(ls -t "$BACKUP_DIR"/proposals.*.json 2>/dev/null | tail -n +$((KEEP + 1))); do rm -f "$f"; done
fi
