<?php
if(isset($_GET['enviar'])){
    try{
        $marca=$_GET['marca'];
        $modelo=$_GET['modelo'];
        $ano=$_GET['ano'];
        $tipo=$_GET['tipo'];
        $npuertas=$_GET['puertas'];

    }catch (error) {
    
    }
}


//incluye el archivo que continene la clase automovil
require_once __DIR__ .'./class/Automovil.php';
$auto = new Automovil($marca,$modelo,$ano,$tipo,$npuertas);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body data-bs-theme="dark">
    <?php  include 'navbar.html';


    ?>

    <h1 class="bg-dark text-primary text-center p-3 fw-bold"> Registrar Vehiculo</h1>
    <div class="container">
        <?php
        echo"<h1>". $auto->obtenerInformacion(). "</h1>";
        $auto->encender();
        $auto->abrirMaletero();
        $auto->apagar();
        ?>
    </div>
    
</body>
</html>