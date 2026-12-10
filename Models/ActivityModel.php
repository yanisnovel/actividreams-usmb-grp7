<?php

function getAllActivities($conn) {
    $activities = [];
    $sql = "SELECT activity_id AS id, title AS name, syllabus, point_cost
     AS coin, session_count AS maxTeams FROM Activity";    // Le mot As en SQL pour renommer une collonne ce qui simplifie pur le mettre en format du swagger
    $result = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($result)){
        $row["period"] = [];        
        $activities[] = $row;
    }
    return $activities;
}

function getActivitiesbyID($conn, $id_activity){
    $sql = "SELECT * FROM Activity WHERE activity_id = $id_activity";
    $result = mysqli_query($conn, $sql);
    $activitie = mysqli_fetch_assoc($result);
    return $activitie;
}





?>