<?php
require 'vendor/autoload.php';
include("includes/auth.php");
include("includes/db.php");

use Dompdf\Dompdf;

$deplacements = $conn->query("SELECT d.*, e.nom, e.prenom 
                              FROM deplacements d 
                              JOIN employes e ON d.employe_id=e.id 
                              ORDER BY e.nom, d.date_travail DESC");

// Variables pour synthèse
$totalGeneral = 0;
$totauxEmployes = [];

// Construire tableau principal
$html = "<h2 style='text-align:center;'>Rapport global des déplacements</h2>";
$html .= "<table border='1' cellspacing='0' cellpadding='6' width='100%'>
            <tr style='background:#ff6600; color:white;'>
              <th>Employé</th><th>Destination</th><th>Montant</th><th>Date</th>
            </tr>";

while($d = $deplacements->fetch_assoc()) {
    $employe = $d['nom']." ".$d['prenom'];
    $montant = (float)$d['montant'];
    $totalGeneral += $montant;

    if (!isset($totauxEmployes[$employe])) {
        $totauxEmployes[$employe] = 0;
    }
    $totauxEmployes[$employe] += $montant;

    $html .= "<tr>
                <td>".$employe."</td>
                <td>".$d['destination']."</td>
                <td>".number_format($montant,0,',',' ')." FCFA</td>
                <td>".$d['date_travail']."</td>
              </tr>";
}
$html .= "</table><br>";

// Ajouter synthèse
$html .= "<h3>Synthèse des montants</h3>";
$html .= "<table border='1' cellspacing='0' cellpadding='6' width='60%'>
            <tr style='background:#444; color:white;'>
              <th>Employé</th><th>Total</th>
            </tr>";
foreach ($totauxEmployes as $employe => $total) {
    $html .= "<tr>
                <td>".$employe."</td>
                <td>".number_format($total,0,',',' ')." FCFA</td>
              </tr>";
}
$html .= "<tr style='font-weight:bold;background:#eee;'>
            <td>Total général</td>
            <td>".number_format($totalGeneral,0,',',' ')." FCFA</td>
          </tr>";
$html .= "</table>";

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("rapport_deplacements.pdf", ["Attachment" => true]);
?>