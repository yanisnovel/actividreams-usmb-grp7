<?php

function getAllTeams($conn) {
    $teams = [];
    $sql = "SELECT * FROM Student_Group";
    $result = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($result)){
        $teams[] = $row;
    }
    return $teams;
}

function getTeambyID($conn, $id){
    $sql = "SELECT * FROM Student_Group WHERE group_id = $id";
    $result = mysqli_query($conn, $sql);
    $team = mysqli_fetch_assoc($result);
    return $team;
}

?>
