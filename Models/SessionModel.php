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
    $learner = mysqli_fetch_assoc($result);
    return $session;
}

?>
