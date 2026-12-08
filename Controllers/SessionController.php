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


?>
