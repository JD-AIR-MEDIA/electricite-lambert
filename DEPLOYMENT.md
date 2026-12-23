# Électricité Lambert · AIRSITE

## Préproduction
- Branche de travail : `develop`.
- Cible finale : `https://lambert.preview.airsite.be` (activation du domaine et SSL encore en attente).
- Preview de contrôle fonctionnelle : https://0a8ulscmboz.preview.infomaniak.website/
- Le site Lambert existant et la production ne sont pas concernés.

## Protection du déploiement
Le workflow reconstitue `deploy-package/index-part-*.txt`, puis vérifie son SHA-256 avant tout accès FTPS. Le paquet présent dans GitHub doit être synchronisé avec le fichier autonome testé (26 950 128 octets) avant d'activer le déploiement. La somme attendue doit être mise à jour dans le même commit que toute évolution volontaire du paquet.

Le dépôt Lambert est public. Ne pas y enregistrer le secret du compte FTP central qui a accès à tous les répertoires AIRSITE. Privilégier un dépôt privé de déploiement AIRSITE, avec accès limité aux mainteneurs de confiance et contrôle des sources à publier. Les secrets ne doivent jamais être écrits dans le code ou les logs.

## État
- Routage et dossier de preview AIRSITE préparés sur l'hébergement.
- Publication manuelle de la version autonome vérifiée avec le simulateur et les vidéos.
- Pipeline automatique non opérationnel : source à synchroniser, accès sécurisé à raccorder et test à effectuer.
- Aucune mise en production sur `main`.

Ne pas modifier `jepassealaradio.be` ni le site Lambert existant.
