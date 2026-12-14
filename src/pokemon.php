<?php
// Step 5: turns database rows into the clean Pokémon the JavaScript expects.
// Levels: ★ easy, ★★ medium, ★★★ hard. toPokemon() and its helpers are provided.
// It is Monday's toPokemon(), written in PHP: the server now does the work.

const STAT_LABELS = [
    'hp' => 'PV',
    'attack' => 'ATQ',
    'defense' => 'DÉF',
    'special_attack' => 'ATQ SPÉ',
    'special_defense' => 'DÉF SPÉ',
    'speed' => 'VIT',
];

/**
 * 7 -> "007"
 */
function formatNumber(int $id): string
{
    return str_pad((string) $id, 3, '0', STR_PAD_LEFT);
}

/**
 * 0.5 -> "0,5 m" (French decimal comma).
 */
function formatMeasure(float $value, string $unit): string
{
    return number_format($value, 1, ',', ' ') . ' ' . $unit;
}

/**
 * Builds a clean Pokémon, in the exact shape of Monday's objects.
 *
 * @param array $row a row of the pokemon table
 * @param array $types [['key' => 'grass', 'label' => 'Plante'], ...]
 * @param string[] $abilities ['Engrais', 'Chlorophylle']
 */
function toPokemon(array $row, array $types, array $abilities): array
{
    $stats = [];
    foreach (STAT_LABELS as $column => $label) {
        $stats[] = [
            'key' => str_replace('_', '-', $column),
            'label' => $label,
            'value' => (int) $row[$column],
        ];
    }

    return [
        'id' => (int) $row['id'],
        'number' => formatNumber((int) $row['id']),
        'name' => $row['name'],
        'types' => $types,
        'height' => formatMeasure((float) $row['height_m'], 'm'),
        'weight' => formatMeasure((float) $row['weight_kg'], 'kg'),
        'abilities' => $abilities,
        'description' => $row['description'],
        'image' => $row['image'],
        'stats' => $stats,
    ];
}

/**
 * ★★ Types of every Pokémon, in one query, grouped by Pokémon: [1 => [['key' => 'grass', 'label' => 'Plante'], ...], ...]
 */
function findTypesById(PDO $db): array
{
    $typesById = [];
    // TODO ★★ Same pattern as findAbilitiesById() just below, with the pokemon_type and type tables.
    //         Instructions: step 5 page, section « Les types ».
    return $typesById;
}

/**
 * Abilities of every Pokémon, in one query, grouped by Pokémon: [1 => ['Engrais', 'Chlorophylle'], ...]
 * Provided: the model for findTypesById() just above.
 */
function findAbilitiesById(PDO $db): array
{
    $abilitiesById = [];
    $sql = 'SELECT pa.pokemon_id, a.label
            FROM pokemon_ability pa
            JOIN ability a ON a.ability_key = pa.ability_key
            ORDER BY pa.pokemon_id, pa.slot';
    foreach ($db->query($sql) as $row) {
        $abilitiesById[$row['pokemon_id']][] = $row['label'];
    }
    return $abilitiesById;
}

/**
 * ★ All the Pokémon, ordered by number, each one turned into a clean array with toPokemon().
 */
function findAllPokemons(PDO $db): array
{
    $typesById = findTypesById($db);
    $abilitiesById = findAbilitiesById($db);

    $pokemons = [];
    // TODO ★ Instructions: step 5 page, section « Les Pokémon ».
    return $pokemons;
}

/**
 * ★★★ One Pokémon, or null if this id does not exist.
 * The id comes from the address (api/pokemon.php?id=25): use a prepared query, never put it into the SQL text.
 */
function findPokemon(PDO $db, int $id): ?array
{
    // TODO ★★★ Instructions: step 5 page, section « Un seul Pokémon ».
    return null;
}
