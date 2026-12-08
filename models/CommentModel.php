<?php

function insertComment($conn, $activity_id, $learner_id, $message) {
    $activity_id = (int)$activity_id;
    $learner_id = (int)$learner_id;
    $message = mysqli_real_escape_string($conn, $message);

    $sql = "INSERT INTO Comment (activity_id, learner_id, message, date) 
            VALUES ($activity_id, $learner_id, '$message', NOW())";

    return mysqli_query($conn, $sql);
}

function deleteComment($conn, $activity_id, $comment_id) {
    $activity_id = (int)$activity_id;
    $comment_id = (int)$comment_id;

    $sql = "DELETE FROM Comment WHERE comment_id = $comment_id AND activity_id = $activity_id";
    return mysqli_query($conn, $sql);
}

?>
