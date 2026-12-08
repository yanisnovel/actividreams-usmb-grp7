<?php

function getAllTrainers($conn) {
    $trainers = [];
    $sql = "SELECT * FROM Teacher";
    $result = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($result)){
        $trainers[] = $row;
    }
    return $trainers;
}

function getTrainerbyID($conn, $id){
    $sql = "SELECT * FROM Teacher WHERE id_teacher = $id";
    $result = mysqli_query($conn, $sql);
    $trainer = mysqli_fetch_assoc($result);
    return $trainer;
}

?>
