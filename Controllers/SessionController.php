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



?>
