document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('form-reserva');
    if (!form) return;

    form.addEventListener('submit', (event) => {
        const nombre = form.nombre.value.trim();
        const telefono = form.telefono.value.trim();
        const cancha = form.cancha.value;
        const fecha = form.fecha.value;
        const hora = form.hora.value;
        const errores = [];

        if (!nombre || !telefono || !cancha || !fecha || !hora) {
            errores.push('Completá todos los campos.');
        }

        const fechaObj = fecha ? new Date(fecha + 'T00:00:00') : null;
        const hoy = new Date();
        hoy.setHours(0, 0, 0, 0);

        if (!fechaObj || isNaN(fechaObj.getTime())) {
            errores.push('Seleccioná una fecha válida.');
        } else {
            if (fechaObj < hoy) {
                errores.push('La fecha debe ser futura.');
            }
            if (fechaObj.getDay() === 0) {
                errores.push('El complejo no abre los domingos.');
            }
        }

        if (errores.length) {
            event.preventDefault();
            alert(errores.join('\n'));
        }
    });
});