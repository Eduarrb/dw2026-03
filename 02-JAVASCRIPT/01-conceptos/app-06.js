// ⚡⚡ ARROW FUNCTIONS

var nombre = 'Juan';

function saludar() {
    console.log('hola mundo');
}

saludar();

// saludar2();

const saludar2 = () => {
    console.log('hola a todos');
}

saludar2();

const sumar = (num1, num2) => {
    console.log(num1 + num2);
}

sumar(1, 2);

const calcEdad = (fechaNacimiento, nombre, ciudad) => {
    return 2026 - fechaNacimiento;
}

let res1 = calcEdad(1830);
console.log(res1);

const calcEdad2 = fechaNacimiento => {
    return 2026 - fechaNacimiento;
}

console.log(calcEdad2(2016));

const calcEdad3 = fNac => 2026 - fNac;

console.log(calcEdad3(1993));
