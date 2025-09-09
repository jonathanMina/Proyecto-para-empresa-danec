<?php
session_start();
// Verificar sesión activa
if (!isset($_SESSION['usuario'])) {
    header("Location: /proyecto-s/login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="build/css/app.css">
    <title>Panel de supervición</title>
</head>

<body>
    <div class="centrado">
        <!--Navegacion -->
        <div class="contenedor-area-p">

            <a href="login.html" class="btn-exit-panel">

                <img src="src/galeria/logout_24dp_3CC3BE_FILL0_wght400_GRAD0_opsz24.svg" alt="">
                <p>Salir</p>
            </a>
            <header class="header-panel-s">
                <h2 class="cargo">Supervisor:</h2><span class="nombre-supervisor">Luis Araujo</span>
            </header>

            <div class="area-contenedor">
                <h3>Area:</h3><span>Polinización</span>
            </div>


           

            <div class="btn-contenedor_panel">
                <button class="btn btn-normativas" id="btn-normativas">Normativas <img
                        src="src/galeria/groups_24dp_FFFF_FILL0_wght400_GRAD0_opsz24.svg" alt=""></button>
                <a href="https://proyectosuper.netlify.app/" class="btn btn-normativas" id="btn-graficas">Graficas <img
                        src="src/galeria/timeline_24dp_FFFF_FILL0_wght400_GRAD0_opsz24.svg" alt=""></a>
                <button id="btn-addTrabajador" class="btn "><img
                        src="src/galeria/person_add_24dp_FFFF_FILL0_wght400_GRAD0_opsz24.svg" alt=""></button>
            </div>
        </div><!-- Fin Navegacion -->
    </div>
    <div class="contendor-addTrabajadores">
        <div class="centrado">
            <!--Formulario addTrabajador-->
            <div class="overlay" id="overlay"></div>

            <div class="modal" id="formulario">
           <form class="formulario-addTrabajadores" id="formulario-addTrabajadoresId" style="display: none;">
    <p id="btn-cerrarAddTrabajadores" class="btn-cerrarAddTrabajadores"><strong>X</strong></p>
    <fieldset>
        <label for="nombre">Ingrese el Nombre</label>
        <input type="text" id="nombre" name="nombre" required>
    </fieldset>
    <fieldset>
        <label for="codigo">Ingrese el Código</label>
        <input type="number" id="codigo" name="codigo" required>
    </fieldset>
    <fieldset>
        <button type="submit" class="btn">Guardar Cambios</button>
    </fieldset>
</form>

            </div>


        </div>
        <div id="contendor-trabajadores" class="contenedor-trabajadores " style="display: none;">

            <div class="centrado" id="contenedor-cards-trabajadores">
                <div id="mensaje" style="display: none;">
                    <div class="mensaje" >
                    
                        <p><strong>Está seguro!!</strong></p>
                        <div>
                            <button id="btn-cancelar_sms" class="btn btn-rojo">Cancelar</button>
                            <button  class="btn btn-aceptar-sms">Aceptar</button>
                        </div>
                    </div>
                </div>
                <div class="card-trabajadores">
               
                    <div class="n-nombre-trabajador">
                        <p><strong>1</strong></p>
                        <h3>Jonathan Mina Ortiz</h3>
                    </div>

                    <p class="codigo-trabajador"> <strong>Código:</strong><strong>4032</strong> </p>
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
                                <div  class="grupo-check">

                                    <input class="checkbox verde" type="checkbox">
                                    <input class="checkbox rojo " type="checkbox">
                                </div>
                                <div  class="grupo-check">
                                    <input class="checkbox verde" type="checkbox">
                                    <input class="checkbox rojo" type="checkbox">
                                </div>

                                <div  class="grupo-check">  
                                    <input class="checkbox verde" type="checkbox">
                                    <input class="checkbox rojo " type="checkbox">
                                </div>
                                <div class="grupo-check">
                                    <input class="checkbox verde" type="checkbox">
                                    <input class="checkbox rojo" type="checkbox">
                                </div>
                                <div  class="grupo-check">
                                    <input class="checkbox verde" type="checkbox">
                                    <input class="checkbox rojo" type="checkbox">
                                </div>
                            </div>

                        </div>




                    </div>


                    <div class="btn-card">
                        <button class="btn-borrar-card bin">
                            <img src="src/galeria/delete_24dp_F56E6EC5_FILL0_wght400_GRAD0_opsz24.svg" alt="">
                        </button>
                        <button class="save"><img src="src/galeria/save_24dp_3CC3BE_FILL0_wght400_GRAD0_opsz24.svg"
                                alt=""></button>
                    </div>

                </div>

                <div class="card-trabajadores">
               
                    <div class="n-nombre-trabajador">
                        <p><strong>2</strong></p>
                        <h3>Jonathan Mina Ortiz</h3>
                    </div>

                    <p class="codigo-trabajador"> <strong>Código:</strong><strong>4032</strong> </p>
                    <div class="precentismo-contenedor">
                        <p><strong>Precentismo</strong></p>
                        <div>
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
                                <div>

                                    <input class="checkbox verde" type="checkbox">
                                    <input class="checkbox rojo " type="checkbox">
                                </div>
                                <div>
                                    <input class="checkbox verde" type="checkbox">
                                    <input class="checkbox rojo" type="checkbox">
                                </div>

                                <div>
                                    <input class="checkbox verde" type="checkbox">
                                    <input class="checkbox rojo " type="checkbox">
                                </div>
                                <div>
                                    <input class="checkbox verde" type="checkbox">
                                    <input class="checkbox rojo" type="checkbox">
                                </div>
                                <div>
                                    <input class="checkbox verde" type="checkbox">
                                    <input class="checkbox rojo" type="checkbox">
                                </div>
                            </div>

                        </div>




                    </div>


                    <div class="btn-card">
                        <button class="btn-borrar-card bin">
                            <img src="src/galeria/delete_24dp_F56E6EC5_FILL0_wght400_GRAD0_opsz24.svg" alt="">
                        </button>
                        <button class="save"><img src="src/galeria/save_24dp_3CC3BE_FILL0_wght400_GRAD0_opsz24.svg"
                                alt=""></button>
                    </div>

                </div>

              


            
                

            </div> <!---->
          
            


        </div>
       
       
        <script src="panelSupervisores.js"></script>
</body>

</html>