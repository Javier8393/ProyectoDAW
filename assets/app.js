import './styles/app.css';

const menu = document.querySelector('.menu-toggle');
menu?.addEventListener('click', () => {
    const abierto = document.querySelector('.container-izquierda').classList.toggle('active');
    menu.setAttribute('aria-expanded', String(abierto));
});

document.querySelector('#buscadorInput')?.addEventListener('input', (event) => {
    const texto = event.target.value.toLocaleLowerCase('es').trim();
    for (const fila of document.querySelectorAll('#myTable tbody tr')) {
        fila.hidden = !fila.textContent.toLocaleLowerCase('es').includes(texto);
    }
});

for (const form of document.querySelectorAll('form[data-confirm]')) {
    form.addEventListener('submit', (event) => {
        if (!confirm(form.dataset.confirm)) event.preventDefault();
    });
}
