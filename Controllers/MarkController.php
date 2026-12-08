<?php
include 'Models/MarkModel.php';

//Fonction pour ajouter une note à une activité : 
function addMarkController($conn, $activity_id){
    // On récupère l'identifiant de l'étudiant et la note envoyé dans le formulaire
    $learner_id = $_POST["learner_id"];
    $mark = $_POST["mark"];

    $res = createMark($conn, $learner_id, $activity_id, $mark);

    return $res;
}

//Fonction pour ajouter ou modifier une note à une activité :
function addMarkController($conn, $activity_id){
    // On récupère l'identifiant de l'étudiant et la note envoyés dans le formulaire
    $learner_id = $_POST["learner_id"];
    $mark = $_POST["mark"];

    // Si l'étudiant n'a pas encore de note, on l'ajoute, sinon on la modifie
    $existing = getMark($conn, $learner_id, $activity_id);
    if ($existing == null) {
        $res = createMark($conn, $learner_id, $activity_id, $mark);
    } else {
        $res = updateMark($conn, $learner_id, $activity_id, $mark);
    }

    return $res;
}


?>
