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
    include 'php/conexion.php';

    $query= mysqli_query($conexion, query: "SELECT * FROM vacunas");

    if($_SERVER["REQUEST_METHOD"]=="POST"){
        $codigo= $_POST['codigo'];
        $nombre= $_POST['nombre_vacuna'];
        $vacuna= $_POST['enfermedad'];

        $pst=$conexion->prepare("INSERT INTO vacunas (Cod_vacuna, nombre_vac, nombre_enfermedad) VALUES (?,?,?)");
        $pst->bind_param("iss", $codigo,$nombre,$vacuna);

        if($pst->execute()){
            echo '
            <script>
                alert("La vacuna ha sido REGISTRADA");
                window.location="vacunas.php";
            </script>';
        }else{
            echo '
            <script>
                alert("La vacuna NO pudo ser registrada");
            </script>';
        }

        $pst->close();
    }

    
    if(isset($_GET['delete'])){
        $cod_vac =$_GET['delete'];

        $borrar ="DELETE FROM vacunas where Cod_vacuna = $cod_vac";

        if(mysqli_query($conexion,$borrar)){
            echo 
                '<script>
                    alert("Vacuna ELIMINADO");
                    window.location="vacunas.php";
                </script>';
        }else{
            echo 
            '<script>
                alert("Vacuna NO ELIMINADA");
                window.location="vacunas.php";
            </script>';
        }
    }
    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin-Vacunas</title>
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
    <header class="header_vacuna">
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
            <img src="assets/Imagenes/Logo.png" alt="logo" class="logos">
            <figcaption class="usuario"><b>Usuario:</b> <br><?php echo ($_SESSION['usuario']); ?></figcaption>
        </figure>
        <h2 style="text-align: center; font-size: xx-large;">REGISTRO DE VACUNAS</h2>
    </header>
    <main>
        <section class="section_cliente">
            <article class="formulario">
                <form action="vacunas.php" method="POST" class="form">
                    <label for="">ID Vacuna</label>
                    <input type="number" placeholder="Codigo de Vacuna" required name="codigo">
                    <label for="">Nombre de Vacuna</label>
                    <input type="text" placeholder="Nombre de Vacuna" required name="nombre_vacuna">
                    <label for="">Enfermadad que combate</label>
                    <input type="text" placeholder="Nombre de la enfermedad" required name="enfermedad">
                    <input type="submit" value="Guardar" class="button">
                </form>
            </article>
            <article class="formulario">
                <table>
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Nombre</th>
                            <th>Enfermedad</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                             if(mysqli_num_rows($query)>0){

                                 while($recorrido = mysqli_fetch_assoc($query)){
                                     echo <<<EOT
                                        <tr>
                                        <td>{$recorrido['Cod_vacuna']}</td>
                                        <td>{$recorrido['nombre_vac']}</td>
                                        <td>{$recorrido['nombre_enfermedad']}</td>
                                        <td>
                                            <a href="php/edit_vacuna.php?Cod_vacuna={$recorrido['Cod_vacuna']}" class="a edit"> . </a>|
                                            <a href="?delete={$recorrido['Cod_vacuna']}" onclick="return confirm('¿Estas seguro de ELIMINAR?')" class="a delete"> . </a>
                                        </td>
                                        </tr>
                                        EOT;
                                 }
                                
                             }
                        ?>
                    </tbody>
                </table>
            </article>
        </section>
    </main>

    <footer>
        <p>Contactenos <br>Linea Gratuita 018000-00001 <br>Correo: preguntas@Caninosyfelinos.com <br>Todos los Derechos Reservados 2024 &copy;Eypl</p>
        <figure>
            <img src="assets/Imagenes/Logo.png" alt="Logo">
        </figure>
    </footer>

</body>
</html>