<?php
// Step 5 ★★★ (bonus): GET api/pokemon.php?id=25 -> one clean Pokémon, in JSON.
//   400 if the id is missing or is not a whole number, 404 if no Pokémon has this id.

require __DIR__ . '/../src/db.php';
require __DIR__ . '/../src/json.php';
require __DIR__ . '/../src/pokemon.php';

// TODO ★★★ Instructions: step 5 page, section « Un seul Pokémon ».
sendJson(['error' => 'Étape 5 : api/pokemon.php est à écrire (bonus ★★★).'], 501);
