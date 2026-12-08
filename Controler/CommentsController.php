<?php
require_once 'models/CommentModel.php';

function addComment(PDO $pdo, int $activityId): void {
    $learnerId = $_POST['learner_id'] ?? null;
    $message = trim($_POST['message'] ?? '');

    // Vérification basique des paramètres obligatoires
    if (!$learnerId || $message === '') {
        http_response_code(400);
        echo json_encode(['error' => 'learner_id et message sont requis']);
        return;
    }

    try {
        $commentId = insertComment($pdo, $activityId, (int)$learnerId, $message);
        http_response_code(200); // La doc OpenAPI attend un code 200
        echo json_encode([
            'status' => 'success',
            'id' => $commentId
        ]);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Erreur lors de l\'ajout du commentaire']);
    }
}
