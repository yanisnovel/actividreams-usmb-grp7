<?php
include_once "bdd.php";
include_once "utility.php";
include_once "Controllers/ActivityController.php";
include_once "Controllers/LearnerController.php";
include_once "Controllers/StateController.php";   
include_once "Controllers/TrainerController.php";
include_once "Controllers/TeamController.php";
include_once "Controllers/MarkController.php";
include_once "Controllers/SessionController.php";
include_once "Controllers/CommentsController.php";

$conn = db();


/////Activities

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


//////Trainers

// Route GET /trainers/:trainerId : renvoie les infos d'un prof grâce à son ID dans l'URL
get("/trainers/:trainerId", function ($param) {
    global $conn;
    $trainer_id = $param['trainerId'];
    return showTrainerByID($conn, $trainer_id);
});


//////States

// Route GET /states : renvoie la liste de tous les états possibles d'un étudiant (en ligne, occupé...)
get("/states", function(){
    global $conn;
    return showAllStates($conn);
});


//////Teams

// Route GET /teams/:teamId : renvoie les infos d'une équipe grâce à son ID dans l'URL
get("/teams/:teamId", function ($param) {
    global $conn;
    $team_id = $param['teamId'];
    return showTeamByID($conn, $team_id);
});

//////Sessions

// Route GET /activities/:activityId/sessions/:sessionId : renvoie les infos d'une session grâce à son ID
get("/activities/:activityId/sessions/:sessionId", function ($param) {
    global $conn;
    $session_id = $param["sessionId"];
    return showSessionByID($conn, $session_id);
});

// Route POST /activities/:activityId/sessions/:sessionId : inscrit une équipe à une session
post("/activities/:activityId/sessions/:sessionId", function ($param) {
    global $conn;
    return subscribeSessionController($conn, $param["activityId"], $param["sessionId"]);
});

// Route DELETE /activities/:activityId/sessions/:sessionId : désinscrit une équipe d'une session
delete("/activities/:activityId/sessions/:sessionId", function ($param) {
    global $conn;
    $_DELETE = read_delete();
    $team_id = $_DELETE["team_id"];
    return unsubscribeSessionController($conn, $param["activityId"], $team_id);
});

//////Marks

// Route POST /activities/:activityId/marks : ajoute ou modifie la note d'un étudiant pour une activité
post("/activities/:activityId/marks", function ($param) {
    global $conn;
    return addMarkController($conn, $param["activityId"]);
});


// Route DELETE /activities/:activityId/marks : supprime la note d'un étudiant pour une activité
delete("/activities/:activityId/marks", function ($param) {
    global $conn;
    $_DELETE = read_delete();
    $learner_id = $_DELETE["learner_id"];
    return deleteMarkController($conn, $param["activityId"], $learner_id);
});



//////Comments

// Route POST /activities/:activityId/comments : ajoute un commentaire sur une activité
post("/activities/:activityId/comments", function ($param) {
    global $conn;
    return addCommentController($conn, $param["activityId"]);
});

// Route DELETE /activities/:activityId/comments/:commentId : supprime un commentaire
delete("/activities/:activityId/comments/:commentId", function ($param) {
    global $conn;
    return deleteCommentController($conn, $param["activityId"], $param["commentId"]);
});




//////Learner


// Route POST /learners  connecte un étudiant en vérifiant son mail et son mot de passe envoyés par le formulaire
post("/learners", function () {
    global $conn;
    return loginController($conn);
});

// Route PUT /learners/:learnerId/state : modifie l'état d'un étudiant (en ligne, occupé...)
put("/learners/:learnerId/state", function ($param) {
    global $conn;
    $_PUT = read_put();
    $state_id = $_PUT['state_id'];
    return updateStateController($conn, $param['learnerId'], $state_id);
});

get("/learners/:learnerId", function ($param) {
    global $conn;                                 
    $learner_id = $param['learnerId'];            
    return showLearnerByID($conn, $learner_id);});

// Route PUT /learners/:learnerId : modifie le mot de passe d'un étudiant
put("/learners/:learnerId", function ($param) {
    global $conn;
    $_PUT = read_put();
    $user_pwd = $_PUT['password'];
    return updatePasswordController($conn, $param['learnerId'], $user_pwd);
});

header("HTTP/1.0 404");




