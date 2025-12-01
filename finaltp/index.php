<?php
include 'php/config.php';
$trayectos = obtenerTrayectos($link);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CFP N°61 La Criolla</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-KyZXEAg3QhqLMpG8r+Knujsl5+5hb7U4Z+nFELaF4c4kC1u7h/n6+pQFzSjX8D0o3E+Yk2JbF4xVf3aX1Blh7g==" crossorigin="anonymous" referrerpolicy="no-referrer" />

  <link rel="stylesheet" href="./css/estilos.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark shadow-sm fixed-top custom-nav">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="#home">
      <img src="img/Criolla.jpg" alt="Logo CFP61" class="logo">
      <span class="ms-2 fw-semibold">CFP N°61 </span>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="menu">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link active" href="#home">Inicio</a></li>
        <li class="nav-item"><a class="nav-link" href="#trayectos">Trayectos</a></li>
        <li class="nav-item"><a class="nav-link" href="#form">Contacto</a></li>
      </ul>
    </div>
  </div>
</nav>

<section id="home" class="container py-5 mt-5">
  <div class="row align-items-center">

    <div class="col-md-6 order-md-1 order-2">
      <h1 class="fw-bold text-primary">Bienvenido al sitio del CFP N°61 – La Criolla</h1>
      <p class="lead mt-3">
        Centro de Formación Profesional que ofrece trayectos formativos en diversas áreas técnicas y profesionales.
      </p>
      <p>
        En nuestro sitio podés explorar los trayectos disponibles, conocer los contenidos de cada programa y descubrir oportunidades de aprendizaje para tu desarrollo profesional.
      </p>
    </div>

    <div class="col-md-6 text-center mb-4 mb-md-0 order-md-2 order-1">
      <img src="img/MIRA.jpg" class="home-img img-fluid rounded-4 shadow" alt="Imagen institucional">
    </div>

  </div>
</section>

<section id="trayectos" class="py-5 bg-light">
  <div class="container text-center">
    <h2 class="fw-bold text-primary mb-4">Trayectos Formativos</h2>
    <p class="text-muted mb-5">Descubrí las especialidades disponibles.</p>
    <div class="row g-4">

      <?php if (!empty($trayectos)): ?>
        <?php foreach ($trayectos as $trayecto): ?>
        <div class="col-md-4">
          <div class="card h-100 shadow-sm trayecto-card">
            
            <img src="<?= htmlspecialchars($trayecto['imagen']) ?>" class="card-img-top">

            <div class="card-body">
              <h5 class="card-title text-primary"><?= htmlspecialchars($trayecto['titulo']) ?></h5>

              <p class="card-text">
                <?= htmlspecialchars(substr($trayecto['descripcion'], 0, 150)) ?>
                <?= strlen($trayecto['descripcion']) > 150 ? "..." : "" ?>
              </p>

              <a href="#page<?= $trayecto['id'] ?>" class="btn btn-warning">Ver más</a>
            </div>

          </div>
        </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p class="text-center w-100">No hay trayectos disponibles actualmente.</p>
      <?php endif; ?>

    </div>
  </div>
</section>

<section id="admin-access" class="text-center p-5">
  <a href="admin.php" class="btn btn-dark btn-lg">Acceso a Gestión de Trayectos</a>
</section>

<section id="form" class="container py-5">
  <div class="row g-4">

    <div class="col-lg-6">
      <div class="p-4 rounded-4 shadow bg-white contact-form">
        <h3 class="fw-bold text-primary mb-3">Formulario de Contacto</h3>

        <form method="POST" action="contact.php">
          <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Teléfono</label>
            <input type="tel" name="telefono" class="form-control">
          </div>

          <div class="mb-3">
            <label class="form-label">Mensaje</label>
            <textarea name="mensaje" class="form-control" required></textarea>
          </div>

          <button type="submit" class="btn btn-primary">Enviar</button>
        </form>
      </div>
    </div>

    <div class="col-lg-6">
      <div class="p-4 rounded-4 shadow bg-light">
        <h3 class="fw-bold text-primary mb-3">Ubicación</h3>

        <iframe width="100%" height="250" style="border:0;"
          loading="lazy" allowfullscreen
          src="https://www.google.com/maps?q=CFP+61+La+Criolla,+Entre+Ríos,+Argentina&output=embed"></iframe>

          <h3 class="fw-bold text-primary mt-4">Redes Sociales</h3>
  <div class="social-icons">
  <a href="https://www.instagram.com/cfp61lacriolla" target="_blank">
    <img src="img/instagram_icon.png" alt="Instagram" class="icon-social"> </a>
  <a href="https://www.facebook.com/cfp61" target="_blank">
    <img src="img/facebook_icon.png" alt="Facebook" class="icon-social"> </a>
      </div>
    </div>

  </div>
</section>

<?php foreach ($trayectos as $trayecto): ?>
<section id="page<?= $trayecto['id'] ?>" class="paginablanca py-5">
  <div class="container">
    <h1 class="display-6 text-center mb-4"><?= htmlspecialchars($trayecto['titulo']) ?></h1>

    <div class="row align-items-center">
      <div class="col-md-4 text-center">
        <img src="<?= htmlspecialchars($trayecto['imagen']) ?>" class="img-fluid rounded-3 shadow">
      </div>

      <div class="col-md-8 mt-3">
        <p class="lead"><?= nl2br(htmlspecialchars($trayecto['descripcion'])) ?></p>
        <a href="#trayectos" class="btn btn-outline-primary mt-3">Volver a Trayectos</a>
      </div>
    </div>
  </div>
</section>
<?php endforeach; ?>

<footer class="text-light text-center py-3 mt-4">
  © 2025 Centro de Formación Profesional N°61 - La Criolla
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="./js/boton_volver.js"></script>

</body>
</html>

<?php mysqli_close($link); ?>
