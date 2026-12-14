<?php
// Step 6: the team, kept in the session.
//   GET  api/team.php                     -> {"team": [1, 4, 7]}
//   POST api/team.php  action=add&id=25   -> {"team": [...], "message": "Pikachu rejoint votre équipe !"}
//   POST api/team.php  action=remove&id=25

require __DIR__ . '/../src/db.php';
require __DIR__ . '/../src/json.php';
require __DIR__ . '/../src/team.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    sendJson(['team' => getTeam()]);
}

$action = $_POST['action'] ?? '';
// filter_var: the whole number, or false (then 0) for "abc", "1 OR 1=1"…
$id = (int) filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);

if ($action === 'add') {
    $result = addToTeam(getDb(), $id);
    sendJson(['ok' => $result['ok'], 'team' => getTeam(), 'message' => $result['message']], $result['ok'] ? 200 : 400);
}

if ($action === 'remove') {
    removeFromTeam($id);
    sendJson(['team' => getTeam()]);
}

sendJson(['message' => 'Action inconnue : utilisez add ou remove.'], 400);
