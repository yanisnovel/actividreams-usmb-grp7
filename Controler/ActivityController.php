<?php
include 'Models/ActivityModel.php';

function showAllactivities($conn) {
    $params = [
        'date'   => $_GET['date'] ?? null,
        'coin'   => $_GET['coin'] ?? null,
        'name'   => $_GET['name'] ?? null,
        'limit'  => $_GET['limit'] ?? null,
        'offset' => $_GET['offset'] ?? null,
    ];

    return getAllActivities($conn, $params);
}

function showAllactivitiesByID($conn, $id) {
    return getActivitiesbyID($conn, $id);
}
?>
