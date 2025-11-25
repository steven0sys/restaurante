<?php
include("admin/bd.php");

$sentencia = $conn->prepare("SELECT * FROM `banner` limit 1");
$sentencia->execute();
$resultado = $sentencia->fetchAll(PDO::FETCH_ASSOC);

// Consulta para obtener los colaboradores
$sentenciaColaboradores = $conn->prepare("SELECT * FROM `chef`");
$sentenciaColaboradores->execute();
$colaboradores = $sentenciaColaboradores->fetchAll(PDO::FETCH_ASSOC);

// Consulta para obtener los testimonios
$sentenciaTestimonios = $conn->prepare("SELECT * FROM `testimonios`");
$sentenciaTestimonios->execute();
$testimonios = $sentenciaTestimonios->fetchAll(PDO::FETCH_ASSOC);

// Consulta para obtener el menú
$sentenciaMenu = $conn->prepare("SELECT * FROM `menu`");
$sentenciaMenu->execute();
$menus = $sentenciaMenu->fetchAll(PDO::FETCH_ASSOC);

//print_r($resultado);
?>


<!doctype html>
<html lang="es">
  <head>
    <title>Restaurante Freddy</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    <!-- Bootstrap CSS -->
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
    <!-- CSS personalizado -->
    <link href="index.css" rel="stylesheet" />
  </head>

  <body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
      <div class="container">
        <a class="navbar-brand" href="#">Restaurante Freddy</a>
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarNav"
        >
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
  <ul class="navbar-nav ms-auto">

    <li class="nav-item">
      <a class="nav-link active" href="#banner">Inicio</a>
    </li>

    <li class="nav-item">
      <a class="nav-link" href="#menus">Menú del día</a>
    </li>

    <li class="nav-item">
      <a class="nav-link" href="#cheff">Chefs</a>
    </li>

    <li class="nav-item">
      <a class="nav-link" href="#testimonios">Testimonios</a>
    </li>

    <li class="nav-item">
      <a class="nav-link" href="#contacto">Contacto</a>
    </li>

    <li class="nav-item">
      <a class="nav-link" href="ordenarBurbuja.php">Ver precios</a>
    </li>

    <li class="nav-item">
      <a class="nav-link" href="carritoIterativo.php">Carrito</a>
    </li>

    <li class="nav-item">
      <a class="nav-link" href="busquedalineal.php">Encuentra tu plato</a>
    </li>

    <li class="nav-item dropdown">
      <a class="nav-link dropdown-toggle btn btn-outline-light ms-2" href="#" id="adminDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
        Admin
      </a>
      <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="adminDropdown">
        <li><a class="dropdown-item" href="admin/login.php">Login Admin</a></li>
        <li><a class="dropdown-item" href="colas.php">Pedidos</a></li>
        <li><a class="dropdown-item" href="pilas.php">Reporte tareas</a></li>
        <li><a class="dropdown-item" href="grafos.php">Entrega tu pedido</a></li>
        <li><a class="dropdown-item" href="cambiocliente.php">Entrega tu cambio</a>
        <li><a class="dropdown-item" href="matrizpagos.php">Informacion pagos</a></li>
      </li>


      </ul>
    </li>

  </ul>
</div>

      </div>
    </nav>
    
   
    <section id="banner" class="container-fluid p-0">
      <div
        class="banner-img"
        style="position:relative; background:url('<?php echo !empty($resultado[0]['foto']) ? 'admin/' . $resultado[0]['foto'] : 'banner.jpg'; ?>') center/cover no-repeat; height:400px;"
      >
        <div
          class="banner-text"
          style="position:absolute; top:50%; left:50%; transform: translate(-50%, -50%); text-align:center; color:#fff;" >
          <?php foreach($resultado as $banner) { ?>
           <h1><?php echo $banner['titulo'];?></h1>
            <p><?php echo $banner['descripcion'];?></p>
            <a href="<?php echo $banner['link'];?>" class="btn btn-primary">ver más</a>
<?php } ?>
        </div>
      </div>
    </section>

   
    <section class="bg-dark text-light text-center py-3">
      <h4>Bienvenidos a su restaurante típico</h4>
      <p>El lugar ideal para disfrutar la tradición, preparado con los más exquisitos gustos.</p>
    </section>

  
    <section id="cheff" class="py-5">
      <div class="container">
        <h2 class="mb-4">Nuestros Colaboradores</h2>
        <div class="row g-4">
          <?php foreach($colaboradores as $colaborador) { ?>
          <div class="col-md-4">
            <div class="card h-100">
              <?php if(!empty($colaborador['foto'])) { ?>
                <img src="admin/<?php echo $colaborador['foto']; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($colaborador['nombre']); ?>" style="height: 250px; object-fit: cover;" />
              <?php } else { ?>
                <img src="cheff1.jpg" class="card-img-top" alt="<?php echo htmlspecialchars($colaborador['nombre']); ?>" style="height: 250px; object-fit: cover;" />
              <?php } ?>
              <div class="card-body">
                <h5 class="card-title"><?php echo htmlspecialchars($colaborador['nombre']); ?></h5>
                <p class="card-text"><?php echo htmlspecialchars($colaborador['descripcion']); ?></p>
              </div>
              <div class="card-footer">
                <small class="text-muted">
                  <?php 
                  $enlaces = array();
                  if(!empty($colaborador['linkfacebook'])) {
                    $enlaces[] = '<a href="' . htmlspecialchars($colaborador['linkfacebook']) . '" target="_blank" class="text-decoration-none">Facebook</a>';
                  }
                  if(!empty($colaborador['linkinstagram'])) {
                    $enlaces[] = '<a href="' . htmlspecialchars($colaborador['linkinstagram']) . '" target="_blank" class="text-decoration-none">Instagram</a>';
                  }
                  if(!empty($colaborador['linkyoutube'])) {
                    $enlaces[] = '<a href="' . htmlspecialchars($colaborador['linkyoutube']) . '" target="_blank" class="text-decoration-none">YouTube</a>';
                  }
                  
                  if(count($enlaces) > 0) {
                    echo implode(' | ', $enlaces);
                  } else {
                    echo 'Redes sociales próximamente';
                  }
                  ?>
                </small>
              </div>
            </div>
          </div>
          <?php } ?>
        </div>
      </div>
    </section>

   
    <section id="testimonios" class="bg-light py-5">
      <div class="container">
        <h2 class="text-center mb-4">Testimonios</h2>
        <div class="row">
          <?php foreach($testimonios as $testimonio) { ?>
          <div class="col-md-6 d-flex">
            <div class="card mb-4 w-100">
              <div class="card-body">
                <p class="card-text"><?php echo htmlspecialchars($testimonio['opinion']); ?></p>
              </div>
              <div class="card-footer text-muted"><?php echo htmlspecialchars($testimonio['nombre']); ?></div>
            </div>
          </div>
          <?php } ?>
        </div>
      </div>
    </section>


    <section id="menus" class="py-5">
      <div class="container">
        <h2 class="text-center">Nuestro Menú</h2>
        <div class="row row-cols-1 row-cols-md-4 g-4 mt-3">
          <?php foreach($menus as $menu) { ?>
          <div class="col">
            <div class="card h-100">
              <?php if(!empty($menu['foto'])) { ?>
                <img src="admin/<?php echo $menu['foto']; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($menu['nombre']); ?>" style="height: 200px; object-fit: cover;" />
              <?php } else { ?>
                <img src="bandeja.png" class="card-img-top" alt="<?php echo htmlspecialchars($menu['nombre']); ?>" style="height: 200px; object-fit: cover;" />
              <?php } ?>
              <div class="card-body">
                <h5 class="card-title"><?php echo htmlspecialchars($menu['nombre']); ?></h5>
                <p class="card-text small">
                  <strong>Ingredientes:</strong> <?php echo htmlspecialchars($menu['ingredientes']); ?>
                </p>
                <p class="card-text small"><strong>Precio:</strong> $<?php echo number_format($menu['precio']); ?></p>
              </div>
            </div>
          </div>
          <?php } ?>
        </div>
      </div>
    
                <?php
include 'arbol.php';
?>

    <section id="contacto" class="container mt-4">
  <h2>Contacto</h2>
  <p>Para cualquier consulta o pedido, no dudes en contactarnos con nosotros.</p>
  
  <form action="procesar_formulario.php" method="post">
    <div class="form-group mb-3">
      <label for="nombre">Nombre:</label>
      <input 
        type="text" 
        class="form-control" 
        id="nombre" 
        name="nombre" 
        placeholder="Ingrese su nombre" 
        required
      >
    </div>

    <div class="form-group mb-3">
      <label for="email">Correo electrónico:</label>
      <input 
        type="email" 
        class="form-control" 
        id="email" 
        name="email" 
        placeholder="Ingrese su correo electrónico" 
        required
      >
    </div>

    <div class="form-group mb-3">
      <label for="telefono">Teléfono:</label>
      <input 
        type="text" 
        class="form-control" 
        id="telefono" 
        name="telefono" 
        placeholder="Ingrese su número de teléfono"
      >
    </div>

    <div class="form-group mb-3">
      <label for="mensaje">Mensaje:</label>
      <textarea 
        class="form-control" 
        name="mensaje" 
        id="mensaje" 
        rows="6" 
        placeholder="Escriba su mensaje"
        required
      ></textarea>
    </div>

    <input 
      type="submit" 
      class="btn btn-primary" 
      value="Enviar mensaje" 
      name="enviar" 
      id="enviar"
    >
  </form><br>
  <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15905.52289888418!2d-74.04286887105343!3d4.703745548310986!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8e3f9bbe94f6131f%3A0xeed08d788b212879!2sRestaurante%20Cook%E2%80%99s%20Porterhouse!5e0!3m2!1ses!2sco!4v1757639932047!5m2!1ses!2sco" width="1300" height="600" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
<br><br><br>
           

  </section>


  
    <footer class="bg-dark text-light text-center py-3">
      <p>&copy; 2025 Derechos reservados</p>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
