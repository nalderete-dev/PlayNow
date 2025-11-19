document.addEventListener("DOMContentLoaded", () => {

    const calContainer = document.getElementById("calendario");
    const titulo = document.getElementById("titulo-calendario");

    const popup = document.getElementById("popup-resumen");
    const popupTitulo = document.getElementById("popup-titulo");
    const popupReservas = document.getElementById("popup-reservas");
    const popupLibres = document.getElementById("popup-libres");
    const popupCerrar = document.getElementById("popup-cerrar");

    let mesActual, anioActual;

    const nombresMes = [
        "", "ENERO", "FEBRERO", "MARZO", "ABRIL", "MAYO", "JUNIO",
        "JULIO", "AGOSTO", "SEPTIEMBRE", "OCTUBRE", "NOVIEMBRE", "DICIEMBRE"
    ];

    function cargarMes(mes, anio) {
        fetch(`calendario.php?accion=datos&mes=${mes}&anio=${anio}`)
            .then(r => r.json())
            .then(data => {
                mesActual = data.mes;
                anioActual = data.anio;

                titulo.textContent = `${nombresMes[data.mes]} ${data.anio}`;

                calContainer.innerHTML = "";
                calContainer.style.gridTemplateColumns = `repeat(7, 1fr)`;

                for (let i = 1; i < data.primerDiaSemana; i++) {
                    const div = document.createElement("div");
                    div.className = "dia vacio";
                    calContainer.appendChild(div);
                }

                data.dias.forEach(d => {
                    const div = document.createElement("div");
                    div.className = `dia ${d.estado}`;
                    div.textContent = d.dia;

                    if (d.estado !== "gris") {
                        div.addEventListener("click", () => abrirPopup(d.fecha));
                    }

                    calContainer.appendChild(div);
                });
            });
    }

    function abrirPopup(fecha) {

        fetch(`calendario.php?accion=resumen&fecha=${fecha}`)
            .then(r => r.json())
            .then(data => {

                popupTitulo.textContent = `Reservas del ${data.fecha}`;

                popupReservas.innerHTML = "";
                popupLibres.innerHTML = "";

                // 🔵 CANCHAS LIBRES (arriba)
                if (data.libres.length === 0) {
                    popupLibres.innerHTML = `
                        <div class="item-libre">
                            <p>No queda ninguna libre.</p>
                        </div>
                    `;
                } else {
                    data.libres.forEach(c => {
                        popupLibres.innerHTML += `
                            <div class="item-libre">
                                <p>${c}</p>
                            </div>
                        `;
                    });
                }

                // 🔴 RESERVAS DEL DIA (abajo)
                if (data.reservas.length === 0) {
                    popupReservas.innerHTML = `
                        <div class="item-reserva">
                            <p>No hay reservas hechas.</p>
                        </div>
                    `;
                } else {
                    data.reservas.forEach(r => {
                        popupReservas.innerHTML += `
                            <div class="item-reserva">
                                <p><strong>${r.cancha}</strong></p>
                                <p>${r.hora} — ${r.cliente}</p>
                            </div>
                        `;
                    });
                }

                popup.classList.remove("popup-oculto");
            });
    }

    popupCerrar.addEventListener("click", () => {
        popup.classList.add("popup-oculto");
    });

    document.getElementById("mes-anterior").addEventListener("click", () => {
        let nuevoMes = mesActual - 1;
        let nuevoAnio = anioActual;
        if (nuevoMes === 0) {
            nuevoMes = 12;
            nuevoAnio--;
        }
        cargarMes(nuevoMes, nuevoAnio);
    });

    document.getElementById("mes-siguiente").addEventListener("click", () => {
        let nuevoMes = mesActual + 1;
        let nuevoAnio = anioActual;
        if (nuevoMes === 13) {
            nuevoMes = 1;
            nuevoAnio++;
        }
        cargarMes(nuevoMes, nuevoAnio);
    });

    const hoy = new Date();
    cargarMes(hoy.getMonth() + 1, hoy.getFullYear());
});
