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
  

<div class="contanier-fluid bg-success p-4">
        <h1 class="bg-dark text-success text-center p-3  fw-bold ">TRABAJO 1- Aqui está instalado bootstrap</h1>
        <div class="card-group">
  <div class="card">
    <img src="./img1.png" class="card-img-top" alt="...">
    <div class="card-body">
      <h5 class="card-title">SENA</h5>
      <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
      <p class="card-text"><small class="text-body-secondary">Last updated 3 mins ago</small></p>
    </div>
  </div>
  <div class="card">
    <img src="https://img.freepik.com/vector-gratis/ilustracion-concepto-programacion_1284-6772.jpg?semt=ais_hybrid" class="card-img-top" alt="...">
    <div class="card-body">
      <h5 class="card-title">JavaScript</h5>
      <p class="card-text">This card has supporting text below as a natural lead-in to additional content.</p>
      <p class="card-text"><small class="text-body-secondary">Last updated 3 mins ago</small></p>
    </div>
  </div>
  <div class="card">
    <img src="https://cdn.pixabay.com/photo/2024/01/05/18/47/technology-8490011_640.png" class="card-img-top" alt="...">
    <div class="card-body">
      <h5 class="card-title">HTML Y CSS</h5>
      <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This card has even longer content than the first to show that equal height action.</p>
      <p class="card-text"><small class="text-body-secondary">Last updated 3 mins ago</small></p>
    </div>
  </div>
</div>
    </div>
    <div class="contanier1 m-6 bg-success d-block m-auto p-4" >
        <h1 class="text-center mb-4 bg-secondary p-2 color-secondary fw-bold rounded">Mis proyectos</h1>
        <div id="carouselExampleCaptions" class="carousel slide">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
  </div>
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="./img1.png" class="d-block w-75 h-60 m-auto rounded" alt="...">
      <div class="carousel-caption d-none d-md-block">
        <h5>First slide label</h5>
        <p>Some representative placeholder content for the first slide.</p>
      </div>
    </div>
    <div class="carousel-item">
      <img src="https://cdn.pixabay.com/photo/2024/01/05/18/47/technology-8490011_640.png" class="d-block w-75 m-auto rounded" alt="...">
      <div class="carousel-caption d-none d-md-block">
        <h5>Second slide label</h5>
        <p>Some representative placeholder content for the second slide.</p>
      </div>
    </div>
    <div class="carousel-item">
      <img src="https://img.freepik.com/vector-gratis/ilustracion-concepto-programacion_1284-6772.jpg?semt=ais_hybrid" class="d-block w-75 m-auto rounded" alt="...">
      <div class="carousel-caption d-none d-md-block">
        <h5>Third slide label</h5>
        <p>Some representative placeholder content for the third slide.</p>
      </div>
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>
    </div>

      </div>
</body>
</html>