<?php
// Step 4: a first PHP page. The server builds the HTML, the browser only receives the result.

$pageTitle = 'Catalogue';

// Written by hand for now: in step 5, these Pokémon will come from the database.
$pokemons = [
    ['id' => 1, 'name' => 'Bulbizarre', 'type' => 'Plante'],
    ['id' => 4, 'name' => 'Salamèche', 'type' => 'Feu'],
    ['id' => 7, 'name' => 'Carapuce', 'type' => 'Eau'],
    ['id' => 25, 'name' => 'Pikachu', 'type' => 'Électrik'],
];
// TODO ★ Step 5: replace this hand-written array with the Pokémon of the database.
//        Instructions: step 5 page, section « Le catalogue depuis la base ».

require __DIR__ . '/partials/header.php';
?>
<p class="status"><?= count($pokemons) ?> Pokémon</p>
<ul class="grid">
  <?php foreach ($pokemons as $pokemon): ?>
    <li>
      <div class="card">
        <span class="card-number">#<?= str_pad((string) $pokemon['id'], 3, '0', STR_PAD_LEFT) ?></span>
        <img class="card-image" src="https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/<?= $pokemon['id'] ?>.png" alt="" width="72" height="72">
        <span class="card-name"><?= htmlspecialchars($pokemon['name']) ?></span>
      </div>
    </li>
  <?php endforeach; ?>
</ul>
<?php require __DIR__ . '/partials/footer.php'; ?>
