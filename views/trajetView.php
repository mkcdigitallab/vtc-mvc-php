<?php
/**
 * VIEW : Affichage console - Trajet
 */

function afficherCoursesEnRoute(array $courses): void
{
    echo "\n==================================================\n";
    echo "  MES COURSES (Chauffeur en route)\n";
    echo "==================================================\n";
    foreach ($courses as $c) {
        echo "  [{$c['id']}] {$c['depart']} -> {$c['arrivee']}\n";
    }
    echo "--------------------------------------------------\n";
}

function afficherDemarrage(int $courseId): void
{
    echo "\n✔ Course #{$courseId} : statut -> EN COURS\n";
}

function afficherFin(array $course): void
{
    echo "\n✔ Course #{$course['id']} : statut -> TERMINÉE\n";
    echo "✔ Montant définitif calculé : {$course['montantFinal']} FCFA\n";
    echo "==================================================\n";
}
