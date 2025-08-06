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

    if(isset($_GET['id_aplicacion'])){
        $cod_aplicacion =$_GET['id_aplicacion'];

        $resultado= mysqli_query($conexion, query: "SELECT * FROM aplicacion_vacuna where id_aplicacion = '$cod_aplicacion'");

        $aplicacion = mysqli_fetch_assoc($resultado);
        //print_r($aplicacion);  //Imprimir el valor de la variable para depuración


        if($_SERVER["REQUEST_METHOD"]=="POST"){
            $cod_aplicacion= $_POST['id_aplicacion'];
            $mascota = $_POST['Cod_mascotas'];
            $vacuna = $_POST['Cod_vacuna'];
            $dosis = $_POST['dosis'];
            $fecha = $_POST['fecha'];

            $update= $conexion->prepare("UPDATE aplicacion_vacuna SET id_aplicacion='$cod_aplicacion', Cod_mascotas='$mascota', Cod_vacuna='$vacuna', dosis='$dosis', fecha='$fecha' WHERE id_aplicacion='$cod_aplicacion'"); 
            //$update->bind_param("iiiss",$cod_aplicacion, $mascota, $vacuna, $dosis, $fecha);

            if($update){
                if($update->execute()){
                    echo '<script>
                            alert("Atencion Actualizada");
                            window.location="../atencion.php"
                        </script>';
                }else{
                    echo "No se pudo realizar la actualización";
                }
            }else{
                echo "Error del query: ".$conexion->error;
            }
            

            $update->close();
        }

        
    } 
    $result_mascota = mysqli_query($conexion, query: "SELECT Cod_mascotas, Nombre FROM mascotas");
    $result_vacuna = mysqli_query($conexion, query: "SELECT Cod_vacuna, nombre_vac FROM vacunas");
    

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edición Atención</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <h2 style="text-align: center;">Modificar Atención de Mascota</h2>
    <section class="section_cliente">
    <article class="formulario">
            <form action="edi_atencion.php?id_aplicacion=<?php echo $cod_aplicacion;?>" method="POST" class="form">
                <label for="">ID Atención</label>
                <input type="number" placeholder="Id Atención" name="id_aplicacion"  value="<?php echo $aplicacion['id_aplicacion'];?>">
                <label for="">Mascota Atendida</label>
                <select name="Cod_mascotas" id="Cod_mascotas">
                    <option value="">Seleccionar</option>
                    <?php
                        while($row_mascota= mysqli_fetch_assoc($result_mascota)){
                            echo "<option value='".$row_mascota['Cod_mascotas']."'".($aplicacion['Cod_mascotas'] == $row_mascota['Cod_mascotas']? 'selected' : '') . ">".$row_mascota['Nombre']."</option>";
                        }
                    ?>
                </select>
                <label for="">Vacuna Aplicada</label>
                <select name="Cod_vacuna" id="Cod_vacuna">
                    <option value="">Seleccionar</option>
                    <?php
                        while($row_vac= mysqli_fetch_assoc($result_vacuna)){
                            echo "<option value='".$row_vac['Cod_vacuna']."'".($aplicacion['Cod_vacuna'] == $row_vac['Cod_vacuna']? 'selected' : '') . ">" .$row_vac['nombre_vac']."</option>";
                        }
                    ?>
                </select>
                <label for="">Dosis de vacuna</label>
                <input type="text" placeholder="Dosis" name="dosis" required  value="<?php echo $aplicacion['dosis'];?>">
                <label for="">Fecha de Atención</label>
                <input type="date" name="fecha" required id="fecha"  value="<?php echo $aplicacion['fecha'];?>">
                <input type="submit" value="Actualizar" class="button">
            </form>
        </article>
    </section>
</body>
</html>