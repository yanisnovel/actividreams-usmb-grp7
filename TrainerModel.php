<?php

function getAllTrainers($conn) {
    $trainers = [];
    $sql = "SELECT * FROM trainers";
    $result = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($result)){
        $trainers[] = $row;
    }
    return $trainers;
}

function getTrainerbyID($conn, $id){
    // Table Teacher + AS pour avoir les noms du Swagger
    $sql = "SELECT id_teacher AS id, prenom AS firstName, nom AS lastName, mail AS email FROM Teacher WHERE id_teacher = $id";    
    $result = mysqli_query($conn, $sql);
    $trainer = mysqli_fetch_assoc($result);
    return $trainer;
}

?>