<?php include("includes/auth.php"); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Tableau de bord</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include("navbar.php"); ?>
<div class="container mt-4">
  <h3>Bienvenue, <?php echo $_SESSION['user']; ?> 👋</h3>
  <p>Utilisez la barre de navigation pour gérer les employés, déplacements et rapports.</p>
</div>
</body>
</html>