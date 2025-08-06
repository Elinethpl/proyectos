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

    $mostrar = mysqli_query($conexion, query: "SELECT * FROM cliente");

    if(isset($_GET['delete'])){
        $id_cliente =$_GET['delete'];

        $delete_query ="DELETE FROM cliente where id_cliente = $id_cliente";

        if(mysqli_query($conexion,$delete_query)){
            echo 
                '<script>
                    alert("Cliente Eliminada");
                    window.location="Registrar_cliente.php";
                </script>';
        }else{
            echo "Cliente No pudo ser eliminados";
        }
    }

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin-Registrar Cliente</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="shortcut icon" href="assets/Imagenes/huella.png" type="image/x-icon">
</head>
<body>
    <header class="header_cliente">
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
        <h2 class="h2">REGISTRO DE CLIENTES</h2>
    </header>
    
    <section class="section_cliente">
        <article class="buscar">
            <input type="text" placeholder="Buscar por ID">
            <input type="submit" value="Buscar">
        </article>
        <article class="formulario">
            <form id="guardar" action="php/registroCliente.php" method="post" class="form">
                    <label for="">Cedula</label>
                    <input type="number" placeholder="Digite su N° de documento" name="id">
                    <label>Nombre</label>
                    <input type="text" placeholder="Ingresar su nombre" required name="nombre">
                    <label>Apellido</label>
                    <input type="text" placeholder="Digite su apellido" required name="apellido">
                    <label for="">Telefono celular</label>
                    <input type="tel" placeholder="Digite su numero de telefono" required name="cel">
                    <label>Correo electronico</label>
                    <input type="email" placeholder="digite su correo elctronico" maxlength="70" required name="correo">
                    <input type="submit" value="Guardar" class="button">
                    
            </form> 
            
        </article>
    </section>
    <section class="formulario">
        <table>
            <thead>
                <tr>
                    <th>Cédula</th>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Télefono</th>
                    <th>Correo</th>
                    <th>Acciones</th> 
                </tr>
            </thead>
            <tbody>
                <?php
                    if(mysqli_num_rows($mostrar)>0){

                        while($row = mysqli_fetch_assoc($mostrar)){
                            echo <<<EOT
                                <tr>
                                    <td>{$row['id_cliente']}</td>
                                    <td>{$row['nombre_cliente']}</td>
                                    <td>{$row['Apellido']}</td>
                                    <td>{$row['telefono']}</td>
                                    <td>{$row['correo']}</td>
                                    <td>
                                        <a href="php/editarcliente.php?id_cliente={$row['id_cliente']}" class="a edit"> . </a> |
                                        <a href="?delete={$row['id_cliente']}" onclick="return confirm('¿Estas seguro de ELIMINAR?')" class="a delete"> . </a>
                                    </td>
                                </tr>
                            EOT;
                        }
                        
                    }
                    
                ?>
            </tbody>
        </table>
    </section>
    <div class="pagination"></div>
    <footer>
        <p>Contactenos <br>Linea Gratuita 018000-00001 <br>Correo: preguntas@Caninosyfelinos.com <br>Todos los Derechos Reservados 2024 &copy;Eypl</p>
        <figure>
            <img src="assets/Imagenes/Logo.png" alt="logo">
        </figure>
    </footer>

    <script src="assets/js/script.js"></script>
</body>
</html>