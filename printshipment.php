<?php
session_start();
include("config.php");
require_once __DIR__ . '/vendor/autoload.php';

ob_start();
$back = $bdd->query("SELECT fullname,phone FROM users WHERE id='" . $_GET['dlm'] . "'");
$dlm = $back->fetch();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <style>
        @page {
            margin: 30px;
        }
        body {
            font-family: 'Arial', sans-serif;
            font-size: 14px;
            line-height: 1.6;
            color: #000;
        }
        .container {
            padding: 20px;
            border: 2px solid #000;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo {
            width: 180px;
        }
        .title {
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            margin-top: 20px;
        }
        .section-title {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            margin: 20px 0;
            background: #f2f2f2;
            padding: 5px;
            border-radius: 5px;
        }
        .details p {
            margin: 5px 0;
        }
        .details strong {
            display: inline-block;
            width: 200px;
        }
        .separator {
            border-bottom: 1px dashed #000;
            margin: 15px 0;
        }
        .footer {
            text-align: center;
            margin-top: 50px;
        }
        .signature {
            text-align: right;
            font-size: 16px;
            font-weight: bold;
            margin-top: 50px;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div>
                <?php
                $logo = "images/logo.png";
                if ($settings['logo'] != "") {
                    $logo = "uploads/" . $settings['logo'];
                }
                ?>
                <img src="<?php echo $logo; ?>" class="logo">
            </div>
            <div></div> <!-- Placeholder for future elements -->
        </div>

        <!-- Document Title -->
        <h1 class="title">Bon d'Envoi N°: <?php echo date("dmY"); ?></h1>
        <p><strong>Date:</strong> <?php echo date("d/m/Y"); ?></p>

        <!-- Expéditeur Section -->
        <h2 class="section-title">EXPÉDITEUR</h2>
        <div class="details">
            <p><strong>Portable</strong>: 07 08 71 00 00</p>
            <p><strong>Fixe</strong>: 05 29 10 40 87</p>
            <p><strong>Ville</strong>: Safi</p>
            <p><strong>Nombre de Colis</strong>: <?php echo count(explode(",", $_GET['tid'])) - 1; ?></p>
            <p><strong>Email</strong>: benjermoungroup@gmail.com</p>
        </div>

        <div class="separator"></div>

        <!-- Destinataire Section -->
        <h2 class="section-title">DESTINATAIRE</h2>
        <div class="details">
            <p><strong>Nom</strong>: <?php echo $dlm['fullname']; ?></p>
            <p><strong>Téléphone</strong>: <?php echo $dlm['phone']; ?></p>
        </div>

        <!-- Signature -->
        <div class="signature">CEO & CO-FOUNDER</div>
        <div class="footer">
            <p><strong>BENJERMOUN GROUP</strong></p>
            <p>Hub Principal Safi</p>
        </div>
    </div>
</body>
</html>
<?php
$content = ob_get_clean();
$mpdf = new \Mpdf\Mpdf();
$mpdf->autoScriptToLang = true;
$mpdf->autoLangToFont = true;
$mpdf->WriteHTML($content);
$mpdf->Output('ENVOI-' . date("dmY") . '.pdf', 'D');
?>
