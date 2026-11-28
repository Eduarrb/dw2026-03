const btn = document.querySelector('button');
const popupCaja = document.querySelector('.popup-caja');
const popupClose = document.querySelector('.popup-close');

btn.addEventListener('click', function() {
    // console.log('hiciste click');
    popupCaja.classList.add('mostrarCaja');
});

popupClose.addEventListener('click', () => {
    popupCaja.classList.remove('mostrarCaja');
});

popupCaja.addEventListener('click', (e) => {
    // console.log(e);
    if(e.target.classList.contains('mostrarCaja')) {
        e.target.classList.remove('mostrarCaja');
    }
});

window.addEventListener('keyup', function(e){
    // console.log(e);
    if(e.code === 'Escape') {
        popupCaja.classList.remove('mostrarCaja');
    }
});