<?php
/**
 * VIEW : Affichage console - Commande
 */

function afficherEstimation(float $distance, float $prix): void
{
    echo "\n--------------------------------------------------\n";
    echo "  Distance estimée : {$distance} km\n";
    echo "  Prix estimé : {$prix} FCFA\n";
    echo "--------------------------------------------------\n";
}

function afficherConfirmationCommande(array $course): void
{
    echo "\n✔ Course #{$course['id']} enregistrée - Statut : {$course['statut']}\n";
    echo "==================================================\n";
}
