{
    for (const control of document.querySelectorAll('input[data-mostrar-contrasena]')) {
        const campos = control.getAttribute('aria-controls').split(/\s+/).map(id => document.getElementById(id));
        const actualizarVisibilidad = () => {
            for (const campo of campos) {
                campo.type = control.checked ? 'text' : 'password';
            }
        };
        control.closest('label').hidden = false;
        control.addEventListener('change', actualizarVisibilidad);
        actualizarVisibilidad();
    }
}

{
    const buscador = document.getElementById('buscar-raza');
    if (buscador) {
        const selector = document.getElementById('perro-raza');
        const estado = document.getElementById('resultado-razas');
        const [opcionVacia, ...razas] = selector.options;
        const normalizar = texto => texto.normalize('NFD').replace(/\p{M}/gu, '').toLowerCase().trim();
        document.getElementById('filtro-raza').hidden = false;

        buscador.addEventListener('input', () => {
            const filtro = normalizar(buscador.value);
            const coincidencias = razas.filter(opcion => normalizar(opcion.textContent).includes(filtro));
            estado.textContent = coincidencias.length === 0 ? 'No se encontraron razas.' : '';

            const elegida = selector.selectedOptions[0];
            if (elegida?.value && !coincidencias.includes(elegida)) {
                coincidencias.unshift(elegida);
            }
            selector.replaceChildren(opcionVacia, ...coincidencias);
            selector.value = elegida?.value ?? '';
        });

        buscador.addEventListener('keydown', evento => {
            if (evento.key === 'Enter' && !evento.isComposing) {
                evento.preventDefault();
                selector.focus();
            }
        });
    }
}
