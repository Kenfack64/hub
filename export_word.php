<?php
require 'vendor/autoload.php';
include("includes/auth.php");
include("includes/db.php");

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;

$deplacements = $conn->query("SELECT d.*, e.nom, e.prenom 
                              FROM deplacements d 
                              JOIN employes e ON d.employe_id=e.id 
                              ORDER BY e.nom, d.date_travail DESC");

$phpWord = new PhpWord();
$section = $phpWord->addSection();
$section->addTitle("Rapport global des déplacements", 1);

// Table principale
$tableStyle = ['borderSize' => 6, 'borderColor' => '999999'];
$phpWord->addTableStyle('RapportTable', $tableStyle);
$table = $section->addTable('RapportTable');

$table->addRow();
$table->addCell(3000)->addText("Employé");
$table->addCell(3000)->addText("Destination");
$table->addCell(2000)->addText("Montant");
$table->addCell(2000)->addText("Date");

// Variables synthèse
$totalGeneral = 0;
$totauxEmployes = [];

while($d = $deplacements->fetch_assoc()) {
    $employe = $d['nom']." ".$d['prenom'];
    $montant = (float)$d['montant'];
    $totalGeneral += $montant;

    if (!isset($totauxEmployes[$employe])) {
        $totauxEmployes[$employe] = 0;
    }
    $totauxEmployes[$employe] += $montant;

    $table->addRow();
    $table->addCell(3000)->addText($employe);
    $table->addCell(3000)->addText($d['destination']);
    $table->addCell(2000)->addText(number_format($montant,0,',',' ')." FCFA");
    $table->addCell(2000)->addText($d['date_travail']);
}

// Ajouter synthèse
$section->addTextBreak(2);
$section->addTitle("Synthèse des montants", 2);

$table2 = $section->addTable('RapportTable');
$table2->addRow();
$table2->addCell(4000)->addText("Employé");
$table2->addCell(3000)->addText("Total");

foreach ($totauxEmployes as $employe => $total) {
    $table2->addRow();
    $table2->addCell(4000)->addText($employe);
    $table2->addCell(3000)->addText(number_format($total,0,',',' ')." FCFA");
}

$table2->addRow();
$table2->addCell(4000)->addText("Total général", ['bold'=>true]);
$table2->addCell(3000)->addText(number_format($totalGeneral,0,',',' ')." FCFA", ['bold'=>true]);

// Téléchargement
header("Content-Description: File Transfer");
header('Content-Disposition: attachment; filename="rapport_deplacements.docx"');
header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');

$objWriter = IOFactory::createWriter($phpWord, 'Word2007');
$objWriter->save("php://output");
exit;
?>