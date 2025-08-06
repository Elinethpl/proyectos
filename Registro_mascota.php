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

    $query = "SELECT * FROM mascotas INNER JOIN cliente ON cliente.id_cliente = mascotas.id_cliente;";

    $result = mysqli_query($conexion,$query);

    $sql_clientes ="SELECT id_cliente, nombre_cliente, Apellido FROM cliente";
    $result_clientes = mysqli_query($conexion, $sql_clientes);

    if($_SERVER["REQUEST_METHOD"]=="POST"){
        $codigo = $_POST['cod_mascota'];
        $nombre = $_POST['nombre'];
        $raza = $_POST['raza'];
        $tipo = $_POST['tipo'];
        $genero = $_POST['radio1'];
        $id_cliente = $_POST['id_cliente'];

        $stmt= $conexion->prepare("INSERT INTO mascotas (Cod_mascotas, Nombre, Raza, Tipo, Genero, id_cliente) VALUES (?,?,?,?,?,?)");

        $stmt->bind_param("issssi", $codigo,$nombre,$raza, $tipo, $genero, $id_cliente);

        if($stmt->execute()){
            echo '<script>
                    alert("Mascota registrada con éxito");
                    window.location="Registro_mascota.php";
                </script>';
        }else{
            echo "Mascota NO registrada";
        }

        $stmt->close();
    }

    if(isset($_GET['delete'])){
        $id_mascota =$_GET['delete'];

        $delete_query ="DELETE FROM mascotas where Cod_mascotas = $id_mascota";

        if(mysqli_query($conexion,$delete_query)){
            echo 
                '<script>
                    alert("Mascota Eliminada");
                    window.location="Registro_mascota.php";
                </script>';
        }else{
            echo "Mascota No pudo ser eliminados";
        }
    }

    
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin-Registro Mascotas</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="shortcut icon" href="assets/Imagenes/huella.png" type="image/x-icon">
</head>
<body>
    <header class="header_mascota">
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
            <img src="assets/Imagenes/Logo.png" alt="Logo">
            <figcaption class="usuario"><b>Usuario:</b> <br><?php echo ($_SESSION['usuario']); ?></figcaption>
        </figure>
        <h2 class="title">REGISTRO DE MASCOTAS</h2>
    </header>
    <main>
        <section class="section_cliente">
            <article class="buscar">
                <input type="text" placeholder="Buscar por ID">
                <input type="submit" value="Buscar"> <br><br>
            </article>
            <article class="formulario">
                <form action="Registro_mascota.php" method="POST" class="form">
                    <label for="">Codigo Mascota</label>
                    <input type="number" placeholder="Digite el codigo" required name="cod_mascota">
                    <label for="">Nombre Mascota</label>
                    <input type="text" placeholder="Digite Nombre" required name="nombre">
                    <label for="">Raza Mascota</label>
                    <input type="text" placeholder="Digite la raza" required name="raza">
                    <label for="">Tipo de Mascota</label>
                    <input type="text" placeholder="Digite el tipo de mascota" required name="tipo">
                    <label for="">Genero</label>
                    <label for="">
                        <input type="radio" name="radio1" value="Hembra"> Hembra
                    </label>
                    <label for="">
                        <input type="radio" name="radio1" value="Macho"> Macho
                    </label>
                    <label for="">ID cliente</label>
                    <select name="id_cliente" id="">
                        <option value="">Seleccionar</option>
                        <?php
                            while($row_cliente= mysqli_fetch_assoc($result_clientes)){
                                echo "<option value='".$row_cliente['id_cliente']."'>" .$row_cliente['nombre_cliente']." ".$row_cliente['Apellido']."</option>";
                            }
                        ?>
                    </select>
                    <input type="submit" value="Guardar" class="button">
                </form>
            </article>
    </section> 
    </main>

    <section>
        <article class="formulario">
            <table>
                <tr>
                    <th>Código</th>
                    <th>Nombre</th>
                    <th>Raza</th>
                    <th>Tipo</th>
                    <th>Genero</th>
                    <th>Dueño</th>
                    <th>Acciones</th>
                </tr>  
                    
                <?php
                    if(mysqli_num_rows($result)>0){

                        while($row = mysqli_fetch_assoc($result)){
                            echo <<<EOT
                                <tr>
                                    <td>{$row['Cod_mascotas']}</td>
                                    <td>{$row['Nombre']}</td>
                                    <td>{$row['Raza']}</td>
                                    <td>{$row['Tipo']}</td>
                                    <td>{$row['Genero']}</td>
                                    <td>{$row['nombre_cliente']}</td>
                                    <td>
                                        <a href="php/edi_mascota.php?Cod_mascotas={$row['Cod_mascotas']}" class="a edit"> . </a> | 
                                        <a href="?delete={$row['Cod_mascotas']}" onclick="return confirm('¿Estas seguro de ELIMINAR?')" class="a delete"> . </a>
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
            <img src="assets/Imagenes/Logo.png" alt="">
        </figure>
    </footer>
</body>
</html>