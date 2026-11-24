// ⚡⚡ FUNCTIONS || REGULAR EXPRESION FUNCTION

function saludar () {
    console.log('Hola a todos');
}

// saludar();

// parametros
function sumar (num1, num2) {
    let res = num1 + num2;
    console.log(res);
}

// cunado se ejecuta -> pasamos argumentos
// sumar(1, 3);
// sumar(10, 25);

// variable global
let nombre = 'pedro';

// function calcEdad(anioNacimiento, nombre) {
//     let edad = 2026 - anioNacimiento;
//     let res = `${nombre} tiene ${edad} años de edad`;
//     console.log(res);
// }

// function calcEdad(anioNacimiento) {
//     // dentro del scope, ambito, contexto de la funcion
//     nombre = 'Sebastian'; // privada
//     let edad = 2026 - anioNacimiento;
//     let res = `${nombre} tiene ${edad} años de edad`;
//     console.log(res);
// }

// calcEdad(1990);
// console.log(nombre);

// function calcEdad(anioNacimiento, nombre) {
//     let edad = 2026 - anioNacimiento;
//     let res = `${nombre} tiene ${edad} años de edad`;
//     return res;
// }

// let res = calcEdad(1971, 'Sara'); // Sara...

const bloque = document.querySelector('.bloque');
// // bloque.innerHTML = calcEdad(2000, 'Carlos'); // Carlos ...
// bloque.innerHTML = res;

function calcEdad(anioNacimiento) {
    return 2026 - anioNacimiento;
}

// console.log(calcEdad(2020));

// function printUsuario (nombre, anioNacimiento) {
//     let edad = calcEdad(anioNacimiento);
//     let res = `El usuario ${nombre} tiene ${edad} años de edad`;
//     console.log(res);
//     return res;
// }

function printUsuario (nombre, anioNacimiento, fn) {
    let edad = fn(anioNacimiento);
    let res = `El usuario ${nombre} tiene ${edad} años de edad`;
    console.log(res);
}

printUsuario('Pedro', 2001, calcEdad);


// bloque.innerHTML = printUsuario('Juan', 2010);

