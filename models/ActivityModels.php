<?php

function getAllActivities($conn, $params) {
    // 1. Requête de base avec la jointure sur Period
    $sql = "SELECT 
                a.activity_id, a.title, a.syllabus, a.point_cost, a.session_count,
                p.title AS period_title, p.start_date, p.end_date, p.color
            FROM Activity a
            LEFT JOIN Period p ON a.period_id = p.period_id";

    // 2. Tri (un seul à la fois)
    if ($params['date'] != null) {
        if ($params['date'] == 'true') {
            $sql .= " ORDER BY p.start_date ASC";
        } else {
            $sql .= " ORDER BY p.start_date DESC";
        }
    } elseif ($params['coin'] != null) {
        if ($params['coin'] == 'true') {
            $sql .= " ORDER BY a.point_cost ASC";
        } else {
            $sql .= " ORDER BY a.point_cost DESC";
        }
    } elseif ($params['name'] != null) {
        if ($params['name'] == 'true') {
            $sql .= " ORDER BY a.title ASC";
        } else {
            $sql .= " ORDER BY a.title DESC";
        }
    }

    // 3. Pagination (limit et offset)
    if ($params['limit'] != null) {
        $limit = (int)$params['limit'];
        $sql .= " LIMIT $limit";

        if ($params['offset'] != null) {
            $offset = (int)$params['offset'];
            $sql .= " OFFSET $offset";
        }
    }

    // 4. Exécution et mise en forme du résultat pour le Swagger
    $result = mysqli_query($conn, $sql);
    $activities = [];

    while ($row = mysqli_fetch_assoc($result)) {
        // On prépare d'abord le sous-tableau "period"
        $period = [
            'title'     => $row['period_title'],
            'startDate' => $row['start_date'],
            'endDate'   => $row['end_date'],
            'color'     => $row['color']
        ];

        // Puis on construit l'activité complète
        $activity = [
            'id'       => (int)$row['activity_id'],
            'name'     => $row['title'],
            'syllabus' => $row['syllabus'],
            'coin'     => (int)$row['point_cost'],
            'maxTeams' => (int)$row['session_count'],
            'period'   => $period
        ];

        $activities[] = $activity;
    }

    return $activities;
}

function getActivitiesbyID($conn, $id_activity) {
    $id_activity = (int)$id_activity;
    $sql = "SELECT * FROM Activity WHERE activity_id = $id_activity";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_assoc($result);
}

?>
