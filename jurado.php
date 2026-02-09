<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Elección Reina CTI</title>
<style>
/* Aquí va tu CSS existente, el mismo que enviaste */
</style>
</head>
<body>
<div id="content"></div>

<script>
let ultimaVista = null;
let puntajes = {};

// Función para actualizar la pantalla
async function actualizar() {
    try {
        let resp = await fetch("pan_jurado.php?ajax=1");
        let data = await resp.json();
        let content = document.getElementById('content');

        // Panel de espera
        if (data.mostrar_espera) {
            if (ultimaVista !== 'espera') {
                content.innerHTML = `<img src="esperas.jpg" style="display:block;margin:auto;max-width:80%;max-height:80%;">`;
                ultimaVista = 'espera';
            }
            return;
        }

        // Si hay candidata
        let key = data.candidata.nombre + "_" + data.candidata.etapa;

        if (!document.querySelector('.container') || ultimaVista !== key) {
            ultimaVista = key;

            content.innerHTML = `
                <h1 class="etapa"></h1>
                <div class="container">
                    <div class="left-column">
                        <div class="box frase"></div>
                        <div class="des descripcion"></div>
                    </div>
                    <div class="center-column">
                        <div class="foto"><img src="" alt="Foto de la Candidata"></div>
                    </div>
                    <div class="right-column">
                        <div class="aspects"><h3>Aspectos a Calificar</h3></div>
                        <div class="puntaje">
                            <label>Puntaje Final</label>
                            <input type="number" class="puntaje-input" min="0" max="15">
                            <button class="enviar-btn">Enviar</button>
                        </div>
                    </div>
                </div>
                <footer>ELECCIÓN REINA CTI 2026-2027</footer>
            `;

            // Agregar aspectos
            let aspectsDiv = document.querySelector('.aspects');
            data.aspectos.forEach(a => {
                let btn = document.createElement('button');
                btn.className = 'aspect-btn';
                btn.textContent = a;
                aspectsDiv.appendChild(btn);
            });

            // Configurar botón enviar
            let enviarBtn = document.querySelector('.enviar-btn');
            enviarBtn.dataset.idCandidata = data.candidata.id_candidata;
            enviarBtn.dataset.idEtapa = data.candidata.id_etapa;

            enviarBtn.onclick = async () => {
                let input = document.querySelector('.puntaje-input');
                let puntaje = parseInt(input.value);
                if (isNaN(puntaje) || puntaje < 0 || puntaje > 15) {
                    alert("Ingrese un puntaje válido entre 0 y 15");
                    return;
                }

                let formData = new FormData();
                formData.append('id_candidata', enviarBtn.dataset.idCandidata);
                formData.append('id_etapa', enviarBtn.dataset.idEtapa);
                formData.append('puntaje', puntaje);
                formData.append('id_jurado', 1); // Reemplazar por el ID real del jurado logueado

                try {
                    let resp = await fetch('guardar_voto.php', {
                        method: 'POST',
                        body: formData
                    });
                    let result = await resp.text();
                    alert(result);
                    input.value = '';
                } catch (err) {
                    console.error("Error enviando voto:", err);
                }
            };
        }

        // Actualizar datos dinámicos
        document.querySelector('.etapa').textContent = data.candidata.etapa;
        document.querySelector('.frase').textContent = data.candidata.frase;
        document.querySelector('.descripcion').textContent = data.candidata.descripción;
        document.querySelector('.foto img').src = `IMAGES/${data.candidata.fotografia}`;

    } catch (err) {
        console.error("Error cargando datos:", err);
    }
}

document.addEventListener('DOMContentLoaded', () => {
    actualizar();
    setInterval(actualizar, 1000);
});
</script>
</body>
</html>