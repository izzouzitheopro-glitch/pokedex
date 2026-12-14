
let allPokemons = [];

const criteria = {
  query: '',
  sort: 'number',
};

let currentPokemon = null;

const listElement = document.querySelector('#pokemon-list');
const listStatus = document.querySelector('#list-status');
const searchInput = document.querySelector('#search');
const sortButton = document.querySelector('#sort');

function createCard(pokemon) {
  const number = document.createElement('span');
  number.className = 'card-number';
  number.textContent = `#${pokemon.number}`;

  const image = document.createElement('img');
  image.className = 'card-image';
  image.src = pokemon.image;
  image.alt = '';
  image.width = 72;
  image.height = 72;

  const name = document.createElement('span');
  name.className = 'card-name';
  name.textContent = pokemon.name;

  const card = document.createElement('button');
  card.type = 'button';
  card.className = 'card';
  card.dataset.id = pokemon.id;
  card.append(number, image, name);
  card.classList.toggle('card-in-team', isInTeam(pokemon.id));

  const item = document.createElement('li');
  item.append(card);
  return item;
}

function renderList(pokemons) {
  listElement.replaceChildren();

  for (const pokemon of pokemons) {
    listElement.append(createCard(pokemon));
  }

  if (pokemons.length === 0) {
    listStatus.textContent = 'Aucun Pokémon ne correspond à votre recherche.';
  } else {
    listStatus.textContent = '';
  }
}

function normalize(text) {
  return text.normalize('NFD')
    .replace(/[\u0300-\u036f]/g, '')
    .toLowerCase();
}

function getVisiblePokemons() {
  const query = normalize(criteria.query.trim());

  let visible;

  if (query === '') {
    visible = allPokemons;
  } else {
    visible = allPokemons.filter((pokemon) => {
      const nameMatches = normalize(pokemon.name).includes(query);
      const numberMatches = pokemon.number.includes(
        query.replace(/^#/, '').padStart(3, '0')
      );
      return nameMatches || numberMatches;
    });
  }

  const sorted = visible.slice();

  if (criteria.sort === 'name') {
    sorted.sort((a, b) => a.name.localeCompare(b.name, 'fr'));
  } else {
    sorted.sort((a, b) => a.id - b.id);
  }

  return sorted;
}

function refreshList() {
  renderList(getVisiblePokemons());
}

function setupList() {
  searchInput.addEventListener('input', () => {
    criteria.query = searchInput.value;
    refreshList();
  });

  sortButton.addEventListener('click', () => {
    if (criteria.sort === 'number') {
      criteria.sort = 'name';
      sortButton.textContent = 'A';
      sortButton.setAttribute('aria-label', 'Trier par numéro');
    } else {
      criteria.sort = 'number';
      sortButton.textContent = '#';
      sortButton.setAttribute('aria-label', 'Trier par nom');
    }

    refreshList();
  });

  listElement.addEventListener('click', (event) => {
    const card = event.target.closest('.card');

    if (card) {
      showDetail(Number(card.dataset.id));
    }
  });

  document.querySelector('#detail-prev').addEventListener('click', () => {
    showDetail(currentPokemon.id - 1);
  });

  document.querySelector('#detail-next').addEventListener('click', () => {
    showDetail(currentPokemon.id + 1);
  });
}

function createTypePill(type) {
  const pill = document.createElement('li');
  pill.className = 'type-pill';
  pill.dataset.type = type.key;
  pill.textContent = type.label;
  return pill;
}

function createStatRow(stat) {
  const label = document.createElement('span');
  label.className = 'stat-label';
  label.textContent = stat.label;

  const value = document.createElement('span');
  value.className = 'stat-value';
  value.textContent = String(stat.value).padStart(3, '0');

  const fill = document.createElement('span');
  fill.className = 'stat-fill';
  fill.style.width = `${Math.round((stat.value / 255) * 100)}%`;

  const bar = document.createElement('span');
  bar.className = 'stat-bar';
  bar.append(fill);

  const row = document.createElement('li');
  row.className = 'stat';
  row.append(label, value, bar);

  return row;
}

function showDetail(id) {
  const pokemon = allPokemons.find((item) => item.id === id);

  if (!pokemon) {
    return;
  }

  currentPokemon = pokemon;

  document.querySelector('#view-detail').dataset.type =
    pokemon.types[0].key;

  document.querySelector('#detail-name').textContent = pokemon.name;
  document.querySelector('#detail-number').textContent = `#${pokemon.number}`;

  const image = document.querySelector('#detail-image');
  image.src = pokemon.image;
  image.alt = pokemon.name;

  document.querySelector('#detail-weight').textContent = pokemon.weight;
  document.querySelector('#detail-height').textContent = pokemon.height;
  document.querySelector('#detail-abilities').textContent =
    pokemon.abilities.join('\n');
  document.querySelector('#detail-description').textContent =
    pokemon.description;

  const typesList = document.querySelector('#detail-types');
  typesList.replaceChildren();

  for (const type of pokemon.types) {
    typesList.append(createTypePill(type));
  }

  const statsList = document.querySelector('#detail-stats');
  statsList.replaceChildren();

  for (const stat of pokemon.stats) {
    statsList.append(createStatRow(stat));
  }

  document.querySelector('#detail-prev').disabled = pokemon.id === 1;
  document.querySelector('#detail-next').disabled =
    pokemon.id === allPokemons.length;

  updateTeamButton(pokemon);
  showView('detail');
}
