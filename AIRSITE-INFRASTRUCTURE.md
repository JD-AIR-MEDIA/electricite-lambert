# AIRSITE · Infrastructure de preview

## Objectif
Ne plus créer manuellement un sous-domaine dans Infomaniak pour chaque nouveau client.

## Architecture cible

- `*.preview.airsite.be` -> `/sites/airsite-platform/router/`
- `/sites/airsite-platform/previews/<slug>/` -> contenu de chaque preview
- `app.airsite.be` -> `/sites/airsite-platform/app/`
- `airsite.be` -> `/sites/airsite-platform/public/`

Le routeur lit le host demandé :
- `lambert.preview.airsite.be` -> `/previews/lambert/`
- `mc-pao.preview.airsite.be` -> `/previews/mc-pao/`
- etc.

## Compte technique
Créer une seule identité FTP/FTPS `airsite_deploy` limitée à :
`/sites/airsite-platform/`

Les dépôts clients utilisent ensuite des secrets d'organisation :
- `AIRSITE_FTP_HOST`
- `AIRSITE_FTP_USER`
- `AIRSITE_FTP_PASSWORD`

Chaque dépôt ne change que son slug de preview.

## Lambert
Le workflow `develop` déploie dans :
`previews/lambert/`

## Important
Ne pas toucher à `jepassealaradio.be`.
