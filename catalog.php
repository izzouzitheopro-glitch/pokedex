<?php
// Étape 4 : une première page PHP. Le serveur fabrique le HTML, le navigateur ne reçoit que le résultat.

$pageTitle = 'Catalogue';

// Étape 5 : les Pokémon viennent de la base de données.
require __DIR__ . '/src/db.php';
require __DIR__ . '/src/pokemon.php';

$pokemons = findAllPokemons(getDb());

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