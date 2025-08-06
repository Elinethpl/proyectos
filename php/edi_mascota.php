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

    if(isset($_GET['Cod_mascotas'])){
        $cod_mascotas =$_GET['Cod_mascotas'];

        $resultado= mysqli_query($conexion, query: "SELECT * FROM mascotas where Cod_mascotas = '$cod_mascotas'");

        $mas = mysqli_fetch_assoc($resultado);
        //var_dump($mas);  Imprimir el valor de la variable para depuración


        if($_SERVER["REQUEST_METHOD"]=="POST"){
            $cod_mascotas = $_POST['Cod_mascotas'];
            $nombre = $_POST['nombre'];
            $raza = $_POST['raza'];
            $tipo = $_POST['tipo'];
            $genero = $_POST['radio1'];
            $dueno = $_POST['id_cliente'];

            $consulta= $conexion->prepare("UPDATE mascotas SET Cod_mascotas='$cod_mascotas', Nombre='$nombre', Raza='$raza', Tipo='$tipo', Genero='$genero',  id_cliente='$dueno' WHERE Cod_mascotas='$cod_mascotas'");

            if($consulta->execute()){
                echo '<script>
                        alert("Registro Actualizado");
                        window.location="../Registro_mascota.php"
                    </script>';
            }else{
                echo "No se pudo realizar la actualización";
            }

            $consulta->close();
        }

        
    } 
    $result_clientes = mysqli_query($conexion, query: "SELECT id_cliente, nombre_cliente, Apellido FROM cliente");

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
    <h2 style="text-align: center;">Actualizar datos de mascota</h2>
    <section class="section_cliente">
        <article class="formulario">
            <form action="edi_mascota.php?Cod_mascotas=<?php echo $cod_mascotas;?>" method="POST" class="form">
                <label for="">Codigo Mascota</label>
                <input type="number" placeholder="Digite el codigo" required name="Cod_mascotas" value="<?php echo $mas['Cod_mascotas'];?>">
                <label for="">Nombre Mascota</label>
                <input type="text" placeholder="Digite Nombre" required name="nombre" value="<?php echo $mas['Nombre'];?>">
                <label for="">Raza Mascota</label>
                <input type="text" placeholder="Digite la raza" required name="raza" value="<?php echo $mas['Raza'];?>">
                <label for="">Tipo de Mascota</label>
                <input type="text" placeholder="Digite el tipo de mascota" required name="tipo" value="<?php echo $mas['Tipo'];?>">
                <label for="">Genero</label>
                <label for="">
                        <input type="radio" name="radio1" value="Hembra" <?php echo ($mas['Genero'] == 'Hembra'? 'checked' : '')?>> Hembra
                </label>
                <label for="">
                    <input type="radio" name="radio1" value="Macho" <?php echo ($mas['Genero'] == 'Macho'? 'checked' : '')?>> Macho
                </label>
                <label for="">Dueño</label>
                <select name="id_cliente" id="id_cliente">
                    <?php
                        while($row_cliente= mysqli_fetch_assoc($result_clientes)){
                            echo "<option value='".$row_cliente['id_cliente']."'" . ($mas['id_cliente'] == $row_cliente['id_cliente']? 'selected' : '') . ">" .$row_cliente['nombre_cliente']." ".$row_cliente['Apellido']."</option>";
                        }
                    ?>
                </select>
                <input type="submit" value="Actualizar" class="button">
            </form>
        </article>
    </section>
</body>
</html>