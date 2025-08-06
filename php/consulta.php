<?php 
    include 'conexion.php';
    session_start();
        if(!isset($_SESSION['usuario'])){
            echo '
            <script>
                alert("Por favor iniciar sesión");
                window.location="../index.php";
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
    <title>Consultas</title>
    <link rel="stylesheet" href="../assets/css/servicio.css">
</head>
<body class="consulta">
    <header>
        <nav>
            <ul>
                <li> <a href="../admin.php">Inicio</a></li>
                <li> <a href="../Registrar_cliente.php">Clientes</a></li>
                <li> <a href="../Registro_mascota.php">Mascotas</a></li>
                <li> <a href="../Registro_produ.php">Productos</a></li>
                <li> <a href="../vacunas.php">Vacunas</a></li>
                <li> <a href="../atencion.php">Atención</a></li>
                <li> <a href="consulta.php">Consultas</a></li>
                <li> <a href="cerrarsesion.php">Cerrar sesion</a></li>
            </ul>
        </nav>
        <figure>
            <img src="../assets/Imagenes/Logo.png" alt="logo" class="a con">
            <figcaption class="usuario"><b>Usuario:</b> <br><?php echo ($_SESSION['usuario']); ?></figcaption>
        </figure>
        <h1>Consulta de datos</h1>
    </header>
    <section>
        
        <article>
            
            <form action="consulta.php" method="GET">
                <label for="tipo_consulta">Seleccionar tipo de consulta</label>
                <select name="tipo_consulta" id="tipo_consulta" required>
                    <option value="">Seleccionar</option>
                    <option value="mascotas">Mascotas</option>
                    <option value="cliente">Clientes</option>
                    <option value="vacunas">Vacuna</option>
                    <option value="productos">Productos</option>
                    <option value="tipo_mascota">Tipo de Mascota</option>
                    <option value="cant_mascota">Cantidad de mascotas</option>
                </select> <br>
                <label for="busqueda">Buscar por: </label>
                <input type="text" name="busqueda" id="busqueda" placeholder="Codigo o nombre">
                <button type="submit">Consultar</button>
            </form>
        </article>

        <?php

            if($_SERVER['REQUEST_METHOD'] == "GET" && isset($_GET['tipo_consulta']) && isset($_GET['busqueda'])){
                $tipo_consulta=$_GET['tipo_consulta'];
                $busqueda= mysqli_real_escape_string($conexion, $_GET['busqueda']);

                //$query_mascota = mysqli_query($conexion, query:"SELECT DISTINCT Tipo, Cod_mascotas FROM mascotas");

                switch($tipo_consulta){
                    case "mascotas":
                        //  echo '<label for="consulta">Por tipo de mascota</label>
                        //  <select name="" id="">
                        //      <option value="">Seleccionar</option>';
                        //      while($row_mas= mysqli_fetch_assoc($query_mascota)){
                        //         echo "<option value='".$row_mas['Cod_mascotas']."'>" .$row_mas['Tipo']."</option>";
                        //     }
                        //      echo '</select>';
                        $sql = "SELECT m.Cod_mascotas, m.Nombre, m.Tipo, m.Genero, m.Raza, c.nombre_cliente, c.Apellido, GROUP_CONCAT(v.nombre_vac SEPARATOR ', ') AS Vacunas FROM mascotas m LEFT JOIN aplicacion_vacuna mv ON m.Cod_mascotas = mv.Cod_mascotas LEFT JOIN vacunas v ON mv.Cod_vacuna = v.Cod_vacuna LEFT JOIN cliente c ON m.id_cliente = c.id_cliente WHERE m.Nombre LIKE '%$busqueda' OR m.Cod_mascotas LIKE '%$busqueda' GROUP BY m.Cod_mascotas";
                        
                        break;
                        
                    case "cliente":
                        $sql = "SELECT c.id_cliente, c.nombre_cliente, c.Apellido, c.telefono, GROUP_CONCAT(p.Nombre_producto SEPARATOR ', ') AS productos FROM cliente c LEFT JOIN ventas v ON c.id_cliente = v.id_cliente LEFT JOIN productos p ON v.id_producto = p.Codigo_pro WHERE c.nombre_cliente LIKE '%$busqueda%' OR c.id_cliente LIKE '%$busqueda%' GROUP BY c.id_cliente"; 
                        break;
                    case "vacunas":
                        $sql = "SELECT * FROM vacunas WHERE nombre_vac LIKE '%$busqueda%' OR Cod_vacuna LIKE '%$busqueda%'";
                        break;
                    case "productos":
                        $sql = "SELECT * FROM productos WHERE Nombre_producto LIKE '%$busqueda%' OR Codigo_pro LIKE '%$busqueda%'";
                        break;

                    case "tipo_mascota":
                        $sql = "SELECT m.Cod_mascotas, m.Nombre, m.Tipo, m.Genero, m.Raza, c.nombre_cliente, GROUP_CONCAT(v.nombre_vac SEPARATOR ', ') AS Vacunas FROM mascotas m LEFT JOIN aplicacion_vacuna mv ON m.Cod_mascotas = mv.Cod_mascotas LEFT JOIN vacunas v ON mv.Cod_vacuna = v.Cod_vacuna LEFT JOIN cliente c ON m.id_cliente = c.id_cliente WHERE m.Tipo LIKE '%$busqueda%' GROUP BY m.Cod_mascotas";
                        break;
                    case "cant_mascota":
                        $sql = "SELECT c.id_cliente, c.nombre_cliente, COUNT(m.Cod_mascotas) AS Cantidad, GROUP_CONCAT(m.Nombre SEPARATOR ', ') AS nom_mascotas FROM mascotas m LEFT JOIN cliente c ON m.id_cliente = c.id_cliente WHERE c.id_cliente LIKE '%$busqueda%' OR c.nombre_cliente LIKE '%$busqueda%' GROUP BY c.id_cliente";
                        break;

                    default:
                    echo "Por favor, selecciona un tipo de consulta.";
                    exit;
                }

                $result= mysqli_query($conexion, $sql);
                if($result){
                    if(mysqli_num_rows($result)>0){
                        echo "<h2>Resultados de la búsqueda:</h2>";
                        echo "<table border='1'>";
                        
                        echo "<tr>";
                        
                        if ($tipo_consulta == "mascotas"){
                            echo "<th>ID Mascota</th>
                                <th>Nombre de Mascota</th>
                                <th>Tipo</th>
                                <th>Género</th>
                                <th>Raza</th>
                                <th>Dueño (Nombre)</th>
                                <th>Apellidos del Dueño</th>
                                <th>Vacunas Aplicadas</th>";
                        } elseif ($tipo_consulta == "cliente"){
                            echo "<th>ID Cliente</th>
                                <th>Nombres</th>
                                <th>Apellidos</th>
                                <th>Teléfono</th>
                                <th>Productos Comprados</th>";
                        } elseif ($tipo_consulta == "vacunas"){
                            echo "<th>ID Vacuna</th>
                                <th>Nombre</th>
                                <th>Enfermedad</th>";
                        } elseif ($tipo_consulta == "productos"){
                            echo "<th>ID Producto</th>
                                <th>Nombre</th>
                                <th>Precio</th>
                                <th>Marca</th>";
                        }elseif ($tipo_consulta == "tipo_mascota"){
                            echo "<th>ID Mascota</th>
                                <th>Nombre de Mascota</th>
                                <th>Tipo</th>
                                <th>Género</th>
                                <th>Raza</th>
                                <th>Dueño (Nombre)</th>
                                <th>Vacunas Aplicadas</th>";
                        }elseif ($tipo_consulta == "cant_mascota"){
                            echo "<th>ID Cliente</th>
                                <th>Nombre Cliente</th>
                                <th>Cantidad de mascotas</th>
                                <th>Nombre de mascotas</th>";
                        }
                        echo "</tr>";
                            while ($row = mysqli_fetch_assoc($result)){
                                echo "<tr>";
                                if ($tipo_consulta == "mascotas") {
                                echo "<td>".$row['Cod_mascotas']."</td><td>".$row ['Nombre']."</td><td>".$row['Tipo']."</td><td>".$row['Genero']."</td><td>".$row['Raza']."</td><td>".$row['nombre_cliente'] ."</td><td>".$row['Apellido']."</td><td>".$row['Vacunas']."</td>";
                                } elseif ($tipo_consulta == "cliente") {
                                echo "<td>".$row['id_cliente']."</td><td>".$row['nombre_cliente']."</td><td>".$row['Apellido']."</td><td>".$row['telefono']."</td><td>".$row['productos']."</td>";
                                } elseif ($tipo_consulta == "vacunas") {
                                echo "<td>".$row['Cod_vacuna']."</td><td>".$row ['nombre_vac']."</td><td>".$row['nombre_enfermedad']."</td>";
                                } elseif ($tipo_consulta =="productos") {
                                echo "<td>".$row['Codigo_pro']."</td><td>".$row['Nombre_producto']."</td><td>".$row['Precio']."</td><td>".$row['Marca']."</td>";
                                } elseif ($tipo_consulta == "tipo_mascota") {
                                echo "<td>".$row['Cod_mascotas']."</td><td>".$row ['Nombre']."</td><td>".$row['Tipo']."</td><td>".$row['Genero']."</td><td>".$row['Raza']."</td><td>".$row['nombre_cliente'] ."</td><td>".$row['Vacunas']."</td>";
                                } elseif ($tipo_consulta == "cant_mascota") {
                                echo "<td>".$row['id_cliente']."</td><td>".$row ['nombre_cliente']."</td><td>".$row['Cantidad']."</td><td>".$row['nom_mascotas']."</td>";
                                }
                                echo "</tr>";
                            }
                        echo "</table>";
                    }else{
                        echo "No se encontraron resultados";
                    }
                    }else{
                        echo "Error en la consulta: " . mysqli_error($conexion);
                    }
                    mysqli_close($conexion);
            }
                        
                        
        ?>
    </section>

    <footer>
        <p>Contactenos <br>Linea Gratuita 018000-00001 <br>Correo: preguntas@Caninosyfelinos.com <br>Todos los Derechos Reservados 2024 &copy;Eypl</p>
        <figure>
            <img src="../assets/Imagenes/Logo.png" alt="Logo">
        </figure>
    </footer>
</body>
</html>