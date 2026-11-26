// ⚡⚡ OBJECTS

// persona = 0x5435435443
const persona = {
    // PROPIEDADES
    nombre: 'Joe',
    apellido: 'Rodriguez',
    edad: 25,
    skills: ['php', 'nodejs', 'html'],
    casado: true,
    hobbies: {
        instrumento: 'Bateria',
        lectura: 'drama'
    }
}

// console.log(persona);

// humano = 0x524684536
const humano = persona;

// console.log(humano);

humano.altura = 1.70;
// console.log(humano);

// ⚡⚡ METODOS -> son funciones que pertenecen a un objeto

const usuario = {
    dni: '123456789',
    id: 'dsfdsf-2154-ywgqewq',
    username: 'Pepito123',
    edad: 20,
    saludar: function() {
        console.log('Hola a todos');
    },
    iniciarSesion: (user) => {
        let res = `el usaurio: ${user}, ha iniciado sesion correctamente`
        console.log(res);
    }
}

// console.log(usuario.id);

// usuario.saludar();

// usuario.iniciarSesion('JuancitoPower');

// ⚡ THIS ⚡
// THIS hace referencia al objeto en el cual se este ejecutando

const mascota = {
    tipo: 'felino',
    raza: 'angora',
    nombre: 'loki',
    peso: 3.5,
    jugar: function() {
        let res = `Mi gato ${this.nombre} esta jugando`
        console.log(res);
    },
    llamarThis: function() {
        console.log(this);
    },
    llamarThisEnFlecha: () => {
        console.log(this);
    }
}

console.log(mascota);

// Estamos llamando this de forma global -> window
console.log(this);
console.log(window);

mascota.llamarThis();

mascota.jugar();

mascota.llamarThisEnFlecha();