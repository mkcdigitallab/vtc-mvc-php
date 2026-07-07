<?php
/**
 * INDEX.PHP - Point d'entrée de l'application console MVC - VTC
 */

require_once __DIR__ . '/controllers/CommandeController.php';
require_once __DIR__ . '/controllers/AcceptationController.php';
require_once __DIR__ . '/controllers/TrajetController.php';
require_once __DIR__ . '/controllers/PaiementController.php';

function menuPrincipal(): void
{
    while (true) {
        echo "\n==================================================\n";
        echo "  VTC EXPRESS - MENU PRINCIPAL\n";
        echo "==================================================\n";
        echo "  [1] Passager  - Commander une course\n";
        echo "  [2] Chauffeur - Accepter une course\n";
        echo "  [3] Chauffeur - Démarrer / Terminer une course\n";
        echo "  [0] Quitter\n";
        echo "--------------------------------------------------\n";
        echo "Votre choix : > ";

        $choix = trim(fgets(STDIN));

        switch ($choix) {
            case '1':
                CommandeController::commanderCourse(1);
                break;
            case '2':
                AcceptationController::accepterCourse(1);
                break;
            case '3':
                $course = TrajetController::gererTrajet();
                // Scénario 4 déclenché automatiquement après la fin de course (RG4 du scénario 3)
                PaiementController::payerCourse($course);
                break;
            case '0':
                echo "\nAu revoir !\n";
                return;
            default:
                echo "Choix invalide.\n";
        }
    }
}

echo "Bienvenue dans l'application console VTC Express\n";
menuPrincipal();
