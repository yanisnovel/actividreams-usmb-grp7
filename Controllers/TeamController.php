<?php
include 'Models/TeamModel.php';

function showAllTeams($conn) {
    $teams = getAllTeams($conn);
    return $teams;
}

function showTeamByID($conn, $id){
    $team = getTeambyID($conn, $id);
    $team["learners"] = [];
    $team["sessions"] = [];
    return $team;
}


?>