<?php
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
    include 'conexion.php';

    if(isset($_GET['Codigo_pro'])){
        $codigo=$_GET['Codigo_pro'];

        $resultado= mysqli_query($conexion, query: "SELECT * FROM productos where Codigo_pro='$codigo'");

        $productos = mysqli_fetch_assoc($resultado);

        if($_SERVER["REQUEST_METHOD"]=="POST"){
            $codigo = $_POST['Codigo_pro'];
            $nombre = $_POST['nombre'];
            $precio = $_POST['precio'];
            $marca = $_POST['marca'];

            $update_query=$conexion->prepare("UPDATE productos SET Codigo_pro='$codigo', Nombre_producto='$nombre', Precio='$precio', Marca='$marca' WHERE Codigo_pro='$codigo'");
            //$update_query->bind_param("isds", $codigo,$nombre,$precio, $marca);

            if($update_query->execute()){
                echo '<script>
                        alert("Registro Actualizado");
                        window.location="../Registro_produ.php"
                    </script>';
            }else{
                echo "No se pudo realizar la actualización";
            }
        }
    } 

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Producto</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <h2 style="text-align:center">Actualizar Productos</h2> 
    <section class="section_cliente">
        <article class="formulario">
            <form action="edit_pro.php?Codigo_pro=<?php echo $codigo;?>" method="POST" class="form">
                <label for="">Codigo Producto</label>
                <input type="text" placeholder="Digita el codigo de producto" name="Codigo_pro" required value="<?php echo $productos['Codigo_pro'];?>">
                <label for="">Nombre del Producto </label>
                <input type="text" placeholder="Nombre del producto" name="nombre" required value="<?php echo $productos['Nombre_producto'];?>">
                <label for="">Precio</label>
                <input type="number" placeholder="100.000" name="precio" required value="<?php echo $productos['Precio'];?>">
                <label for="">Marca</label>
                <input type="text" placeholder="Marca del producto" name="marca" required value="<?php echo $productos['Marca'];?>">
                <input type="submit" value="Actualizar" class="button">
            </form> 
        </article>
    </section>
</body>
</html>