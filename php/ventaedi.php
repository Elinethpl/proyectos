<?php
    session_start();
    include 'conexion.php';

    if(isset($_GET['id_venta'])){
        $id_ventas =$_GET['id_venta'];

        $query= mysqli_query($conexion, query: "SELECT * FROM ventas where id_venta = '$id_ventas'");

        $venta = mysqli_fetch_assoc($query);


        if($_SERVER["REQUEST_METHOD"]=="POST"){
            $codigo = $_POST['id_venta'];
            $nombre = $_POST['id_producto'];
            $precio = $_POST['precio'];
            $marca = $_POST['marca'];
            $id_cliente = $_POST['id_cliente'];
            $fecha = $_POST['fecha'];

            $consulta= $conexion->prepare("UPDATE ventas SET id_venta='$id_ventas', id_producto='$nombre', precio='$precio', Marca='$marca', id_cliente='$id_cliente', fecha='$fecha' WHERE id_venta='$id_ventas'");

            if($consulta->execute()){
                echo '<script>
                        alert("VENTA Actualizado");
                        window.location="../venta_producto.php"
                    </script>';
            }else{
                echo '<script>
                        alert("No se pudo realizar la actualización");
                        window.location="../venta_producto.php"
                    </script>';
            }

            $consulta->close();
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
    <title>Edición Mascota</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <h2 style="text-align: center;">Modificar Ventas</h2>
    <section class="section_cliente">
        <article class="formulario">
            <form action="ventaedi.php?id_venta=<?php echo $id_ventas;?>"  method="POST" class="form">
                <label for="">Codigo de venta</label>
                <input type="text" placeholder="ID venta" name="id_venta" disabled value="<?php echo $venta['id_venta'];?>">
                <label for="">Nombre del Producto </label>
                <select name="id_producto" id="id_producto" onchange="updatePrice()">
                    <option value="">Seleccionar</option>
                    <?php
                        while($row_producto= mysqli_fetch_assoc($result_producto)){
                            echo "<option value='".$row_producto['Codigo_pro']."'".($venta['id_producto'] == $row_producto['Codigo_pro'] ? 'selected' : '')." data-precio='".$row_producto['Precio']."' data-marca='".$row_producto['Marca']."'>".$row_producto['Nombre_producto']."</option>";
                        }
                    ?>
                </select>
                <label for="">Precio</label>
                <input type="number" placeholder="100.000" name="precio" id="precio" value="<?php echo $venta['precio'];?>">
                <label for="">Marca</label>
                <input type="text" placeholder="Marca del producto" name="marca" id="marca" value="<?php echo $venta['Marca'];?>">
                <label for="">ID cliente</label>
                <select name="id_cliente" id="id_cliente">
                    <option value="">Seleccionar</option>
                        <?php
                            while($row_cliente= mysqli_fetch_assoc($result_clientes)){
                                echo "<option value='".$row_cliente['id_cliente']."'".($venta['id_cliente'] == $row_cliente['id_cliente'] ? 'selected' : '').">" .$row_cliente['nombre_cliente']." ".$row_cliente['Apellido']."</option>";
                            }
                        ?>
                </select> 
                <label for="">Fecha de venta</label>
                <input type="date" placeholder="10/11/2024" name="fecha" required value="<?php echo $venta['fecha'];?>">
                <input type="submit" value="Actualizar" class="button">
            </form>
            <script>
                function updatePrice() {
                var select = document.getElementById('id_producto');
                var selectedOption = select.options[select.selectedIndex];
                var precio = selectedOption.getAttribute('data-precio');
                var marca = selectedOption.getAttribute('data-marca');
                
                // Actualiza los campos de precio y marca en tu formulario
                document.getElementById('precio').value = precio;
                document.getElementById('marca').value = marca;
            }
            </script>
            
        </article>
    </section>
</body>
</html>