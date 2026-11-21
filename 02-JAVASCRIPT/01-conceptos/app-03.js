// ⚡⚡ template strings

let nombre = 'Jorge';
let apellido = 'Quintana';
let edad = 45;

// Bienvenido Jorge Quitana de 45 años
const saludo = 'Bienvenido ' + nombre + " " + apellido + " de " + edad + ' años';
console.log(saludo);

// alt + 96 || alt gr + }
const saludo2 = `Bienvenido ${nombre} ${apellido} de ${edad} años`;

console.log(saludo2);

const bloque = document.querySelector('.bloque');

// bloque.innerHTML = saludo2;
const plantilla = `
    <h1>
        ${saludo2}
    </h1>
`;

bloque.innerHTML = plantilla;
// console.log(plantilla);