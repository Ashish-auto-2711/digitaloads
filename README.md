# Digitaloads

Digitaloads is a PHP-based digital products and services platform with customer, admin, authentication, checkout, partner, resource, messaging, and order-management areas.

## Repository hygiene

This repository contains application source only. Runtime secrets belong in environment configuration and must never be committed. Generated dependency directories and local database exports are intentionally ignored.

## Structure

```text
admin/        Administrative dashboards and management workflows
client/       Customer-facing account pages
config/       Runtime configuration adapters
includes/     Shared authentication, security, database, and UI helpers
database/     Schema and import utilities
assets/       CSS and JavaScript assets
```

## Local setup

Configure PHP and the required database/service credentials using a local `.env` or hosting-provider secret manager. Start the application through the PHP runtime or the deployment environment appropriate for the project.

```bash
cp .env.example .env
# fill local values, then configure your PHP web server
```

Do not use production credentials for local development. Review authentication, checkout, database, and admin changes with extra care.

## Security

If a credential was ever included in an archive or commit, rotate it immediately at the provider. Report vulnerabilities privately and do not include secrets or personal data in issues.

## Deployment notes

The application expects server-side PHP execution, database connectivity, and configured third-party services. Validate `.htaccess`, callback URLs, session handling, and file permissions in a staging environment before production deployment.
