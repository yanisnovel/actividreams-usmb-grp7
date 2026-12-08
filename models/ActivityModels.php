<?php

function getAllActivities($conn, $params = []) {
    $activities = [];

    // Jointure avec Period (vérifie que les noms de colonnes de Period correspondent à ta BDD)
    $sql = "SELECT 
                a.activity_id AS id,
                a.title AS name,
                a.syllabus,
                a.point_cost AS coin,
                a.session_count AS maxTeams,
                p.title AS period_title,
                p.start_date AS period_startDate,
                p.end_date AS period_endDate,
                p.color AS period_color
            FROM Activity a
            LEFT JOIN Period p ON a.period_id = p.period_id";

    // 1. Gestion du tri (un seul à la fois selon le Swagger : true = ASC, false = DESC)
    if ($params['date'] !== null) {
        $dir = ($params['date'] === 'true' || $params['date'] === '1') ? 'ASC' : 'DESC';
        $sql .= " ORDER BY p.start_date $dir";
    } elseif ($params['coin'] !== null) {
        $dir = ($params['coin'] === 'true' || $params['coin'] === '1') ? 'ASC' : 'DESC';
        $sql .= " ORDER BY a.point_cost $dir";
    } elseif ($params['name'] !== null) {
        $dir = ($params['name'] === 'true' || $params['name'] === '1') ? 'ASC' : 'DESC';
        $sql .= " ORDER BY a.title $dir";
    }

    // 2. Gestion de limit et offset
    if ($params['limit'] !== null && is_numeric($params['limit'])) {
        $limit = (int)$params['limit'];
        $sql .= " LIMIT $limit";

        if ($params['offset'] !== null && is_numeric($params['offset'])) {
            $offset = (int)$params['offset'];
            $sql .= " OFFSET $offset";
        }
    }

    $result = mysqli_query($conn, $sql);

    // 3. Mise en forme exacte du JSON (avec l'objet "period" imbriqué et les entiers castés)
    while ($row = mysqli_fetch_assoc($result)) {
        $activities[] = [
            'id'       => (int)$row['id'],
            'name'     => $row['name'],
            'syllabus' => $row['syllabus'],
            'coin'     => (int)$row['coin'],
            'maxTeams' => (int)$row['maxTeams'],
            'period'   => [
                'title'     => $row['period_title'],
                'startDate' => $row['period_startDate'],
                'endDate'   => $row['period_endDate'],
                'color'     => $row['period_color']
            ]
        ];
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
