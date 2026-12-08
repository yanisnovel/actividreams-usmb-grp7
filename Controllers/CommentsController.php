<?php
include 'Models/CommentModel.php';

function addCommentController($conn, $activity_id) {
    $learner_id = $_POST['learner_id'];
    $message = $_POST['message'];

    if ($learner_id == null || $message == '') {
        return ['error' => 'learner_id et message sont requis'];
    }

    $success = insertComment($conn, $activity_id, $learner_id, $message);
    return ['success' => $success];
}

function deleteCommentController($conn, $activity_id, $comment_id) {
    $success = deleteComment($conn, $activity_id, $comment_id);
    return ['success' => $success];
}
?>
