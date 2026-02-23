<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./node_modules/bootstrap/dist/css/bootstrap.css">
    <script src="node_modules/bootstrap/dist/js/bootstrap.bundle.js"></script>
</head>
<body data-bs-theme="dark">
    <?php include 'navbar.html'
    ?>
    <div class="container p-3 m-auto ">
        <h1 class="bg-dark text-success text-center p-3  fw-bold ">Formulario de Registro de Automoviles</h1>
         
        <form action="verautomovil.php" method="get">
         <div class="input-group  mb-3">
  <span class="input-group-text" id="basic-addon1">M</span>
  <input type="text" name="marca" class="form-control" placeholder="Ingresa la marca" aria-label="Username" aria-describedby="basic-addon1">
</div>

<div class="input-group mb-3">
  <input type="text"  name="modelo"class="form-control" placeholder="Ingresa el modelo" aria-label="Recipient’s username" aria-describedby="basic-addon2">
  <span class="input-group-text" id="basic-addon2">MODELO</span>
</div>

<div class="mb-3">
  <label for="basic-url" class="form-label">Ingresa el año del automovil</label>
  <div class="input-group">
    <span class="input-group-text" id="basic-addon3">Año</span>
    <input type="text"  name="ano"class="form-control" id="basic-url" aria-describedby="basic-addon3 basic-addon4">
  </div>
  <div class="form-text" id="basic-addon4">Tipo de Automovil</div>
</div>



<div class="input-group mb-3">
  <input type="text" name="tipo" class="form-control" placeholder="Tipo de automivl" aria-label="Username">
  <span class="input-group-text"></span>
  <input type="text" name="puertas" class="form-control" placeholder="Numero de puertas" aria-label="Server">
</div>
<div class="btn text-center ">
<button type="Submit"  name=" enviar"class="btn btn-success">Enviar</button>
<button type="submit"  name="cancelar"class="btn btn-danger">cancelar</button>

</div>
</form>
    </div>
</body>
</html>