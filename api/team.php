<?php
// Step 6: the team, kept in the session.
// Levels: ★ easy, ★★ medium.
//   GET  api/team.php                     -> {"team": [1, 4, 7]}
//   POST api/team.php  action=add&id=25   -> {"team": [...], "message": "Pikachu rejoint votre équipe !"}
//   POST api/team.php  action=remove&id=25

require __DIR__ . '/../src/db.php';
require __DIR__ . '/../src/json.php';
require __DIR__ . '/../src/team.php';

// TODO ★ Start the session: without it, $_SESSION is forgotten after each request. Instructions: step 6 page, section « La session ».

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    sendJson(['team' => getTeam()]);
}

// TODO ★ Read the action and the id sent by the JavaScript, like a form (in $_POST).
//        Instructions: step 6 page, section « Les données envoyées ».
$action = '';
$id = 0;

if ($action === 'add') {
    $result = addToTeam(getDb(), $id);
    sendJson(['ok' => $result['ok'], 'team' => getTeam(), 'message' => $result['message']], $result['ok'] ? 200 : 400);
}

if ($action === 'remove') {
    removeFromTeam($id);
    sendJson(['team' => getTeam()]);
}

sendJson(['message' => 'Action inconnue : utilisez add ou remove.'], 400);
