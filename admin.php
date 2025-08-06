<?php
    session_start();
    if(!isset($_SESSION['usuario'])){
        echo '
        <script>
            alert("Por favor iniciar sesión");
            window.location="index.php";
        </script>';
        session_destroy();
        die();
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Caninos&felinos-Admin</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="shortcut icon" href="assets/Imagenes/huella.png" type="image/x-icon">
</head>
<body>
    <header class="header_admin">
        <nav>
            <ul>
                <li> <a href="admin.php">Inicio</a></li>
                <li> <a href="Registrar_cliente.php">Clientes</a></li>
                <li> <a href="Registro_mascota.php">Mascotas</a></li>
                <li> <a href="Registro_produ.php">Productos</a></li>
                <li> <a href="vacunas.php">Vacunas</a></li>
                <li> <a href="atencion.php">Atención</a></li>
                <li> <a href="php/consulta.php">Consultas</a></li>
                <li> <a href="php/cerrarsesion.php">Cerrar sesion</a></li>
            </ul>
        </nav>
        <figure>
            <img src="assets/Imagenes/Logo.png" alt="logo">
            <figcaption class="usuario"><b>Usuario:</b> <br><?php echo ($_SESSION['usuario']); ?></figcaption>
        </figure>
    </header>
    
    <main>
        <section class="section_admin">
            <article>
                <figure>
                    <img src="assets/Imagenes/Regitrar cliente.png" alt="icono">
                    <figcaption>Fuente: Icon icons</figcaption>
                </figure>
                <button><a href="Registrar_cliente.php">REGISTRAR CLIENTES</a></button>
            </article>
            <article>
                <figure>
                    <img src="assets/Imagenes/regidtro_mascota.png" alt="icono">
                    <figcaption>Fuente: Icon icons</figcaption>
                </figure>
                <button><a href="Registro_mascota.php">REGISTRAR MASCOTA</a></button>
            </article>
            <article>
                <figure>
                    <img src="assets/Imagenes/Registro_ producto.png" alt="icono">
                    <figcaption>Fuente: Icon icons</figcaption>
                </figure>
                <button><a href="Registro_produ.php">REGISTRAR PRODUCTOS</a></button>
            </article>
            <article>
                <figure>
                    <img src="assets/Imagenes/virus_antivirus_injection_syringe_vaccine_medicine_icon_142210.png" alt="icono">
                    <figcaption>Fuente: Icon icons</figcaption>
                </figure>
                <button><a href="vacunas.php">REGISTRAR VACUNAS</a></button>
            </article>
            <article>
                <figure>
                    <img src="assets/Imagenes/pngtree-happy-cartoon.png" alt="icono">
                    <figcaption>Fuente: Icon icons</figcaption>
                </figure>
                <button><a href="#">ATENDER MASCOTA</a></button>
            </article>
        </section>
        <section class="imagen">
            <p>"Cada vida animal que salvamos es un logro que vale la pena celebrar"</p>
        </section>
    </main>
    
    <footer>
        <p>Contactenos <br>Linea Gratuita 018000-00001 <br>Correo: preguntas@Caninosyfelinos.com <br>Todos los Derechos Reservados 2024 &copy;Eypl</p>
        <figure>
            <img src="assets/Imagenes/Logo.png" alt="logo">
        </figure>
    </footer>

</body>
</html>