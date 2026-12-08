<?php
include 'Models/LearnerModel.php';

function showAllLearners($conn) {
    $learners = getAllLearners($conn);
    return $learners;
}

function showLearnerByID($conn, $id){
    $learner = getLearnerbyID($conn, $id);
    return $learner;
}

function loginController($conn){
    $mail = $_POST["mail"];
    $password = $_POST["password"];
    $learner = getLearnerbyLogin($conn, $mail, $password);
    return $learner;
}

// Change le mot de passe d'un étudiant (route PUT /learners/:learnerId)
function updatePasswordController($conn, $id, $password){
    $res = updatePassword($conn, $id, $password);
    return $res;
}

?>
