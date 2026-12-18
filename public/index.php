<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;

Flight::set('flight.views.path', __DIR__ . '/../views');


// ==========================================
// FONCTION DE VERIFICATION DE LA REGLE R2
// ==========================================

function verifierDates($dateDebut, $dateFin)
{
    // Vérifier que les valeurs sont des chaînes de caractères
    if (!is_string($dateDebut) || !is_string($dateFin)) {
        return "R2 : Date invalide.";
    }

    // Vérifier si les dates existent réellement
    $debut = DateTime::createFromFormat('!Y-m-d', $dateDebut);
    $fin = DateTime::createFromFormat('!Y-m-d', $dateFin);

    if (
        $debut === false ||
        $debut->format('Y-m-d') !== $dateDebut ||
        $fin === false ||
        $fin->format('Y-m-d') !== $dateFin
    ) {
        return "R2 : Date invalide.";
    }

    // Vérifier que la date de fin n'est pas avant la date de début
    if ($fin < $debut) {
        return "R2 : La date de fin ne peut pas être avant la date de début.";
    }

    // Calculer la durée en comptant le premier et le dernier jour
    $duree = $debut->diff($fin)->days + 1;

    // Vérifier que la durée ne dépasse pas 5 jours
    if ($duree > 5) {
        return "R2 : La réservation ne peut pas dépasser 5 jours.";
    }

    // Aucune erreur
    return null;
}

// ==========================================
// FONCTION R4 : VERIFICATION DE DISPONIBILITE
// ==========================================

function verifierDisponibilite($pdo, $dateDebut, $dateFin, $couverts)
{
    // Préparer la requête SQL
    $sql = "SELECT COALESCE(SUM(couverts), 0)
            FROM reservations
            WHERE statut = 'confirmee'
            AND date_debut <= ?
            AND date_fin >= ?";

    $stmt = $pdo->prepare($sql);

    // Convertir les dates
    $debut = DateTime::createFromFormat('!Y-m-d', $dateDebut);
    $fin = DateTime::createFromFormat('!Y-m-d', $dateFin);

    // Parcourir chaque jour de la période
    while ($debut <= $fin) {

        $jour = $debut->format('Y-m-d');

        // Récupérer les couverts déjà réservés ce jour
        $stmt->execute([$jour, $jour]);

        $dejaReserves = (int) $stmt->fetchColumn();

        // Vérifier la capacité maximale
        if ($dejaReserves + $couverts > 120) {
            return "R4 : Capacité dépassée le $jour. "
                 . "Couverts déjà réservés : $dejaReserves. "
                 . "Couverts demandés : $couverts. "
                 . "Capacité maximale : 120.";
        }

        // Passer au jour suivant
        $debut->modify('+1 day');
    }

    return null;
}


// ==========================================
// ROUTE GET : PAGE D'ACCUEIL
// ==========================================

Flight::route('GET /', function () {

    $pdo = Database::connexion();

    $reservations = $pdo->query(
        'SELECT * FROM reservations ORDER BY date_debut, id'
    )->fetchAll();

    $menus = $pdo->query(
        'SELECT code, libelle, prix FROM menus ORDER BY prix'
    )->fetchAll();

    Flight::render('accueil', [
        'reservations' => $reservations,
        'menus' => $menus,
        'message' => null,
        'type' => 'succes',
        'saisie' => [],
        'dateJour' => '2026-03-02'
    ]);
});


// ==========================================
// ROUTE POST : VERIFICATION DES DATES
// ==========================================

Flight::route('POST /reserver', function () {

    // 1. Récupérer les données du formulaire
    $donnees = Flight::request()->data->getData();

    $dateDebut = $donnees['date_debut'] ?? '';
    $dateFin = $donnees['date_fin'] ?? '';
    $couverts = $donnees['couverts'] ?? '';
    
    // 2. Vérifier la règle R2
    $pdo = Database::connexion();
    $erreur = verifierDates($dateDebut, $dateFin);

    if ($erreur !== null) {
        $message = $erreur;
        $type = 'erreur';
    } else {        

        $erreur = verifierDisponibilite(
            $pdo,
            $dateDebut,
            $dateFin,
            (int) $couverts
        );

        if ($erreur !== null) {
            $message = $erreur;
            $type = 'erreur';
        } else {
            $message = "Les dates et la disponibilité sont correctes !";
            $type = 'succes';
        }
    }

    // 4. Récupérer les réservations
    $reservations = $pdo->query(
        'SELECT * FROM reservations ORDER BY date_debut, id'
    )->fetchAll();

    // 5. Récupérer les menus
    $menus = $pdo->query(
        'SELECT code, libelle, prix FROM menus ORDER BY prix'
    )->fetchAll();

    // 6. Réafficher la page avec le résultat
    Flight::render('accueil', [
        'reservations' => $reservations,
        'menus' => $menus,
        'message' => $message,
        'type' => $type,
        'saisie' => $donnees,
        'dateJour' => $donnees['date_jour'] ?? '2026-03-02'
    ]);
});


// ==========================================
// DEMARRER FLIGHT
// ==========================================

Flight::start();
