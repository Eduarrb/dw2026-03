// ⚡⚡ ARRAYS

let newArray = ['Joshi', 10, true, ['Juan', 25]];

// console.log(newArray);

// console.log(newArray.length);

// console.log(newArray[2]);

let personajes = ['Ryo', 'Ken', 'Mario', 'Kratos', 'Joshi'];

const bloque = document.querySelector('.bloque');

// bloque.innerHTML = personajes;

// ⚡⚡ LOOPS

// contador | condicion | adisión o sustración
//    contador = 5 |    5 < 5  |  
// i es una variable privada

let plantilla = ''; // <h1>ryo</h1> + <h1>key</h1>;

// console.log(plantilla);

for (let i = 0; i < personajes.length; i++) {
    // console.log(personajes[i]);
    // plantilla = `<h1>${personajes[i]}</h1>`;
    // plantilla = plantilla + `<h1>${personajes[i]}</h1>`;
    plantilla += `<h1>${personajes[i]}</h1>`;
}

// console.log(plantilla);

// console.log(i)
// let i = 0; // es una variable global

// while (i < personajes.length) {
//     console.log('desde while: ', personajes[i]);
//     i++;
// }

bloque.innerHTML = plantilla;


// ⚡⚡ Metodos de los arrays

personajes.forEach(function(e, indice) {
    console.log(indice, e);
});

let numHabitantes = [1000, 3000000, 45000, 3542321]