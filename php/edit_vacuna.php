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

    if(isset($_GET['Cod_vacuna'])){
        $cod_vac =$_GET['Cod_vacuna'];

        $todo=mysqli_query($conexion, query: "SELECT * FROM vacunas WHERE Cod_vacuna='$cod_vac'");

        $vacunas=mysqli_fetch_assoc($todo);


        if($_SERVER["REQUEST_METHOD"]=="POST"){ 
            $cod_vac= $_POST['codigo'];
            $nombre= $_POST['nombre_vacuna'];
            $vacuna= $_POST['enfermedad'];

            $actualizar= $conexion->prepare("UPDATE vacunas SET Cod_vacuna='$cod_vac', nombre_vac='$nombre', nombre_enfermedad='$vacuna'  where Cod_vacuna = $cod_vac");

            if($actualizar->execute()){
                echo '
                    <script>
                        alert("Vacuna Actualizada");
                        window.location="../vacunas.php";
                    </script>';
            }else{
                echo '
                    <script>
                        alert("No pudo ser ACTUALIZADO");
                        window.location="../vacunas.php";
                    </script>';
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Vacuna</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<h2 style="text-align:center">Actualizar Vacuna</h2> 
    <section class="section_cliente">
        <article class="formulario">
            <form action="edit_vacuna.php?Cod_vacuna=<?php echo $cod_vac;?>" method="POST" class="form">
                <label for="">ID Vacuna</label>
                <input type="number" placeholder="Codigo de Vacuna" required name="codigo" value="<?php echo $vacunas['Cod_vacuna'];?>">
                <label for="">Nombre de Vacuna</label>
                <input type="text" placeholder="Nombre de Vacuna" required name="nombre_vacuna" value="<?php echo $vacunas['nombre_vac'];?>">
                <label for="">Enfermadad que combate</label>
                <input type="text" placeholder="Nombre de la enfermedad" required name="enfermedad" value="<?php echo $vacunas['nombre_enfermedad'];?>">
                <input type="submit" value="Actualizar" class="button">
            </form>
        </article>
    </section>
</body>
</html>