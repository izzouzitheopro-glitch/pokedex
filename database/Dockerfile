# Step 10, ★★★★ challenge: an image of the database with the Pokémon inside, for a host such as Railway
# where you cannot mount the ./database folder.
FROM mariadb:11.4

# Every .sql file in this folder is imported at the first start of the container.
COPY pokedex.sql /docker-entrypoint-initdb.d/
