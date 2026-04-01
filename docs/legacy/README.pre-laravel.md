# HRIS Starter

This workspace is set up as a secure starting point for an HRIS backend.

## Secrets
- Keep real credentials in `.env`.
- Commit only `.env.example`.
- Never expose database passwords, API keys, or mail credentials in source files.

## Files
- `config/env.php` loads environment values.
- `config/database.php` creates the database connection from env values.
- `docs/development-stages.md` defines the delivery roadmap.

## Setup
1. Copy `.env.example` to `.env`.
2. Fill in database, mail, and app settings.
3. Point your bootstrap file at `config/database.php`.
4. Do not commit `.env` to git.
