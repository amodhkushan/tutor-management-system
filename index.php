<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
  <link rel="stylesheet" href="public/assets/css/style.css">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tutor Management System</title>
</head>

<body class="bg-light d-flex flex-column min-vh-100">

  <!-- NAVIGATION BAR -->

  <?php include 'src/Includes/navbar.php'; ?>

  <main class="home-hero d-flex align-items-center">
    <div class="container py-5">
      <section class="home-hero-content text-white" aria-labelledby="home-title">
        <p class="text-uppercase fw-semibold mb-3">Tutor Management</p>
        <h1 id="home-title" class="display-3 fw-bold mb-3">Great tutors make great learning.</h1>
        <p class="lead mb-4">Keep your tutor records organized and easy to manage.</p>
        <a class="btn btn-light btn-lg fw-semibold text-primary" href="src/Views/input_form.php">Add a tutor</a>
      </section>
    </div>
  </main>

  <!-- FOOTER -->
  <?php include __DIR__ . '/src/Includes/footer.php'; ?>

  <script src="public/assets/libs/bootstrap-5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>