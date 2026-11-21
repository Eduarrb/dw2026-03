// ⚡⚡ Numbers
// operadores: matematicos, logicos y de comparacion
let num1 = 10;
let num2 = 3;
let num3 = '10';

let suma1 = num1 + num2;
console.log(suma1);

let suma2 = num1 + num3;
console.log(suma2);

// el signo "=" es de asiganción
// matematicos: +, -, /, *, 
// comparacion: <, <=, >, >=, == simple, === stricta, != simple, !== estricta

// console.log(num1 == Number(num3));
console.log(num1 == num3);
console.log(10 === '10');
console.log(num1 === num3);

let resta = num1 - num2;
console.log(resta);

let multi = num1 * num2;
console.log(multi);

let div = num1 / num2;
console.log(div);

let expo = num1 ** num2;
console.log(expo);

let raiz = Math.sqrt(25);
console.log(raiz);

// if else -> comparacion logica
if(num1 > num2) { // true
    console.log('num1 es mayor que num2')
}
else {
    console.log('num2 es mayor que num1');
}

// Los incrementos -> acortar codigo
let num4 = 1;
console.log(num4);
num4++;
console.log(num4);
num4++;
console.log(num4);
num4--;
console.log(num4);

// en n valor
let num5 = 30;
num5 = num5 + 5;
console.log(num5);

num5 += 10; // num5 = num5 + 10;
console.log(num5);

num5 -= 2;
console.log(num5);

num5 *= 2;
console.log(num5);

num5 /= 2;
console.log(num5);