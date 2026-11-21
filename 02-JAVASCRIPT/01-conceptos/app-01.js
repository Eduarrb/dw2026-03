/*
    JAVASCRIPT - VANILLA

    - Lenguaje de programación basado en el navegador
    - JS va a manejar todo como si fuera un tipo de objeto -> numbers, arrays, strings, booleans, objetos
    - No es necesario termianr las lienas de codigo con punto y coma
    - JS es key sensitive
        var nombreCompleto = 'juan';
        console.log(nombreCompleto);
    
    - JS su funcion principal es manipular el DOM -> Document Object Model

    - JS se ejecuta del lado del CLIENTE
    - Version 2015, JS se peude ejecutar del lado del servidor NODE JS
*/

// ⚡⚡ TIPOS DE DATOS
// 1. STRINGS

// var nombre = 'Juan';
// const o let

// string nombre = 'Pedro';
// int numA = 10;

let nombre = 'Juan';
let apellido = "Perez";
const dni = '123456789';

// console.log(nombre);
// console.log(apellido);

console.log(nombre.length);
console.log(nombre.toUpperCase());

nombre = 'Juancito';
// console.log(nombre);
// dni = '987654321';
// 0 1 2 3
// J u a n
console.log(nombre[0]);

let parrafo = "Lorem ipsum dolor sit amet consectetur, adipisicing elit. Laudantium doloribus corrupti, facere suscipit voluptatum cum id eligendi! Dolorem natus tenetur molestiae alias itaque repellendus, adipisci cumque eligendi dignissimos hic. Error Ñ";

console.log(parrafo.length);
console.log(parrafo[parrafo.length - 1]);

// CONCATENAR STRINGS
let nombreCompleto = nombre + " " + apellido;
console.log(nombreCompleto);

// John Eduardo Arroyo Bahamonde
// jarroyob@continental.edu.pe

// ejercicio
const dominio = "@continental.edu.pe";
const correo = nombre[0].toLowerCase() + apellido.toLowerCase() + dominio;
console.log(correo);

// const exclusiones = ['á', 'ñ', 'í'];
// const remplazo = ['a', 'n']
// condiciona de si tu nombre contiene uno de estos caracteres





