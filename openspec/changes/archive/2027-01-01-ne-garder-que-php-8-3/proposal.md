## Why

La production sert PHP 8.3 depuis le 2026-08-29. La suite tournait encore sous 7.4, 8.1 et
8.2, des versions gardées pour préparer cette montée. Le conteneur de développement était
resté en 7.4, sur un système dont les paquets ne sont plus corrigés.

Tristan a tranché le 2027-01-01 : on ne garde que 8.3.

## What Changes

- La suite de tests et les contrôles de la CI tournent sous 8.3 seule.
- `src/composer.json` déclare `~8.3.0`. Composer refuse les autres versions.
- Le conteneur de développement part de `php:8.3.33`, sur Debian 12.
- Deux fonctions de date dépréciées, `strptime` et `strftime`, quittent le flux RSS et la page
  d'un morceau. Leur avertissement cassait le flux dans le conteneur.
- Revenir à 7.4 demande désormais d'élargir la contrainte et de remettre 7.4 dans la suite.

**Le contrat public n'est pas concerné.** Aucune route ni aucun format ne change.

## Capabilities

### Modified Capabilities

- `compatibilite-php-8` : la version visée n'est exercée que pendant une montée, et
  l'ancienne est retirée une fois la montée faite.

## Hors périmètre

- Monter `symfony/process` en 6 ou 7, que 8.3 permet désormais.
- Retirer du code les précautions écrites pour 7.4.
