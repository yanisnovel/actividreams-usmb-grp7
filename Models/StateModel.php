<?php

function getAllStates($conn) {
    $states = [];
    $sql = "SELECT * FROM Skill";
    $result = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($result)){
        $states[] = $row;
    }
    return $states;
}

function getStatebyID($conn, $id){
    $sql = "SELECT * FROM Skill WHERE skill_id = $id";
    $result = mysqli_query($conn, $sql);
    $state = mysqli_fetch_assoc($result);
    return $state;
}

?>
