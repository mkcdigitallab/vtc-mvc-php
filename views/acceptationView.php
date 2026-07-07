<?php
/**
 * VIEW : Affichage console - Acceptation
 */

function afficherCoursesDisponibles(array $courses): void
{
    echo "\n==================================================\n";
    echo "  COURSES DISPONIBLES\n";
    echo "==================================================\n";
    foreach ($courses as $c) {
        echo "  [{$c['id']}] {$c['depart']} -> {$c['arrivee']} ({$c['prixEstime']} FCFA)\n";
    }
    echo "--------------------------------------------------\n";
}

function afficherConfirmationAcceptation(array $course, array $chauffeur): void
{
    echo "\n✔ Statut course #{$course['id']} : {$course['statut']}\n";
    echo "✔ Chauffeur assigné : {$chauffeur['nom']}\n";
    echo "==================================================\n";
}
