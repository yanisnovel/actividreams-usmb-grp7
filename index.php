<?php
include_once "bdd.php";
include_once "utility.php";

get("/learners/:learnerId", function ($param) {
    $learner_id = $param['learnerId'];
});

put("/learners/:learnerId", function () {
    $_PUT = read_put();
    $user_pwd = $_PUT['password'];
});

header("HTTP/1.0 404");

elseif (preg_match('#^/activities/(\d+)/comments$#', $uri, $matches) && $method === 'POST') {
    require_once 'controllers/comments.php';
    $activityId = (int)$matches[1];
    addComment($pdo, $activityId);
}
