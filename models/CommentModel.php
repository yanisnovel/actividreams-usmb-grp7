<?php
function insertComment(PDO $pdo, int $activityId, int $learnerId, string $message): int {
    $sql = "INSERT INTO comment (activity_id, learner_id, message, date) 
            VALUES (:activity_id, :learner_id, :message, NOW())";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':activity_id' => $activityId,
        ':learner_id'  => $learnerId,
        ':message'     => $message
    ]);

    return (int)$pdo->lastInsertId();
}
