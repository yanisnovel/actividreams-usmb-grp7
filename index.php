<?php
include_once "bdd.php";
include_once "utility.php";
include_once "Controllers/ActivityController.php";
include_once "Controllers/LearnerController.php";
include_once "Controllers/StateController.php";   

$conn = db();


//////Activities

// Route GET /activities : récupère et renvoie toutes les activités en utilisant la connexion $conn
get("/activities", function (){
    global $conn;
    return showAllactivities($conn);
});

// Route GET /activities/:activityId : récupère et renvoie une seule activité grâce à son ID dans l'URL
get("/activities/:activityId", function ($param){
    global $conn;
    $id_activity = $param["activityId"];
    return showAllactivitiesByID($conn, $id_activity);
});


//////States

// Route GET /states : renvoie la liste de tous les états possibles d'un étudiant (en ligne, occupé...)
get("/states", function(){
    global $conn;
    return showAllStates($conn);
});



//////Learner


// Route POST /learners  connecte un étudiant en vérifiant son mail et son mot de passe envoyés par le formulaire
post("/learners", function () {
    global $conn;
    return loginController($conn);
});


get("/learners/:learnerId", function ($param) {
    global $conn;                                 
    $learner_id = $param['learnerId'];            
    return showLearnerByID($conn, $learner_id);});

put("/learners/:learnerId", function () {
    $_PUT = read_put();
    $user_pwd = $_PUT['password'];
});



//////Teams

// Route GET /teams/:team_id : récupère et renvoie une équipe grâce à son ID dans l'URL
get("/teams/:team_id", function ($param) {
    global $conn;
    $team_id = $param["team_id"];
    if (!ctype_digit((string) $team_id)) {
        http_response_code(400);
        return json_encode(["error" => "team_id must be an integer"]);
    }
    return showTeamByID($conn, (int) $team_id);
});


header("HTTP/1.0 404");


