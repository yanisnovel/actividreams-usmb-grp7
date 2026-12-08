<?php
include 'Models/TrainerModel.php';

function showAllTrainers($conn) {
    $trainers = getAllTrainers($conn);
    return $trainers;
}

function showTrainerByID($conn, $id){
    $trainer = getTrainerbyID($conn, $id);
    return $trainer;
}


?>
