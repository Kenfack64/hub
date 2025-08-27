<?php
echo "<h2>Vérification de l'installation</h2>";

$extensions = ["gd", "zip", "mbstring", "mysqli"];
foreach ($extensions as $ext) {
    echo extension_loaded($ext)
        ? "<p style='color:green;'>✔ Extension $ext activée</p>"
        : "<p style='color:red;'>❌ Extension $ext manquante</p>";
}

echo "<hr>";

require __DIR__ . '/vendor/autoload.php';

echo class_exists(\Dompdf\Dompdf::class)
    ? "<p style='color:green;'>✔ Dompdf installé</p>"
    : "<p style='color:red;'>❌ Dompdf non trouvé</p>";

echo class_exists(\PhpOffice\PhpWord\PhpWord::class)
    ? "<p style='color:green;'>✔ PhpWord installé</p>"
    : "<p style='color:red;'>❌ PhpWord non trouvé</p>";