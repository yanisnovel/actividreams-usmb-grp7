<?php
include 'Models/LearnerModel.php';

function showAllLearners($conn) {
    $learners = getAllLearners($conn);
    return $learners;
}

function showLearnerByID($conn, $id){
    $learner = getLearnerbyID($conn, $id);
    // Si l'étudiant existe, on ajoute les champs vides attendus par le front
    if ($learner != null) {
        $learner["skills"] = [];
        $learner["state"] = [];
    }
    return $learner;
}

function loginController($conn){
    $mail = $_POST["mail"];
    $password = $_POST["password"];
    $learner = getLearnerbyLogin($conn, $mail, $password);
    // Si l'étudiant existe, on ajoute les champs vides attendus par le front
    if ($learner != null) {
        $learner["skills"] = [];
        $learner["state"] = [];
    }
    return $learner;
}
// Change le mot de passe d'un étudiant (route PUT /learners/:learnerId)
function updatePasswordController($conn, $id, $password){
    $res = updatePassword($conn, $id, $password);
    return $res;
}


// Change l'état d'un étudiant (route PUT /learners/:learnerId/state)
function updateStateController($conn, $id, $state_id){
    $res = updateState($conn, $id, $state_id);
    return $res;
}

?>
