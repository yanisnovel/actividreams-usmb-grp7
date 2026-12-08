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

// Modifie le mot de passe d'un étudiant
function updatePassword($conn, $id, $password){
    $sql = "UPDATE Student SET password = '$password' WHERE student_number = '$id'";
    $result = mysqli_query($conn, $sql);
    return $result;
}


// Change le mot de passe d'un étudiant (route PUT /learners/:learnerId)
function updatePasswordController($conn, $id, $password){
    $res = updatePassword($conn, $id, $password);
    return $res;
}


?>
