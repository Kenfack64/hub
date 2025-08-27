<?php
include("includes/auth.php");
include("includes/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $conn->query("INSERT INTO employes (nom, prenom) VALUES ('$nom','$prenom')");
}

$employes = $conn->query("SELECT * FROM employes ORDER BY nom");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Employés</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include("navbar.php"); ?>
<div class="container mt-4">
  <h3>Gestion des employés</h3>
  <div class="row">
    <div class="col-md-5">
      <form method="POST" class="card p-3 shadow">
        <h5>Ajouter un employé</h5>
        <input type="text" name="nom" placeholder="Nom" class="form-control mb-2" required>
        <input type="text" name="prenom" placeholder="Prénom" class="form-control mb-2" required>
        <button class="btn btn-success">Enregistrer</button>
      </form>
    </div>
    <div class="col-md-7">
      <table class="table table-striped">
        <thead><tr><th>Nom</th><th>Prénom</th></tr></thead>
        <tbody>
          <?php while($e=$employes->fetch_assoc()){ ?>
            <tr><td><?= $e['nom'] ?></td><td><?= $e['prenom'] ?></td></tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
</body>
</html>