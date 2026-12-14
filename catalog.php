<?php
// Step 4: a first PHP page. The server builds the HTML, the browser only receives the result.
// Levels: ★ easy, ★★ medium. Do the ★ TODOs first, then the ★★ ones.

$pageTitle = 'Catalogue';

// Written by hand for now: in step 5, the Pokémon will come from the database.
$pokemons = [
    ['id' => 1, 'name' => 'Bulbizarre', 'type' => 'Plante'],
    ['id' => 4, 'name' => 'Salamèche', 'type' => 'Feu'],
    ['id' => 7, 'name' => 'Carapuce', 'type' => 'Eau'],
    ['id' => 25, 'name' => 'Pikachu', 'type' => 'Électrik'],
];
// TODO ★ Step 5: replace this hand-written array with the Pokémon of the database.
//        Instructions: step 5 page, section « Le catalogue depuis la base ».

// TODO ★★ Include the top of the page (partials/header.php). Instructions: step 4 page, section « L'en-tête ».
?>
<p class="status"><!-- TODO ★ The number of Pokémon in $pokemons. Instructions: step 4 page, section « Le nombre de Pokémon ». --> Pokémon</p>
<ul class="grid">
  <!-- TODO ★ One card per Pokémon: a foreach loop around the <li> below, the number on 3 digits. Instructions: step 4 page, sections « Une carte par Pokémon » and « Le numéro sur trois chiffres ». -->
  <li>
    <div class="card">
      <span class="card-number">#001</span>
      <img class="card-image" src="https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/1.png" alt="" width="72" height="72">
      <span class="card-name">Bulbizarre</span>
    </div>
  </li>
</ul>
<?php // TODO ★★ Include the bottom of the page (partials/footer.php). Instructions: step 4 page, section « Le pied de page ». ?>
