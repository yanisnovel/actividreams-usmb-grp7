<?php
include 'Models/StateModel.php';

function showAllStates($conn) {
    $states = getAllStates($conn);
    return $states;
}

function showStateByID($conn, $id){
    $state = getStatebyID($conn, $id);
    return $state;
}


?>
