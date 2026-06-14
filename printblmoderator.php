<?php
session_start();
include("config.php");
require_once __DIR__ . '/vendor/autoload.php';

$bdd = $GLOBALS['bdd'];
ob_start();

// Sanitize GET parameters
$tid = filter_input(INPUT_GET, 'tid', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$dlm = filter_input(INPUT_GET, 'dlm', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

if (!$tid || !$dlm) {
    die("Invalid request parameters.");
}

// Validate numeric order IDs
$ids = array_filter(explode(",", $tid), 'is_numeric');
if (empty($ids)) {
    die("No valid order IDs provided.");
}
$tid_safe = implode(",", $ids);

// Check if BL already exists
$query = $bdd->prepare("SELECT code, dateadd FROM bls WHERE dlm = :dlm AND cmds = :tid");
$query->execute(['dlm' => $dlm, 'tid' => $tid]);
$row = $query->fetch();

if (!$row) {
    $date = date('d/m/Y');
    $bl = 'BL-' . date('dmY') . '-' . date('His');

    // Insert new BL record
    $insert = $bdd->prepare("INSERT INTO bls (dlm, client, code, cmds, done, dateadd, trash) 
                             VALUES (:dlm, '0', :code, :cmds, 'off', :dateadd, '1')");
    $insert->execute([
        'dlm' => $dlm,
        'code' => $bl,
        'cmds' => $tid,
        'dateadd' => time()
    ]);

    // Update commands state
    $update = $bdd->prepare("UPDATE commands SET state = 'Prêt pour expédition', dlm = :dlm 
                             WHERE id IN (" . $tid_safe . ") AND state != 'Livré'");
    $update->execute(['dlm' => $dlm]);
} else {
    $bl = $row['code'];
    $date = date('d/m/Y', $row['dateadd']);
}

// Fetch user (delivery manager) details
$query = $bdd->prepare("SELECT fullname FROM users WHERE id = :dlm AND type = 'dlm'");
$query->execute(['dlm' => $dlm]);
$user = $query->fetch();
if (!$user) {
    die("Delivery manager not found.");
}

// Fetch settings
$settings = $GLOBALS['settings'] ?? $bdd->query("SELECT * FROM settings LIMIT 1")->fetch(PDO::FETCH_ASSOC) ?: [];
$currency = $settings['currency'] ?? 'DH';

// Start HTML content for PDF
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <style>
        @page { margin: 25px; }
        body { font-family: 'Arial', sans-serif; font-size: 12px; }
        table { border-collapse: collapse; width: 100%; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: center; }
        th { background-color: #f2f2f2; font-weight: bold; }
        .header-table td { border: none; }
        .title { text-align: center; font-size: 18px; font-weight: bold; margin-top: 20px; }
    </style>
</head>
<body>
<div style="padding: 20px; border: 2px solid #000;">
    <table class="header-table">
        <tr>
         <td style="width:50%; text-align:left; vertical-align:middle;">
            <b>Orizone Express</b><br>
            ....... , CasaBlanca<br>
            Phone: +123456789
        </td>
        <td style="width:50%; text-align:right;">
            <?php
            $logo = "images/logo.png";
            if (!empty($settings['logo'])) {
                $logo = "uploads/" . $settings['logo'];
            }
            ?>
            <img src="<?php echo $logo; ?>" width="200">
        </td>
        </tr>
    </table>

    <h1 class="title">Détails des Commandes</h1>

    <table>
        <tr>
            <th>N°</th>
            <th>Code d'envoi</th>
            <th>Expéditeur</th>
            <th>Client</th>
            <th>Produit</th>
            <th>Adresse</th>
            <th>Ville</th>
            <th>CRBT</th>
            <th>État</th>
        </tr>
        <?php
        $j = 1;
        $query = $bdd->query("SELECT client, code, fullname, phone, address, city, price, product, qty 
                              FROM commands WHERE id IN ($tid_safe)");
        while ($fd = $query->fetch()) {
            $expQuery = $bdd->prepare("SELECT store, phone FROM users WHERE id = :client");
            $expQuery->execute(['client' => $fd['client']]);
            $exp = $expQuery->fetch();
            ?>
            <tr>
                <td><?= $j ?></td>
                <td><?= htmlspecialchars($fd['code']) ?></td>
                <td><?= htmlspecialchars($exp['store'] ?? 'N/A') ?><br><?= htmlspecialchars($exp['phone'] ?? '') ?></td>
                <td><?= htmlspecialchars($fd['fullname']) ?><br><?= htmlspecialchars($fd['phone']) ?></td>
                <td><?= htmlspecialchars($fd['product']) ?></td>
                <td><?= htmlspecialchars($fd['address']) ?></td>
                <td><?= htmlspecialchars($fd['city']) ?></td>
                <td><?= htmlspecialchars($fd['price']) . " " . htmlspecialchars($currency) ?></td>
                <td>En attente</td>
            </tr>
            <?php
            $j++;
        }
        ?>
    </table>

    <p style="margin-top:20px; text-align:center; font-size:12px;">
        Merci de vérifier votre commande avant signature.<br>
        <b>Signature du Livreur:</b> ___________________
    </p>
</div>
</body>
</html>
<?php
$content = ob_get_clean();

// Generate PDF with better formatting
try {
    $mpdf = new \Mpdf\Mpdf(['format' => 'A4']);
    $mpdf->WriteHTML($content);
    $mpdf->setFooter("TRANSPORT DES MARCHANDISES POUR LE COMPTE D'AUTRUI, PATENTE N°:49603489");
    $mpdf->Output("BL-" . $bl . ".pdf", \Mpdf\Output\Destination::INLINE);
} catch (\Mpdf\MpdfException $e) {
    echo "PDF generation error: " . $e->getMessage();
}
?>
