<?php
if(isset($_GET['enviar'])){
    try{
        $marca=$_GET['marca'];
        $modelo=$_GET['modelo'];
        $ano=$_GET['ano'];
        $cilindrada=$_GET['cilindrada'];
        

    }catch (error) {
    
    }
}


//incluye el archivo que continene la clase automovil
require_once __DIR__ .'./class/Motocicleta.php';
$moto = new Motocicleta($marca,$modelo,$ano,$cilindrada);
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
      echo $moto->obtenerInformacion() . "\n"; 
           $moto->hacerCaballito(); // No se puede porque está apagada 
           $moto->encender(); 
           $moto->hacerCaballito(); 
        ?>
    </div>
    
</body>
</html>