---
title: La tâche qui échouait sous PHP 8
description: Créer le schéma de test sans croire un faux code d’erreur
sidebar:
  order: 6
---

Le verdict porte sur l'application. Il ne s'étend pas à tout l'outillage, et la matrice
d'intégration continue l'a démontré dès sa première exécution.

`php symfony doctrine:insert-sql --env=test` rend un code 1 sous PHP 8 — code 0 sous 7.4
— alors qu'il a fait tout son travail : les onze tables et leurs clés étrangères sont
créées dans les deux cas.

La mécanique est instructive et se retrouvera ailleurs :

`Doctrine_Export::exportClasses()` ouvre une transaction, émet les `CREATE TABLE` puis les
`ALTER TABLE`, et appelle `commit()`. Or **les instructions DDL de MySQL valident
implicitement** : la transaction est déjà refermée quand Doctrine la valide. PHP 7.4
laissait PDO silencieux ; PHP 8 lève une `PDOException` — « There is no active
transaction ».

```text
PDO->commit                       Doctrine/Transaction.php:417
Doctrine_Export->exportClasses    Doctrine/Export.php:1224
sfDoctrineInsertSqlTask->execute  sfDoctrineInsertSqlTask.class.php:57
```

Le défaut est dans une dépendance vendue, pas dans le code du projet. L'intégration
continue asserte donc le **résultat** — la présence effective des tables — plutôt que le
code de sortie de la tâche. Tolérer le code sans vérifier le schéma laisserait passer une
base réellement incomplète.

C'était **le premier élément connu à corriger avant une migration réelle**. Il l'est.

`musiqueapproximative:build-test-schema` — sous `src/lib/task/` — enveloppe désormais la
tâche de Doctrine : elle exécute le travail, ne tolère que l'exception « There is no active
transaction », et **vérifie la présence effective des tables avant de rendre 0**. Toute autre
erreur est propagée, et un schéma réellement incomplet fait échouer, quelle que soit la
version de PHP.

On ne corrige pas Doctrine lui-même : `src/vendor` est ignoré par git et réinstallé à
chaque `composer install`, un correctif y serait perdu au premier déploiement.

Le contournement qui vivait dans `tests.yml` a disparu au profit de cette tâche. Il ne
couvrait qu'un poste de travail sur deux : `make test-init` lançait la même tâche sans
garde, et un développeur voyait échouer sous PHP 8 ce que l'intégration continue voyait
réussir. Les deux appelants ont maintenant le même comportement.

Le garde a été éprouvé par l'échec avant d'être déclaré bon, comme la matrice l'avait été :
table `post` retirée à la main, la tâche rend 1 en la nommant.
