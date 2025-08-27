<?php
include("includes/auth.php");
include("includes/db.php");

$deplacements = $conn->query("SELECT d.*, e.nom, e.prenom 
                              FROM deplacements d 
                              JOIN employes e ON d.employe_id=e.id 
                              ORDER BY d.date_travail DESC");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Rapports</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include("navbar.php"); ?>
<div class="container mt-4">
  <h3>Rapports globaux</h3>
  <a href="export_pdf.php" class="btn btn-danger">Exporter en PDF</a>
  <a href="export_word.php" class="btn btn-primary">Exporter en Word</a>
  <table class="table table-striped mt-3">
    <thead><tr><th>Employé</th><th>Destination</th><th>Montant</th><th>Date</th></tr></thead>
    <tbody>
      <?php while($d=$deplacements->fetch_assoc()){ ?>
        <tr>
          <td><?= $d['nom']." ".$d['prenom'] ?></td>
          <td><?= $d['destination'] ?></td>
          <td><?= $d['montant'] ?> FCFA</td>
          <td><?= $d['date_travail'] ?></td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
</div>
</body>
</html>