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

    $query = mysqli_query($conexion, query: "SELECT * FROM productos");

    if($_SERVER["REQUEST_METHOD"]=="POST"){
        $codigo = $_POST['cod_pro'];
        $nombre = $_POST['nombre'];
        $precio = $_POST['precio'];
        $marca = $_POST['marca'];

        $stmt= $conexion->prepare("INSERT INTO productos (Codigo_pro, Nombre_producto, Precio, Marca) VALUES (?,?,?,?)");

        $stmt->bind_param("isds", $codigo,$nombre,$precio, $marca);

        if($stmt->execute()){
            echo '<script>
                    alert("Producto registrado");
                    window.location="Registro_produ.php";
                </script>';
        }else{
            echo "Su producto no pudo ser registrado";
        }

        $stmt->close();
    }

    if(isset($_GET['delete'])){
        $cod_pro =$_GET['delete'];

        $borrar_query ="DELETE FROM productos where Codigo_pro = $cod_pro";

        if(mysqli_query($conexion,$borrar_query)){
            echo 
                '<script>
                    alert("Su producto acaba de ser ELIMINADO");
                    window.location="Registro_produ.php";
                </script>';
        }else{
            echo "Su producto NO fue ELIMINADO";
        }
    }
    
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro Producto</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="shortcut icon" href="assets/Imagenes/huella.png" type="image/x-icon">
</head>
<body>
    <header class="header_prod">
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
        </figure>
        <h2 style="text-align: center; font-size: xx-large;">REGISTRO DE PRODUCTOS</h2>
    </header>
    <main>
        <section class="section_cliente">
            <article class="buscar">
                <button class="vender"><a href="venta_producto.php">Vender producto</a></button>
            </article>
            <article class="formulario">
                <form action="Registro_produ.php"  method="POST" class="form">
                    <label for="">Codigo Producto</label>
                    <input type="text" placeholder="Digita el codigo de producto" name="cod_pro" required >
                    <label for="">Nombre del Producto </label>
                    <input type="text" placeholder="Nombre del producto" name="nombre" required>
                    <label for="">Precio</label>
                    <input type="number" placeholder="100.000" name="precio" required>
                    <label for="">Marca</label>
                    <input type="text" placeholder="Marca del producto" name="marca" required>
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
                    <th>Precio</th>
                    <th>Marca</th>
                    <th>Acciones</th>
                </tr>  
                    
                <?php
                    if(mysqli_num_rows($query)>0){

                        while($row = mysqli_fetch_assoc($query)){
                            echo <<<EOT
                                <tr>
                                    <td>{$row['Codigo_pro']}</td>
                                    <td>{$row['Nombre_producto']}</td>
                                    <td>{$row['Precio']}</td>
                                    <td>{$row['Marca']}</td>
                                    <td>
                                        <a href="php/edit_pro.php?Codigo_pro={$row['Codigo_pro']}" class="a edit"> . </a> | 
                                        <a href="?delete={$row['Codigo_pro']}" onclick="return confirm('¿Estas seguro de ELIMINAR?')" class="a delete"> . </a>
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