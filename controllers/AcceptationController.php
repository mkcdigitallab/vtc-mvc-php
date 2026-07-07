<?php
/**
 * CONTROLLER - Scénario 2 : "Accepter une course"
 */

require_once __DIR__ . '/../models/Course.php';
require_once __DIR__ . '/../models/Chauffeur.php';
require_once __DIR__ . '/../models/Notification.php';
require_once __DIR__ . '/../views/acceptationView.php';

class AcceptationController
{
    public static function accepterCourse(int $chauffeurId): ?array
    {
        $disponibles = Course::trouverParStatut('En recherche');

        if (empty($disponibles)) {
            echo "\nAucune course disponible pour le moment.\n";
            return null;
        }

        afficherCoursesDisponibles($disponibles);

        echo "\nSélectionnez une course à accepter : > ";
        $courseId = (int) trim(fgets(STDIN));

        // RG2 : vérifie que la course est toujours "En recherche"
        if (!Course::estDisponible($courseId)) {
            echo "❌ Cette course n'est plus disponible.\n";
            return null;
        }

        // RG3 : associe le chauffeur, statut -> "Chauffeur en route"
        $course = Course::assignerChauffeur($courseId, $chauffeurId);
        $chauffeur = Chauffeur::trouverParId($chauffeurId);

        // RG4 : notifie le passager avec coordonnées chauffeur/véhicule
        Notification::notifierPassager(
            $course['passagerId'],
            "Votre chauffeur {$chauffeur['nom']} ({$chauffeur['vehicule']}) arrive"
        );

        afficherConfirmationAcceptation($course, $chauffeur);
        return $course;
    }
}
