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

    if(isset($_GET['id_cliente'])){
        $id_cliente =$_GET['id_cliente'];

        $query = "SELECT * FROM cliente where id_cliente = $id_cliente";
        $resultado= mysqli_query($conexion, $query);

        $cliente = mysqli_fetch_assoc($resultado);

        if($_SERVER["REQUEST_METHOD"]=="POST"){
            $id_cliente = $_POST['id'];
            $nombre = $_POST['nombre'];
            $apellido = $_POST['apellido'];
            $telefono = $_POST['cel'];
            $correo = $_POST['correo'];

            $update_query = "UPDATE cliente SET id_cliente='$id_cliente', nombre_cliente='$nombre', Apellido='$apellido', telefono='$telefono',  correo='$correo' WHERE id_cliente='$id_cliente' ";

            if(mysqli_query($conexion, $update_query)){
                echo '<script>
                        alert("Registro Actualizado");
                        window.location="../Registrar_cliente.php"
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
    <title>Editar cliente</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <h2 style="text-align:center">Edición de Clientes</h2> 
    <section class="section_cliente">
        <article class="formulario">
            <form action="editarcliente.php?id_cliente=<?php echo $id_cliente;?>" method="POST" class="form">
                <label for="">Cedula</label>
                <input type="number" placeholder="Digite su N° de documento" name="id" value="<?php echo $cliente['id_cliente'];?>">
                <label>Nombre</label>
                <input type="text" placeholder="Ingresar su nombre" name="nombre" value="<?php echo $cliente['nombre_cliente'];?>" required>
                <label>Apellido</label>
                <input type="text" placeholder="Digite su apellido" name="apellido" value="<?php echo $cliente['Apellido'];?>" required>
                <label for="">Telefono celular</label>
                <input type="number" placeholder="Digite su numero de telefono" name="cel" value="<?php echo $cliente['telefono'];?>" required>
                <label>Correo electronico</label>
                <input type="email" placeholder="digite su correo elctronico" name="correo" value="<?php echo $cliente['correo'];?>" required>
                <input type="submit" value="Actualizar" class="button">
            </form> 
        </article>
    </section>
</body>
</html>