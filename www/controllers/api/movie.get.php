<?php

header('Content-Type: application/json');

$movie_id = $_GET['id'];

require path_to('database/DatabaseQueries.php');
$queries = new DatabaseQueries();
$movie = $queries->movie_from_id($movie_id);

if (!$movie) {
    http_response_code(404);
    echo json_encode(['message' => "No movie with id $movie_id found."]);
} else {
    http_response_code(200);
    echo json_encode($movie);
}
