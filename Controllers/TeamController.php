<?php
include 'Models/TeamModel.php';

function showAllTeams($conn) {
    $teams = getAllTeams($conn);
    return $teams;
}

function showTeamByID($conn, $id){
    $team = getTeambyID($conn, $id);
    return $team;
}


?>
