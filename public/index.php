<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;
use App\Regles;

Flight::set('flight.views.path', __DIR__ . '/../views');

function afficher(PDO $pdo, ?string $message, string $type, array $saisie, string $dateJour): void
{
    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $message,
        'type' => $type,
        'saisie' => $saisie,
        'dateJour' => $dateJour,
    ]);
}

Flight::route('GET /', function () {
    afficher(Database::connexion(), null, 'succes', [], '2026-03-02');
});

Flight::route('POST /reserver', function () {
    $d = Flight::request()->data->getData();
    $client = trim($d['client'] ?? '');
    $menu = $d['menu'] ?? '';
    $couverts = trim($d['couverts'] ?? '');
    $debut = trim($d['date_debut'] ?? '');
    $fin = trim($d['date_fin'] ?? '');
    $dateJour = trim($d['date_jour'] ?? '');

    $pdo = Database::connexion();

    $erreur = Regles::r1($pdo, $client, $couverts, $menu);
    $erreur ??= Regles::r2($debut, $fin);
    $erreur ??= Regles::r3($dateJour, $debut);
    $erreur ??= Regles::r4($pdo, $debut, $fin, (int) $couverts);

    $montant = 0;
    if ($erreur === null) {
        $montant = Regles::r5($pdo, $menu, (int) $couverts, $debut, $fin, $dateJour);
        $pdo->prepare(
            "INSERT INTO reservations (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
             VALUES (:c, :m, :n, :d, :f, :mt, 'confirmee', :j)"
        )->execute([':c' => $client, ':m' => $menu, ':n' => (int) $couverts, ':d' => $debut, ':f' => $fin, ':mt' => $montant, ':j' => $dateJour]);
    }

    afficher(
        $pdo,
        $erreur ?? "Réservation enregistrée. Montant : $montant Ar.",
        $erreur === null ? 'succes' : 'erreur',
        $d,
        $dateJour
    );
});


Flight::start();
