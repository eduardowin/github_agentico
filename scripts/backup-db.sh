#!/usr/bin/env bash
# =============================================================================
# Copia de seguridad de PostgreSQL (comprimida). Conserva los últimos 14 días.
#
# Manual:      bash scripts/backup-db.sh
# Diaria 3:00: crontab -e  →  0 3 * * * cd /opt/app && bash scripts/backup-db.sh >> backups/backup.log 2>&1
# Restaurar:   gunzip -c backups/ARCHIVO.sql.gz | docker compose -f docker-compose.prod.yml exec -T db psql -U "$DB_USER" -d "$DB_NAME"
# =============================================================================
set -euo pipefail

cd "$(dirname "$0")/.."
set -a; . ./.env; set +a

mkdir -p backups
FILE="backups/${DB_NAME}_$(date +%Y%m%d_%H%M%S).sql.gz"

docker compose -f docker-compose.prod.yml exec -T db \
  pg_dump -U "$DB_USER" -d "$DB_NAME" --no-owner | gzip > "$FILE"

find backups -name '*.sql.gz' -mtime +14 -delete
echo "Copia creada: $FILE"
