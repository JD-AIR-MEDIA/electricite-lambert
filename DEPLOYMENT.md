# Électricité Lambert · AIRSITE

Site premium Électricité Lambert, piloté par AIRSITE.

## Branches
- `develop` → préproduction `https://lambert.preview.airsite.be`
- `main` → production après validation

## Déploiement
Le workflow GitHub Actions reconstruit le paquet de preview depuis `deploy-package/` puis le déploie par FTPS vers un compte Infomaniak limité au dossier Lambert.

Secrets requis :
- `INFOMANIAK_FTP_HOST`
- `INFOMANIAK_FTP_USER`
- `INFOMANIAK_FTP_PASSWORD`
