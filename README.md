# VTC Express — Application Console MVC (PHP)

Application console (terminal) en architecture MVC pour un système de réservation VTC.

## Structure

```
uml/            → Les 3 livrables UML (.puml) + wireframes (.svg) des 4 écrans
models/         → Entités métier (Course, Passager, Chauffeur, Paiement, Evaluation, Notification)
controllers/    → Logique de traitement, un fichier par scénario
views/          → Fonctions d'affichage console
index.php       → Point d'entrée / menu principal console
```

## Correspondance scénarios ↔ code

| Scénario | Controller | Fonctions clés |
|---|---|---|
| 1. Commander une course | `CommandeController.php` | `estimerPrix()`, `enregistrer()`, `notifierChauffeurs()` |
| 2. Accepter une course | `AcceptationController.php` | `estDisponible()`, `assignerChauffeur()`, `notifierPassager()` |
| 3. Démarrer / Terminer | `TrajetController.php` | `demarrer()`, `terminer()` |
| 4. Payer une course | `PaiementController.php` | `effectuerPaiement()`, `genererRecu()`, `noter()` |

Le scénario 4 est déclenché **automatiquement** à la fin du scénario 3 (relation `<<include>>` dans le diagramme de cas d'utilisation).

## Prérequis

PHP 8.x en ligne de commande.

```bash
php -v
```

Si non installé (Ubuntu) :
```bash
sudo apt update
sudo apt install php-cli -y
```

## Lancer le projet

```bash
php index.php
```

**Parcours de test recommandé :**
1. `1` — Commander une course (passager)
2. `2` — Accepter la course (chauffeur)
3. `3` — Démarrer puis terminer la course → déclenche automatiquement le paiement et l'évaluation
