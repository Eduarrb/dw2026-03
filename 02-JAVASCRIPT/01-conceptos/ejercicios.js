/*
Filtrar números pares
Ejercicio. Recibe un arreglo de números y devuelve un arreglo que contenga solo los pares.
*/

// Paso 1. Recibe el arreglo en el parámetro numeros.
const obtenerPares = (numeros) => {
  // Paso 2. Usa filter para revisar cada número del arreglo.
  const pares = numeros.filter((numero) => {
    // Paso 3. Calcula el resto de dividir el número entre 2.
    const resto = numero % 2;

    // Paso 4. Si el resto es 0, devuelve true y filter conserva el número.
    return resto === 0;
  });

  // Paso 5. Devuelve el arreglo filtrado.
  return pares;
};

console.log(obtenerPares([1, 2, 3, 4, 5, 6])); // [2, 4, 6]
console.log(obtenerPares([1, 3, 5]));          // []

/*
Detectar un dígito en un texto
Ejercicio. Devuelve true si un texto contiene al menos un dígito del 0 al 9.
*/

// Paso 1. Recibe el texto en la función flecha.
const contieneDigito = (texto) => {
  // Paso 2. Crea una expresión regular. \d representa un dígito.
  const patron = /\d/;

  // Paso 3. Usa test para buscar una coincidencia en el texto.
  // Si encuentra un dígito, devuelve true. Si no, devuelve false.
  return patron.test(texto);
};

console.log(contieneDigito("Casa 7")); // true
console.log(contieneDigito("Casa"));   // false

/*
Validar un código de cuatro dígitos
Ejercicio. Comprueba si un código está formado por exactamente cuatro dígitos.
*/

// Paso 1. Recibe el código como texto para conservar ceros iniciales.
const esCodigoValido = (codigo) => {
  // Paso 2. Crea el patrón para revisar el código completo.
  // ^ indica el comienzo del texto.
  // \d{4} pide cuatro dígitos seguidos.
  // $ indica el final del texto.
  const patron = /^\d{4}$/;

  // Paso 3. Devuelve el resultado de la validación.
  return patron.test(codigo);
};

console.log(esCodigoValido("0427"));  // true
console.log(esCodigoValido("12345")); // false
console.log(esCodigoValido("A123"));  // false

/*
Contar las vocales de un texto
Ejercicio. Cuenta las vocales de un texto, incluidas las mayúsculas, las vocales con tilde y la ü.

*/

// Paso 1. Recibe el texto en la función flecha.
const contarVocales = (texto) => {
  // Paso 2. Los corchetes indican qué caracteres pueden coincidir.
  // g busca todas las coincidencias.
  // i permite encontrar minúsculas y mayúsculas.
  const patron = /[aeiouáéíóúü]/gi;

  // Paso 3. match devuelve un arreglo con las vocales encontradas.
  // Si no encuentra ninguna, devuelve null y usamos [].
  const vocales = texto.match(patron) || [];

  // Paso 4. Usa length para contar los elementos del arreglo.
  return vocales.length;
};

console.log(contarVocales("Árbol"));  // 2 ("Á" y "o")
console.log(contarVocales("rrr"));    // 0