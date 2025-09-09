//btn Normativas
let btnNormativas = document.getElementById('btn-normativas');

btnNormativas.addEventListener('click', function () {
    let contenTrabajadores = document.getElementById('contendor-trabajadores');
    contenTrabajadores.style.display = 'none' ? 'block' : 'none';
});

let btnGraficas = document.getElementById('btn-graficas');

btnGraficas.addEventListener('click', function () {
    contenTrabajadores.style.display = 'none' ? 'block' : 'none';

});
//Btn AddTrabajador 
let overlays = document.getElementById('overlay');

function overlay() {
    const visible = window.getComputedStyle(overlays).display === 'block';
    overlays.style.display = visible ? 'none' : 'block';


}

let btnAddTrabajadores = document.getElementById('btn-addTrabajador');
let formAddTrabajadores = document.querySelector('.formulario-addTrabajadores');

btnAddTrabajadores.addEventListener('click', function () {
    let formAddTrabajadores = document.querySelector('.formulario-addTrabajadores');
    formAddTrabajadores.style.display = 'none' ? 'block' : 'none';
    overlay();
});
let btnCerrarAdd = document.getElementById('btn-cerrarAddTrabajadores');
btnCerrarAdd.addEventListener('click', function () {
    formAddTrabajadores.style.display = 'none';
    overlay();


});

//card trabajadores 
let cardTrabajadores = document.querySelectorAll('.card-trabajadores');

/*
let btnCancelasSms = document.getElementById('btn-cancelar_sms');
let mensajeDelete = document.getElementById('mensaje');
let borrarCard = document.querySelectorAll('.btn-borrar-card');
let tarjetaAEliminar = null;

borrarCard.forEach(btn => {
    btn.addEventListener('click', function () {
        tarjetaAEliminar = this.closest('.card-trabajadores');
        mensajeDelete.style.display = 'none' ? 'block' : 'none';
        overlay();
    })

});
*/
//Eliminar btn aceptar card trabajador
/*let btnAceptar = document.querySelectorAll('.btn-aceptar-sms')
btnAceptar.forEach(boton => {
    boton.addEventListener('click', function () {
        if (tarjetaAEliminar) {
            tarjetaAEliminar.remove();
            tarjetaAEliminar = null;
        }
        mensajeDelete.style.display = 'none';
        overlay();
    })
})
//eliminar btn cancelar

btnCancelasSms.addEventListener('click', function () {
    mensajeDelete.style.display = 'block' ? 'none' : 'block';
    overlay();

});


*/
//fetch panel 

const contenedor = document.getElementById('contenedor-trabajadores');




//consultas card ajax y creacion dinamica
const contenedorCards = document.querySelector('#contenedor-cards-trabajadores'); // Asegúrate de tener este contenedor en tu HTML

formAddTrabajadores.addEventListener('submit', function (e) {
    e.preventDefault();

    const nombre = document.getElementById('nombre').value.trim();
    const codigo = document.getElementById('codigo').value.trim();

    if (nombre === '' || codigo === '') {
        alert('Por favor completa todos los campos.');
        return;
    }

    const formData = new FormData();
    formData.append('nombre', nombre);
    formData.append('codigo', codigo);

    fetch('api/agregar_trabajador.php', {
        method: 'POST',
        body: formData
    })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                console.log('Trabajador agregado:', data);

                // 👉 Crear la tarjeta usando el HTML que me diste
                const cardHTML = `
                <div class="card-trabajadores" data-id="${data.id}">
                    <div class="n-nombre-trabajador">
                        <p><strong>${data.id}</strong></p>
                        <h3>${data.nombre}</h3>
                    </div>
                    <p class="codigo-trabajador"> <strong>Código:</strong><strong>${data.codigo}</strong> </p>
                    <div class="precentismo-contenedor">
                        <p><strong>Precentismo</strong></p>
                        <div  class="grupo-check">
                         <input type="checkbox" data-grupo="trabajador-1-precentismo" class="checkbox verde">
                        <input type="checkbox" data-grupo="trabajador-1-precentismo" class="checkbox rojo">

                        </div>
                    </div>
                    <div class="contenedor-normativa">
                        <p><strong>Normativa:</strong></p>
                        <div class="normativas">
                            <div>
                                <label for="apert">Apertura</label>
                                <label for="col-semana">Colocar la Semana</label>
                                <label for="aplicacion">Aplicacion de Producto</label>
                                <label for="conteo">Conteo de Flor</label>
                                <label for="cierre-area">Cierre de Area</label>
                            </div>
                            <div>
                                <div  class="grupo-check"><input class="checkbox verde" type="checkbox"><input class="checkbox rojo" type="checkbox"></div>
                                <div  class="grupo-check"><input class="checkbox verde" type="checkbox"><input class="checkbox rojo" type="checkbox"></div>
                                <div  class="grupo-check"><input class="checkbox verde" type="checkbox"><input class="checkbox rojo" type="checkbox"></div>
                                <div  class="grupo-check"><input class="checkbox verde" type="checkbox"><input class="checkbox rojo" type="checkbox"></div>
                                <div  class="grupo-check"><input class="checkbox verde" type="checkbox"><input class="checkbox rojo" type="checkbox"></div>
                            </div>
                        </div>
                    </div>
                    <div class="btn-card">
                        <button class="btn-borrar-card bin">
                            <img src="src/galeria/delete_24dp_F56E6EC5_FILL0_wght400_GRAD0_opsz24.svg" alt="">
                        </button>
                        <button class="save"><img src="src/galeria/save_24dp_3CC3BE_FILL0_wght400_GRAD0_opsz24.svg" alt=""></button>
                    </div>
                </div>
            `;

                // 👉 Insertarlo al final
                contenedorCards.insertAdjacentHTML('beforeend', cardHTML);

                // Opcional: limpiar y cerrar formulario
                formAddTrabajadores.reset();
                formAddTrabajadores.style.display = 'none';
                overlays.style.display = 'none';

                // Opcional: agregar eventos al botón de borrar si es necesario
                // agregarEventosBorrar(); 
            } else {
                alert('Error al agregar: ' + data.error);
            }
        })
        .catch(error => {
            console.error('Error en la petición:', error);
            alert('Error en la comunicación con el servidor');
        });
});


//Listar trabajadores

document.addEventListener('DOMContentLoaded', function () {
    cargarTrabajadoresDesdeBD();
});

function cargarTrabajadoresDesdeBD() {
    fetch('api/listar_trabajadores.php')
        .then(res => {
            if (!res.ok) throw new Error('Error en la respuesta del servidor');
            return res.json();
        })
        .then(data => {
            if (!data.success) {
                console.error('Error en el servidor:', data.error);
                return;
            }

            contenedorCards.innerHTML = ''; // Limpias las cards primero para evitar duplicados

            data.trabajadores.forEach((trabajador, index) => { // usamos index aquí
                const cardHTML = `
                    <div class="card-trabajadores" data-id="${trabajador.id}">
                        <div class="n-nombre-trabajador">
                            <p><strong>${index + 1}</strong></p> <!-- Número bonito, NO id real -->
                            <h3>${trabajador.nombre}</h3>
                        </div>
                        <p class="codigo-trabajador"> <strong>Código:</strong><strong>${trabajador.codigo}</strong> </p>
                        <div class="precentismo-contenedor">
                            <p><strong>Precentismo</strong></p>
                            <div  class="grupo-check">
                                <input class="checkbox verde" type="checkbox">
                                <input class="checkbox rojo" type="checkbox">
                            </div>
                        </div>
                        <div class="contenedor-normativa">
                            <p><strong>Normativa:</strong></p>
                            <div class="normativas">
                                <div>
                                    <label for="apert">Apertura</label>
                                    <label for="col-semana">Colocar la Semana</label>
                                    <label for="aplicacion">Aplicacion de Producto</label>
                                    <label for="conteo">Conteo de Flor</label>
                                    <label for="cierre-area">Cierre de Area</label>
                                </div>
                                <div>
                                    <div  class="grupo-check"><input class="checkbox verde" type="checkbox"><input class="checkbox rojo" type="checkbox"></div>
                                    <div  class="grupo-check"><input class="checkbox verde" type="checkbox"><input class="checkbox rojo" type="checkbox"></div>
                                    <div  class="grupo-check"><input class="checkbox verde" type="checkbox"><input class="checkbox rojo" type="checkbox"></div>
                                    <div  class="grupo-check"><input class="checkbox verde" type="checkbox"><input class="checkbox rojo" type="checkbox"></div>
                                    <div  class="grupo-check"><input class="checkbox verde" type="checkbox"><input class="checkbox rojo" type="checkbox"></div>
                                </div>
                            </div>
                        </div>
                        <div class="btn-card">
                            <button class="btn-borrar-card bin">
                                <img src="src/galeria/delete_24dp_F56E6EC5_FILL0_wght400_GRAD0_opsz24.svg" alt="">
                            </button>
                            <button class="save"><img src="src/galeria/save_24dp_3CC3BE_FILL0_wght400_GRAD0_opsz24.svg" alt=""></button>
                        </div>
                    </div>
                `;
                contenedorCards.insertAdjacentHTML('beforeend', cardHTML);
            });
            agregarEventosBorrar();
        })
        .catch(error => {
            console.error('Error al cargar trabajadores:', error);
        });
}

function agregarEventosBorrar() {
    document.querySelectorAll('.btn-borrar-card').forEach(btn => {
        btn.onclick = function () {
            const card = btn.closest('.card-trabajadores');
            const trabajadorId = card.getAttribute('data-id');

            if (confirm('¿Estás seguro de eliminar este trabajador?')) {
                // Llamada a PHP para eliminar de la BD
                const formData = new FormData();
                formData.append('id', trabajadorId);

                fetch('api/eliminar_trabajador.php', {
                    method: 'POST',
                    body: formData
                })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            card.remove(); // Elimina la tarjeta del DOM
                            console.log('Trabajador eliminado correctamente');
                        } else {
                            alert('Error al eliminar: ' + data.error);
                        }
                    })
                    .catch(error => {
                        console.error('Error en la petición:', error);
                        alert('Error en la comunicación con el servidor');
                    });
            }
        };
    });
}

//check
 document.addEventListener('change', function(event) {
    // Verificamos si el checkbox está dentro de un grupo-check
    if (event.target.matches('.grupo-check input[type="checkbox"]')) {
      const group = event.target.closest('.grupo-check');
      const checks = group.querySelectorAll('input[type="checkbox"]');
      checks.forEach(other => {
        if (other !== event.target) {
          other.checked = false;
        }
      });
    }
  });
