<?php
    include 'conexion.php';
    session_start(); 

    $usuario = $_POST['usuario'];
    $contrasena =$_POST['password'];

    $verificar = mysqli_query($conexion, query: "SELECT * FROM administrador WHERE usuario='$usuario' AND contrasena='$contrasena'");

    if(mysqli_num_rows($verificar)>0){
        $_SESSION['usuario']=$usuario;
        header("location: ../admin.php");
        exit;
    }else{
        echo'
            <script>
                alert("Usuario y contraseña incorrecta");
                window.location="../index.php";
            </script>
        ';
        exit;
    }
?>