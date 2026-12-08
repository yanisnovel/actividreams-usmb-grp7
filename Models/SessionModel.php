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

// Inscrit une équipe (group_id) à l'activité liée à la session
function subscribeTeamToSession($conn, $activityId, $sessionId, $teamId) {
    // 1. Vérifie que la session existe bien pour cette activité
    $sessionSql = "SELECT * FROM Session WHERE session_id = '$sessionId' AND activity_id = '$activityId'";
    $sessionResult = mysqli_query($conn, $sessionSql);
    if (mysqli_num_rows($sessionResult) === 0) {
        return "pas_trouver";
    }

    // 2. Vérifie si l'équipe est déjà inscrite
    $checkSql = "SELECT * FROM Registration WHERE group_id = '$teamId' AND activity_id = '$activityId'";
    $checkResult = mysqli_query($conn, $checkSql);
    if (mysqli_num_rows($checkResult) > 0) {
        return "deja_enregistrer";
    }

    // 3. Insère l'inscription
    $sql = "INSERT INTO Registration (group_id, activity_id) VALUES ('$teamId', '$activityId')";
    return mysqli_query($conn, $sql);
}

?>



?>
