<?php
include 'Models/SessionModel.php';

function showAllSessions($conn) {
    $sessions = getAllSessions($conn);
    return $sessions;
}

function showSessionByID($conn, $id){
    $session = getSessionbyID($conn, $id);
    return $session;
}


function subscribeSessionController($conn, $activityId, $sessionId) {
    if (!isset($_POST['team_id'])) {
        header("HTTP/1.0 400 Bad Request");
        return ["error" => "team_id manquant"];
    }

    $teamId = $_POST['team_id'];
    $res = subscribeTeamToSession($conn, $activityId, $sessionId, $teamId);

    if ($res === "not_found") {
        header("HTTP/1.0 404 Not Found");
        return ["error" => "Session introuvable pour cette activité"];
    }

    if ($res === "already_registered" || !$res) {
        header("HTTP/1.0 409 Conflict");
        return ["error" => "Équipe déjà inscrite ou inscription impossible"];
    }

    return $res;
}

?>
