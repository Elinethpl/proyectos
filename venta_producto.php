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

    $query = mysqli_query($conexion,"SELECT * FROM ventas INNER JOIN productos ON productos.codigo_pro = ventas.id_producto INNER JOIN cliente ON cliente.id_cliente = ventas.id_cliente;");

    if($_SERVER["REQUEST_METHOD"]=="POST"){
        $codigo = $_POST['cod_venta'];
        $nombre = $_POST['id_producto'];
        $precio = $_POST['precio'];
        $marca = $_POST['marca'];
        $id_cliente = $_POST['id_cliente'];
        $fecha = $_POST['fecha'];

        $stmt= $conexion->prepare("INSERT INTO ventas (id_venta, id_producto, Precio, Marca, id_cliente, fecha) VALUES (?,?,?,?,?,?)");
        // $stmt = $conexion->prepare("INSERT INTO ventas (id_venta, id_producto, Precio, Marca, id_cliente, fecha) VALUES (?, ?, ?, ?, ?, ?)");
        // if ($stmt === false) {
        //     echo "Error en la preparación: ".$conexion->error;
        //     exit;
        // }
        $stmt->bind_param("iidsis", $codigo, $nombre, $precio, $marca, $id_cliente, $fecha);

        if($stmt->execute()){
            echo '<script>
                    alert("Venta registrada");
                    window.location="venta_producto.php";
                </script>';
        }else{
            echo "La venta no pudo ser registrada";
        }

        $stmt->close();
    }

    if(isset($_GET['delete'])){
        $cod_pro =$_GET['delete'];

        $borrar_query ="DELETE FROM ventas where id_venta = $cod_pro";

        if(mysqli_query($conexion,$borrar_query)){
            echo 
                '<script>
                    alert("VENTA ELIMINADO");
                    window.location="venta_producto.php";
                </script>';
        }else{
            echo "Su VENTA NO fue ELIMINADA";
        }
    }

    $result_clientes = mysqli_query($conexion, query: "SELECT id_cliente, nombre_cliente, Apellido FROM cliente");

    $result_producto = mysqli_query($conexion, query: "SELECT Codigo_pro, Nombre_producto, Precio, Marca FROM productos");
    
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Venta de Producto</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="shortcut icon" href="assets/Imagenes/huella.png" type="image/x-icon">
</head>
<body>
    <header class="header_venta">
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
    </header>
    <main>
        <section class="section_cliente">
            <article class="buscar">
                <input type="text" placeholder="Buscar por ID">
                <input type="submit" value="Buscar"> 
            </article>
            <article class="formulario">
                <form action="venta_producto.php"  method="POST" class="form">
                    <label for="">Codigo de venta</label>
                    <input type="text" placeholder="ID venta" name="cod_venta" disabled>
                    <label for="">Nombre del Producto </label>
                    <select name="id_producto" id="id_producto" onchange="updatePrice()">
                        <option value="">Seleccionar</option>
                        <?php
                            while($row_producto= mysqli_fetch_assoc($result_producto)){
                                //echo "<option value='".$row_producto['Codigo_pro']."' data-precio='".$row_producto['Precio']."'>" .$row_producto['Nombre_producto']. "</option>";
                                echo "<option value='".$row_producto['Codigo_pro']."' data-precio='".$row_producto['Precio']."' data-marca='".$row_producto['Marca']."'>".$row_producto['Nombre_producto']."</option>";
                            }
                        ?>
                    </select>
                    <label for="">Precio</label>
                    <input type="number" placeholder="100.000" name="precio" id="precio" value="">
                    <label for="">Marca</label>
                    <input type="text" placeholder="Marca del producto" name="marca" id="marca">
                    <label for="">ID cliente</label>
                    <select name="id_cliente" id="id_cliente">
                        <option value="">Seleccionar</option>
                        <?php
                            while($row_cliente= mysqli_fetch_assoc($result_clientes)){
                                echo "<option value='".$row_cliente['id_cliente']."' data-marca='".$row_producto['Marca']."'>" .$row_cliente['nombre_cliente']." ".$row_cliente['Apellido']."</option>";
                            }
                        ?>
                    </select> 
                    <label for="">Fecha de venta</label>
                    <input type="date" placeholder="10/11/2024" name="fecha" required>
                    <input type="submit" value="Guardar" class="button">
                </form> 
            </article>
        </section>
    </main>

    <section>
        <article class="formulario">
            <table>
                <tr>
                    <th>Código de venta</th>
                    <th>Nombre</th>
                    <th>Precio</th>
                    <th>Marca</th>
                    <th>Comprador</th>
                    <th>Fecha de compra</th>
                    <th>Acciones</th>
                </tr>  
                    
                <?php
                    if(mysqli_num_rows($query)>0){

                        while($row = mysqli_fetch_assoc($query)){
                            echo <<<EOT
                                <tr>
                                    <td>{$row['id_venta']}</td>
                                    <td>{$row['Nombre_producto']}</td>
                                    <td>{$row['Precio']}</td>
                                    <td>{$row['Marca']}</td>
                                    <td>{$row['nombre_cliente']}</td>
                                    <td>{$row['fecha']}</td>
                                    <td>
                                        <a href="php/ventaedi.php?id_venta={$row['id_venta']}" class="a edit"> . </a> | 
                                        <a href="?delete={$row['id_venta']}" onclick="return confirm('¿Estas seguro de ELIMINAR?')" class="a delete"> . </a>
                                    </td>
                                </tr>
                                EOT;
                            }
                        }
                ?>
            </table>
        </article>
    </section>
    <script>
        // Función para actualizar el precio basado en el producto seleccionado
        function updatePrice() {
            var select = document.getElementById('id_producto');
            var precioInput = document.getElementById('precio');
            var marcaInput = document.getElementById('marca');
            
            // Obtener el valor seleccionado
            var selectedOption = select.options[select.selectedIndex];
            
            // Obtener el precio del atributo data-precio
            var precio = selectedOption.getAttribute('data-precio');
            var marca = selectedOption.getAttribute('data-marca');
            
            // Actualizar el campo de precio
            precioInput.value = precio ? precio : '';
            marcaInput.value = marca ? marca : '';
            }
    </script>

    <footer>
        <p>Contactenos <br>Linea Gratuita 018000-00001 <br>Correo: preguntas@Caninosyfelinos.com <br>Todos los Derechos Reservados 2024 &copy;Eypl</p>
        <figure>
            <img src="assets/Imagenes/Logo.png" alt="Logo">
        </figure>
    </footer>
    <script src="assets/js/script.js"></script>
</body>
</html>