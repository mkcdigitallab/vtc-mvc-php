<?php
/**
 * CONTROLLER - Scénario 1 : "Commander une course"
 */

require_once __DIR__ . '/../models/Course.php';
require_once __DIR__ . '/../models/Notification.php';
require_once __DIR__ . '/../views/commandeView.php';

class CommandeController
{
    public static function commanderCourse(int $passagerId): ?array
    {
        echo "\nAdresse de départ : > ";
        $depart = trim(fgets(STDIN));

        echo "Adresse de destination : > ";
        $arrivee = trim(fgets(STDIN));

        echo "Distance estimée (km) : > ";
        $distance = (float) trim(fgets(STDIN));

        // RG2 : le système estime le prix (via "GPS" simulé)
        $prix = Course::estimerPrix($distance);
        afficherEstimation($distance, $prix);

        echo "\nValider la commande ? (o/n) > ";
        $rep = strtolower(trim(fgets(STDIN)));

        if ($rep === 'o') {
            // RG4 : enregistre la course, statut "En recherche"
            $course = Course::enregistrer($passagerId, $depart, $arrivee, $distance, $prix);

            // RG4 : notifie les chauffeurs à proximité
            Notification::notifierChauffeurs($course['id']);

            afficherConfirmationCommande($course);
            return $course;
        }

        echo "Commande annulée.\n";
        return null;
    }
}
