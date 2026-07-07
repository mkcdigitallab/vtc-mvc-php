<?php
/**
 * MODEL : Course
 * statut : "En recherche" | "Chauffeur en route" | "En cours" | "Terminée"
 */

class Course
{
    private static array $courses = [];
    private static int $prochainId = 5001;

    // Scénario 1 - RG2 : estimation du prix (simulée à partir d'une distance)
    public static function estimerPrix(float $distanceKm): float
    {
        $prixBase = 500;
        $prixParKm = 300;
        return $prixBase + $distanceKm * $prixParKm;
    }

    // Scénario 1 - RG4 : enregistre la course avec le statut "En recherche"
    public static function enregistrer(int $passagerId, string $depart, string $arrivee, float $distance, float $prixEstime): array
    {
        $course = [
            'id' => self::$prochainId++,
            'passagerId' => $passagerId,
            'chauffeurId' => null,
            'depart' => $depart,
            'arrivee' => $arrivee,
            'distance' => $distance,
            'prixEstime' => $prixEstime,
            'montantFinal' => null,
            'statut' => 'En recherche'
        ];
        self::$courses[$course['id']] = $course;
        return $course;
    }

    public static function trouverParId(int $courseId): ?array
    {
        return self::$courses[$courseId] ?? null;
    }

    public static function trouverParStatut(string $statut): array
    {
        return array_values(array_filter(self::$courses, fn($c) => $c['statut'] === $statut));
    }

    // Scénario 2 - RG2 : vérifie que la course est toujours "En recherche"
    public static function estDisponible(int $courseId): bool
    {
        $c = self::trouverParId($courseId);
        return $c !== null && $c['statut'] === 'En recherche';
    }

    // Scénario 2 - RG3 : associe le chauffeur, statut -> "Chauffeur en route"
    public static function assignerChauffeur(int $courseId, int $chauffeurId): ?array
    {
        if (!isset(self::$courses[$courseId])) return null;
        self::$courses[$courseId]['chauffeurId'] = $chauffeurId;
        self::$courses[$courseId]['statut'] = 'Chauffeur en route';
        return self::$courses[$courseId];
    }

    // Scénario 3 - RG1 : passage au statut "En cours"
    public static function demarrer(int $courseId): ?array
    {
        if (!isset(self::$courses[$courseId])) return null;
        self::$courses[$courseId]['statut'] = 'En cours';
        return self::$courses[$courseId];
    }

    // Scénario 3 - RG3 : statut "Terminée" + calcul du montant définitif
    public static function terminer(int $courseId): ?array
    {
        if (!isset(self::$courses[$courseId])) return null;
        self::$courses[$courseId]['statut'] = 'Terminée';
        self::$courses[$courseId]['montantFinal'] = self::$courses[$courseId]['prixEstime']; // simplifié pour la démo
        return self::$courses[$courseId];
    }

    public static function toutesLesCourses(): array
    {
        return self::$courses;
    }
}
