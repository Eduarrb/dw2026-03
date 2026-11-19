const boton = document.querySelector('.nav__container__iconMenu');

const menu = document.querySelector('.nav__container__menu');

boton.addEventListener('click', function(){
    // menu.classList.add('active');
    menu.classList.toggle('active');
});