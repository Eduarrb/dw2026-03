const obtenerJson = async (nombre) => {
    try {
        const res = await axios.get(`https://pokeapi.co/api/v2/pokemon/${nombre}`);
        // console.log(res.data);
        return res.data;
    } catch (error) {
        console.log(error);
    }
}

const form = document.querySelector('form');
const inputName = document.querySelector('input[name=nombre]');
const alerta = document.querySelector('.relleno');
const pokeNombre = document.querySelector('h2');
const pokeImagen = document.querySelector('.pokeImagen');
const pokeData = document.querySelector('.pokeData');

form.addEventListener('submit', async function(e) {
    // console.log(e);
    e.preventDefault();
    const nombrePokemon = inputName.value;
    if(!nombrePokemon) {
        alerta.textContent = 'Por favor ingresa un pokemon';
        return;
    }
    alerta.textContent = '';
    let pokemon = await obtenerJson(nombrePokemon);
    // console.log(pokemon);
    const plantilla = `
        <ul>
            <li><strong>HP:</strong> ${pokemon.stats[0].base_stat}</li>
            <li><strong>Attack:</strong> ${pokemon.stats[1].base_stat}</li>
            <li><strong>Defense:</strong> ${pokemon.stats[2].base_stat}</li>
            <li><strong>Special-Attack:</strong> ${pokemon.stats[3].base_stat}</li>
            <li><strong>Special-Defense:</strong> ${pokemon.stats[4].base_stat}</li>
            <li><strong>Speed:</strong> ${pokemon.stats[5].base_stat}</li>
        </ul>
    `;
    pokeData.innerHTML = plantilla;
    pokeImagen.innerHTML = `<img src="${pokemon.sprites.front_default}" alt="${pokemon.name}">`;
    pokeNombre.textContent = pokemon.name;
    inputName.value = '';
});