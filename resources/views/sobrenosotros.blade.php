<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>Sobre Nosotros</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('assets/estilossobrenosotros.css')}}">
</head>
<body>
    
          <!-- Start Landing Page -->
      <div class="landing-page">
        <header>
         <div class="container">
         <div class="grupo-logo">
         <img src="{{ asset('assets/Jhon Agro 1.png') }}" class="logo">
         <span class="nombre-sitio">AgroCatatumbo</span>
         </div>
            <ul class="links">
              <li><a href="{{ route('casa') }}">Inicio</a></li>
              <li><a href="{{ route('productos') }}">Productos</a></li>
              <li><a href="{{ route('sobrenosotros') }}">Sobre Nosotros</a></li>
              <li><a href="{{ route('contacto') }}">Contacto</a></li>
              <li><a href="{{ route('testimonios') }}">Testimonios</a></li>
              <li><a href="{{ route('login') }}">Acceso</a></li>
              <li><a href="{{ route('register') }}">Registro</a></li>
            </ul>
          </div>
        </header>
        
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>

<section class="sobre-nosotros py-5">
  <div class="container text-center">
    <h2 class="titulo-seccion">Sobre Nosotros</h2>
    <p class="intro">
      "AgroCatatumbo es más que un mercado digital: es un puente entre la tradición agrícola y la innovación tecnológica. A través de nuestra plataforma, los productores locales encuentran visibilidad y los consumidores acceden a productos frescos, confiables y a precios justos. Juntos construimos un Catatumbo más conectado y próspero."
    </p>

    <div class="row mt-4">
      <div class="col-md-4 mb-4">
        <div class="card-sobre">
          <i class="bi bi-people-fill icono"></i>
          <h4>Comunidad</h4>
          <p>Apoyamos directamente a familias productoras, generando impacto social y económico en la región.</p>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="card-sobre">
          <i class="bi bi-cpu-fill icono"></i>
          <h4>Innovación</h4>
          <p>Unimos lo mejor de la agricultura con la tecnología digital para abrir nuevos mercados.</p>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="card-sobre">
          <i class="bi bi-globe2 icono"></i>
          <h4>Sostenibilidad</h4>
          <p>Promovemos comercio justo, consumo responsable y prácticas que respetan el medio ambiente.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="contenido-sobre-nosotros">
  <div class="bloque">
    <i class="bi bi-bullseye icono"></i>
    <h2>Nuestra Misión</h2>
    <p>Promover el desarrollo rural sostenible, empoderar a los campesinos del Catatumbo y ofrecer productos frescos directamente desde la finca al hogar.</p>
  </div>

  <div class="bloque">
    <i class="bi bi-eye icono"></i>
    <h2>Nuestra Visión</h2>
    <p>Convertirnos en la plataforma líder de comercio justo agropecuario en Colombia, fortaleciendo el vínculo entre el campo y la ciudad.</p>
  </div>
</section>

<section class="galeria-nosotros">
  <h2>Conectados al Campo</h2>
  <div class="imagenes">
    <img src="{{ asset('assets/imagen1.jpg') }}" alt="Tomates frescos">
    <img src="{{ asset('assets/imagen2.jpg') }}" alt="Agricultora con verduras">
    <img src="{{ asset('assets/imagen3.jpg') }}" alt="Productores en campo">
  </div>
  <a href="{{ route('contacto') }}" class="btn-contacto">Contáctanos</a>

</section>

</body>
</html>