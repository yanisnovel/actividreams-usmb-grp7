<?php

// Ajoute un commentaire d'un étudiant sur une activité
function insertComment($conn, $activity_id, $learner_id, $message) {
    $sql = "INSERT INTO Comment (student_number, activity_id, content) VALUES ('$learner_id', $activity_id, '$message')";
    $result = mysqli_query($conn, $sql);
    return $result;
}

// Supprime un commentaire d'une activité
function deleteComment($conn, $activity_id, $comment_id) {
    $sql = "DELETE FROM Comment WHERE comment_id = $comment_id AND activity_id = $activity_id";
    $result = mysqli_query($conn, $sql);
    return $result;
}

?>
