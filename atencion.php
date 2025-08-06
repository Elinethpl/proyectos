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

    $query = mysqli_query($conexion, query: "SELECT * FROM aplicacion_vacuna INNER JOIN mascotas ON mascotas.Cod_mascotas = aplicacion_vacuna.Cod_mascotas INNER JOIN vacunas ON vacunas.Cod_vacuna = aplicacion_vacuna.Cod_vacuna;");
    $sql_vacuna = mysqli_query($conexion, query: "SELECT Cod_vacuna, nombre_vac FROM vacunas");
    $sql_mascotas = mysqli_query($conexion, query: "SELECT Cod_mascotas, Nombre FROM mascotas");

    if($_SERVER["REQUEST_METHOD"]=="POST"){
        $id = $_POST['id_aplicacion'];
        $mascota = $_POST['Cod_mascotas'];
        $vacuna = $_POST['Cod_vacuna'];
        $dosis = $_POST['dosis'];
        $fecha = $_POST['fecha'];

        $stmt= $conexion->prepare("INSERT INTO aplicacion_vacuna (id_aplicacion, Cod_mascotas, Cod_vacuna, dosis, fecha) VALUES (?,?,?,?,?)");

        $stmt->bind_param("iiiss", $id,$mascota,$vacuna, $dosis, $fecha);

        if($stmt->execute()){
            echo '<script>
                    alert("Ateción registrada");
                    window.location="atencion.php";
                </script>';
        }else{
            echo "Atención NO registrada";
        }

        $stmt->close();
    }

    if(isset($_GET['delete'])){
        $id_atencion =$_GET['delete'];

        $delete_query ="DELETE FROM aplicacion_vacuna where id_aplicacion = $id_atencion";

        if(mysqli_query($conexion,$delete_query)){
            echo 
                '<script>
                    alert("Atención Eliminada");
                    window.location="atencion.php";
                </script>';
        }else{
            echo "Atención No pudo ser eliminada";
        }
    }

    
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atención Mascotas</title>
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
    <header class="header_atencion">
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
        <h2 style="text-align: center; font-size: xx-large;">Atención de Mascotas</h2>
    </header>
    <section class="section_cliente">
        <article class="formulario">
            <form action="atencion.php" method="POST" class="form">
                <label for="">ID Atención</label>
                <input type="number" placeholder="Id Atención" name="id_aplicacion" disabled>
                <label for="">Mascota Atendida</label>
                <select name="Cod_mascotas" id="Cod_mascotas">
                    <option value="">Seleccionar</option>
                    <?php
                        while($row_mas= mysqli_fetch_assoc($sql_mascotas)){
                            echo "<option value='".$row_mas['Cod_mascotas']."'>".$row_mas['Nombre']."</option>";
                        }
                    ?>
                </select>
                <label for="">Vacuna Aplicada</label>
                <select name="Cod_vacuna" id="Cod_vacuna">
                    <option value="">Seleccionar</option>
                    <?php
                        while($row_vac= mysqli_fetch_assoc($sql_vacuna)){
                            echo "<option value='".$row_vac['Cod_vacuna']."'>" .$row_vac['nombre_vac']."</option>";
                        }
                    ?>
                </select>
                <label for="">Dosis de vacuna</label>
                <input type="text" placeholder="Dosis" name="dosis" required>
                <label for="">Fecha de Atención</label>
                <input type="date" name="fecha" required id="fecha">
                <input type="submit" value="Guardar" class="button">
            </form>
        </article>
        <article class="formulario">
            <table>
                <tr>
                    <th>Código</th>
                    <th>Mascota Vacunada</th>
                    <th>Vacuna Aplicada</th>
                    <th>Dosis</th>
                    <th>Fecha</th>
                    <th>Acciones</th>
                </tr>  
                    
                <?php
                    if(mysqli_num_rows($query)>0){
                        while($row = mysqli_fetch_assoc($query)){
                            echo <<<EOT
                                <tr>
                                    <td>{$row['id_aplicacion']}</td>
                                    <td>{$row['Nombre']}</td>
                                    <td>{$row['nombre_vac']}</td>
                                    <td>{$row['dosis']}</td>
                                    <td>{$row['fecha']}</td>
                                    <td>
                                        <a href="php/edi_atencion.php?id_aplicacion={$row['id_aplicacion']}" class="a edit"> . </a> | 
                                        <a href="?delete={$row['id_aplicacion']}" onclick="return confirm('¿Estas seguro de ELIMINAR?')" class="a delete"> . </a>
                                    </td>
                                </tr>
                                EOT;
                            }
                        }
                ?>
            </table>
        </article>
    </section>

    <footer>
        <p>Contactenos <br>Linea Gratuita 018000-00001 <br>Correo: preguntas@Caninosyfelinos.com <br>Todos los Derechos Reservados 2024 &copy;Eypl</p>
        <figure>
            <img src="assets/Imagenes/Logo.png" alt="Logo">
        </figure>
    </footer>
</body>
</html>