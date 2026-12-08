<?php
include 'Models/CommentModel.php';

// Ajoute un commentaire (route POST /activities/:activityId/comments)
function addCommentController($conn, $activity_id) {
    $learner_id = $_POST['learner_id'];
    $message = $_POST['message'];
    $res = insertComment($conn, $activity_id, $learner_id, $message);
    return $res;
}

// Supprime un commentaire (route DELETE /activities/:activityId/comments/:commentId)
function deleteCommentController($conn, $activity_id, $comment_id) {
    $res = deleteComment($conn, $activity_id, $comment_id);
    return $res;
}

?>
