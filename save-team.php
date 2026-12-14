<?php
// Step 7: POST save-team.php (the "Enregistrer l'équipe" form) -> saves the team, then redirects.
// Levels: ★ easy, ★★ medium.

require __DIR__ . '/src/db.php';
require __DIR__ . '/src/team.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit;
}

// TODO ★ Read the team name sent by the form ($_POST['name']), without the spaces around it.
//        If it is empty or longer than 40 characters, or if the team is empty:
//        redirect to my-teams.php?error=1 and stop.
//        Instructions: step 7 page, section « Lire et valider ».
$name = '';
$team = getTeam();

// TODO ★★ Save the team with prepared queries: one INSERT into team, then one INSERT into team_member
//         per Pokémon. Then redirect to my-teams.php?saved=<the new team id>.
//         Instructions: step 7 page, section « Enregistrer ».

