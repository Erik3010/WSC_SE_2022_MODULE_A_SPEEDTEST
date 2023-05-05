<?php

$teams = json_decode(file_get_contents('teams.json'));

$page = @$_GET['page'] ?? 1;
$data_per_page = @$_GET['per_page'] ?? 10;
$last_page = ceil(count($teams) / $data_per_page);
$paginated = array_slice($teams, (($page - 1) * $data_per_page), $data_per_page);

http_response_code(200);
echo json_encode(['teams' => $paginated, 'page' => (int) $page, 'last_page' => $last_page]);
