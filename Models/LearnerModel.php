<?php

function getAllLearners($conn) {
    $learners = [];
    $sql = "SELECT * FROM learners";
    $result = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($result)){
        $learners[] = $row;
    }
    return $learners;
}

function getLearnerbyID($conn, $id){
    $sql = "SELECT student_number AS id, first_name AS firstName, last_name AS lastName, email, group_id 
    AS team FROM Student WHERE student_number = '$id'";
    $result = mysqli_query($conn, $sql);
    $learner = mysqli_fetch_assoc($result);
    return $learner;
}

function getLearnerbyLogin($conn, $mail, $password){
    $sql = "SELECT student_number AS id, first_name AS firstName, last_name AS lastName, email, group_id 
    AS team FROM Student WHERE email = '$mail' AND password = '$password'";
    $result = mysqli_query($conn, $sql);
    $learner = mysqli_fetch_assoc($result);
    return $learner;
}

// Modifie le mot de passe d'un étudiant
function updatePassword($conn, $id, $password){
    $sql = "UPDATE Student SET password = '$password' WHERE student_number = '$id'";
    $result = mysqli_query($conn, $sql);
    return $result;
}

// Modifie l'état d'un étudiant (en ligne, occupé...)
function updateState($conn, $id, $state_id){
    $sql = "UPDATE Student SET state_id = $state_id WHERE student_number = '$id'";
    $result = mysqli_query($conn, $sql);
    return $result;
}


?>
