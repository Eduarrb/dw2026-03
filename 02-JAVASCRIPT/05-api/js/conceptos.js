// VANILLA JS - DOS TIPOS DE EJECUCIONES
// SINCRONAS Y ASINCRONAS

// ⚡⚡ SINCRONAS

let nombre = 'Juan';

// console.log(nombre);

const saludar = () => {
    console.log('Hola mundo');
}

// saludar();

// ⚡⚡ ASINCRONAS

// setInterval(function(){
//     console.log('timin');
// },1000)

// console.log('este es un saludo');

saludar();

// JSON -> Javascript Object Notation

// fetch('data/usuarios.json')
fetch('https://pokeapi.co/api/v2/pokemon/pikachu')
    .then(
        async function (res) {
            // console.log(res)
            let data = await res.json()
            console.log(data);
        }
    ) // response
    .catch(
        function (error) {
            console.log(error)
        }
    ) // errores


