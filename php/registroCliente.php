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

    $identificacion = $_POST['id'];
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $telefono = $_POST['cel'];
    $correo = $_POST['correo'];

    $registro= mysqli_query($conexion, query: "INSERT INTO cliente (id_cliente, nombre_cliente, Apellido, telefono, correo) VALUE ('$identificacion', '$nombre', '$apellido','$telefono','$correo')");
    
    if($registro){
        header("location: ../Registrar_cliente.php");
        echo "Registro exitoso";
    }else{
        echo'
            <script>
                alert("No se pudo realizar el registro");
            </script>
        ';
        exit;
    }
?>