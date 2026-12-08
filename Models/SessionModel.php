<?php

function getAllSessions($conn) {
    $sessions = [];
    $sql = "SELECT * FROM Session";
    $result = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($result)){
        $sessions[] = $row;
    }
    return $sessions;
}

function getSessionbyID($conn, $id){
    $sql = "SELECT * FROM Session WHERE session_id = $id";
    $result = mysqli_query($conn, $sql);
    $session = mysqli_fetch_assoc($result);
    return $session;
}

// Inscrit une équipe à l'activité de la session (renvoie true si c'est fait, false sinon)
function subscribeTeamToSession($conn, $activityId, $sessionId, $teamId) {
    $res = false;

    // 1. On cherche la session (elle doit appartenir à cette activité)
    $sql = "SELECT * FROM Session WHERE session_id = $sessionId AND activity_id = $activityId";
    $result = mysqli_query($conn, $sql);
    $session = mysqli_fetch_assoc($result);

    // 2. On regarde si l'équipe est déjà inscrite à cette activité
    $sql = "SELECT * FROM Registration WHERE group_id = $teamId AND activity_id = $activityId";
    $result = mysqli_query($conn, $sql);
    $registration = mysqli_fetch_assoc($result);

    // 3. Si la session existe et que l'équipe n'est pas encore inscrite, on l'inscrit
    if ($session != null && $registration == null) {
        $sql = "INSERT INTO Registration (group_id, activity_id) VALUES ($teamId, $activityId)";
        $res = mysqli_query($conn, $sql);
    }

    return $res;
}

// Désinscrit une équipe de l'activité de la session
function unsubscribeTeamFromSession($conn, $activityId, $teamId) {
    $sql = "DELETE FROM Registration WHERE group_id = $teamId AND activity_id = $activityId";
    $result = mysqli_query($conn, $sql);
    return $result;
}



?>

