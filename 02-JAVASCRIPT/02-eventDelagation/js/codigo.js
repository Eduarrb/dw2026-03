const inputTarea = document.querySelector('.tarea');
const btn = document.querySelector('button');
const tareasBox = document.querySelector('ul');
const alerta = document.querySelector('.alerta');

btn.addEventListener('click', function(){
    if(inputTarea.value === '') {
        alerta.textContent = 'Debes agregar una tarea en el input';
    } else {
        alerta.textContent = '';
        const tarea = `<li class="item">${inputTarea.value}</li>`;
        tareasBox.insertAdjacentHTML('afterbegin', tarea);
        inputTarea.value = '';
    }
});

tareasBox.addEventListener('click', function(evento) {
    if(evento.target.tagName === 'LI') {
        evento.target.remove();
    } 
});



