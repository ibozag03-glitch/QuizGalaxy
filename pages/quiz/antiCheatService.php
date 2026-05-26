<?php
session_start();
require_once("../../config/dataBase.php");
global $dataBaseConnection;

// On précise que la réponse sera en JSON (important pour le JS côté front)
header('Content-Type: application/json');


// VÉRIFICATION CONNEXION // 

// On vérifie si l'utilisateur est connecté via la session
if (!isset($_SESSION['id_utilisateur'])) {
    echo json_encode([
        "status" => "error",
        "message" => "Utilisateur non connecté"
    ]);
    exit();
}


// INITIALISATION WARNINGS // 

// On crée un compteur de triche dans la session si il n'existe pas encore
if (!isset($_SESSION['warnings'])) {
    $_SESSION['warnings'] = 0;
}


// RÉCUPÉRATION DU TYPE DE TRICHE //

// Le type vient du JavaScript (fetch)
$type = $_POST['type'] ?? '';


// LISTE DES INFRACTIONS AUTORISÉES // 

// On sécurise pour éviter les valeurs inconnues
$infractions_valides = [
    "tab_switch",        // changement d'onglet
    "fullscreen_exit",   // sortie du plein écran
    "copy_attempt",      // copier / coller
    "right_click",       // clic droit
    "timeout"            // temps écoulé
];


// Si le type envoyé n'est pas dans la liste → erreur
if (!in_array($type, $infractions_valides)) {
    echo json_encode([
        "status" => "error",
        "message" => "Infraction inconnue"
    ]);
    exit();
}


// INCRÉMENTATION DES WARNINGS // 

// Chaque infraction augmente le compteur
$_SESSION['warnings']++;


// CAS DE BLOCAGE // 

// Si 3 warnings OU timeout → on bloque la tentative
if ($_SESSION['warnings'] >= 3 || $type === "timeout") {

    $idUtilisateur = $_SESSION['id_utilisateur'];
    $dateFin = date("Y-m-d H:i:s");

    // On met à jour la dernière tentative du user
    // IMPORTANT : on cible la dernière tentative via id_tentative
    $sql = "UPDATE tentative 
            SET score = 0, date_fin = ?
            WHERE id_tentative = (
                SELECT id_tentative 
                FROM tentative 
                WHERE id_utilisateur = ?
                ORDER BY id_tentative DESC 
                LIMIT 1
            )";

    $stmt = mysqli_prepare($dataBaseConnection, $sql);
    mysqli_stmt_bind_param($stmt, "si", $dateFin, $idUtilisateur);
    mysqli_stmt_execute($stmt);


    // Réponse envoyée au JavaScript
    echo json_encode([
        "status" => "blocked",
        "warnings" => $_SESSION['warnings'],
        "message" => "Tentative annulée pour triche."
    ]);
    exit();
}


// CAS NORMAL (AVERTISSEMENT) // 

// Si ce n'est pas encore bloqué alors on envoie un warning
echo json_encode([
    "status" => "warning",
    "warnings" => $_SESSION['warnings'],
    "message" => "Avertissement enregistré"
]);

?>