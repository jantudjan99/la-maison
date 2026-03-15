#!/bin/sh
# čekaj dok baza ne bude dostupna
until pg_isready -h database -p 5432; do
  echo "Waiting for database..."
  sleep 2
done

echo "database:5432 - accepting connections"

# startaj Symfony server na svim IP-ovima i portu 8005
exec symfony server:start --allow-http --no-tls --port=8005 --listen-ip=0.0.0.0