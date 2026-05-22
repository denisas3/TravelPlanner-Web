<!DOCTYPE html>
<html lang="ro">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Travel Planner</title>
  <link rel="stylesheet" href="css/style-responsive.css">
  <script src="js/jquery.min.js"></script>
  <script src="js/data.js"></script>
  <script src="js/carousel.js"></script>
</head>
<body>
<?php include __DIR__ . '/includes/header.php'; ?>
<main class="content">
  <h2>Bine ai venit in aplicatia Travel Planner </h2>
    <p>
          Prin TravelFlow poti gasi rapid oferte de calatorie, cazari si servicii pentru vacanta ideala.
        </p>

  <section class="cards-container">
    <article class="card">
      <img src="images/matrimonial.jpg" alt="Vacanta" style="width:100%;height:150px;object-fit:cover;border-radius:10px">
      <h3>Search holiday</h3>
      <p>Cauta, filtreaza si vezi detaliile vacantelor disponibile.</p>
      <a class="btn" href="search_holiday.php">Cauta vacante</a>
    </article>
    <article class="card">
      <img src="images/apartament2.jpg" alt="Proprietate" style="width:100%;height:150px;object-fit:cover;border-radius:10px">
      <h3>Add / Edit / Delete property</h3>
      <p>Utilizatorii autentificati pot gestiona proprietatile proprii.</p>
      <a class="btn" href="manage_property.php">Gestioneaza proprietati</a>
    </article>
  </section>
</main>
</body>
</html>
