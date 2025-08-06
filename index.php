<?php
    session_start();
    if(isset($_SESSION['usuario'])){
        header("location: admin.php");
    }
?> 

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Caninos&Felinos-Inicio</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="shortcut icon" href="assets/Imagenes/huella.png" type="image/x-icon">
</head>
<body>
    <header class="headerInicio">
        <nav>
            <ul>
                <li><a href="#">Inicio</a></li>
                <li><a href="servicios.html">Servicios</a></li>
                <li><a href="productos.html">Productos</a></li>
                <li><a href="guarderia.html">Guardería</a></li>
                <li><a href="promociones.html">Promociones</a></li>
            </ul>
        </nav>
        <form action="php/login.php" method="POST">
            <label for="">Usuario</label>
            <input type="text" placeholder="Ingrese su usuario" name="usuario">
            <label for="">Contraseña</label> 
            <input type="password" placeholder="Ingrese su contraseña" name="password">
            <button type="submit">Iniciar sesión</button>
        </form>
        <figure>
            <img src="assets/Imagenes/Logo.png" alt="logo">
        </figure>
    </header>
    <section>
        <article>
            <figure class="huellita">
                <img src="assets/Imagenes/huella.png" alt="item">
            </figure>
            <h3>Ventajas de cuidar a tu mascota</h3>
                <figure class="imagen">
                    <img src="assets/Imagenes/cuidadoMascotas.jpg" alt="">
                </figure>
                <p>Al cuidar de tu mascota puedes mejorar tu salud física y mental.</p>
            <p>¿Sabías que la hormona Oxitocina, que se secreta cuando el cuerpo experimenta placer, también se secreta cuando una mascota y su dueño experimentan interacciones positivas entre si?</p>
            <a href="#">Ver más...</a>
        </article>
        <article>
            <figure class="huellita">
                <img src="assets/Imagenes/huella.png" alt="item">
            </figure>
            <h3>La importancia de una buena alimentación</h3>
                <figure class="imagen">
                    <img src="assets/Imagenes/gatoPerroComiendo.jpg" alt="">
                </figure>
                <p>La alimentación de un perro es la base para poder vivir y dependiendo de ella, la salud del animal variará para bien o para mal.</p>
   
            <p>Los perros en un principio eran carnívoros. Pertenecen a la especie canis familiaris y están incluidos en en el grupo de los carnívoros, dónde también se encuentran los lobos, los osos, los gatos, y otros muchos animales.</p>
            <a href="#">Ver más...</a>
        </article>
        <article>
            <figure class="huellita">
                <img src="assets/Imagenes/huella.png" alt="item">
            </figure>
            <h3>Peluqueria Canina</h3>
                <figure class="imagen">
                    <img src="assets/Imagenes/peluqueriaCanina.jpg" alt="">
                </figure>
                <p>La salud del animal también debe pasar por un control de la salud verificando ausencia capilar, la de dematopatías como seborreas, prurito o piodermas.</p>
            <p>Somos fanáticos de la salud integral de las mascotas y disponemos de peluquería canina con el champú adecuado para cada tipo de piel, tratando con champús medicamentosos en los casos que lo requieran como parte de un plan integral de salud animal.</p>
            <a href="servicios.html">Ver más...</a>
        </article>
        <article class="formulario">
            <form action="">
                <h3>Solicitar Cita Médica</h3>
                <ul>
                    <li><label for="">Mascota: </label>
                    <input type="text" placeholder="Ingrese el Nombre"></li>
                    <li><label for="">Edad: </label>
                    <input type="number" placeholder="Ingrese su edad"></li>
                    <li><label for="">Raza:</label>
                    <input type="text" placeholder="Ingrese la Raza"></li>
                    <li><label for="">Fecha:</label>
                    <input type="date"></li>
                    <li><label for="">Hora:</label>
                    <input type="time"></li>
                    <li><label for="">Amo:</label>
                    <input type="text" placeholder="Nombre de su amo"></li>
                    <li>
                </ul>
                    <button>Enviar</button></li>
            </form>
        </article>
    </section>
    <footer>
        <p>Contactenos <br>Linea Gratuita 018000-00001 <br>Correo: preguntas@Caninosyfelinos.com <br>Todos los Derechos Reservados 2024 &copy;Eypl</p>
        <figure>
            <img src="assets/Imagenes/Logo.png" alt="logo">
        </figure>
    </footer>
</body>
</html>