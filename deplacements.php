<?php
include("includes/auth.php");
include("includes/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $employe_id = $_POST['employe_id'];
    $destination = $_POST['destination'];
    $montant = $_POST['montant'];
    $date_travail = $_POST['date_travail'];
    $fichier = "";

    if (!empty($_FILES['justificatif']['name'])) {
        $fichier = "uploads/" . time() . "_" . basename($_FILES['justificatif']['name']);
        move_uploaded_file($_FILES['justificatif']['tmp_name'], $fichier);
    }

    $conn->query("INSERT INTO deplacements (employe_id,destination,montant,justificatif,date_travail) 
                  VALUES ('$employe_id','$destination','$montant','$fichier','$date_travail')");
}

$employes = $conn->query("SELECT * FROM employes");
$deplacements = $conn->query("SELECT d.*, e.nom, e.prenom FROM deplacements d 
                              JOIN employes e ON d.employe_id=e.id ORDER BY d.date_travail DESC");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Déplacements</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include("navbar.php"); ?>
<div class="container mt-4">
  <h3>Gestion des déplacements</h3>
  <div class="row">
    <div class="col-md-5">
      <form method="POST" enctype="multipart/form-data" class="card p-3 shadow">
        <select name="employe_id" class="form-control mb-2" required>
          <option value="">-- Choisir employé --</option>
          <?php while($e=$employes->fetch_assoc()){ ?>
            <option value="<?= $e['id'] ?>"><?= $e['nom']." ".$e['prenom'] ?></option>
          <?php } ?>
        </select>
        <input type="text" name="destination" placeholder="Destination" class="form-control mb-2" required>
        <input type="number" step="0.01" name="montant" placeholder="Montant retiré" class="form-control mb-2" required>
        <input type="date" name="date_travail" class="form-control mb-2" required>
        <input type="file" name="justificatif" class="form-control mb-2">
        <button class="btn btn-success">Enregistrer</button>
      </form>
    </div>
    <div class="col-md-7">
      <table class="table table-bordered">
        <thead><tr><th>Employé</th><th>Destination</th><th>Montant</th><th>Date</th><th>Justificatif</th></tr></thead>
        <tbody>
          <?php while($d=$deplacements->fetch_assoc()){ ?>
            <tr>
              <td><?= $d['nom']." ".$d['prenom'] ?></td>
              <td><?= $d['destination'] ?></td>
              <td><?= $d['montant'] ?> FCFA</td>
              <td><?= $d['date_travail'] ?></td>
              <td><?php if($d['justificatif']) echo "<a href='".$d['justificatif']."' target='_blank'>Voir</a>"; ?></td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
</body>
</html>