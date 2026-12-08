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


// Inscrit une équipe à une session (route POST /activities/:activityId/sessions/:sessionId)
function subscribeSessionController($conn, $activityId, $sessionId) {
    $teamId = $_POST['team_id'];
    $res = subscribeTeamToSession($conn, $activityId, $sessionId, $teamId);
    return $res;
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
