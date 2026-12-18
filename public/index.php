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

    // 2. Vérifier la règle R2
    $erreur = verifierDates($dateDebut, $dateFin);

    if ($erreur !== null) {
        $message = $erreur;
        $type = 'erreur';
    } else {
        $message = "R2 : Les dates sont correctes !";
        $type = 'succes';
    }

    // 3. Se reconnecter à la base de données
    $pdo = Database::connexion();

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
