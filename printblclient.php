<?php
session_start();
include("config.php");
require_once __DIR__ . '/vendor/autoload.php';

$bdd = $GLOBALS['bdd'];

try {
    ob_start();

    // Validate and sanitize input
    $clientId = isset($_SESSION['id']) ? (int)$_SESSION['id'] : 0;
    $clientFullname = isset($_SESSION['fullname']) ? htmlspecialchars($_SESSION['fullname']) : '';

    // If specific client is requested
    if (!empty($_GET['client']) && $_GET['client'] !== "0") {
        $stmt = $bdd->prepare("SELECT id, fullname FROM users WHERE id = :client AND type = 'client'");
        $stmt->bindValue(':client', $_GET['client']);
        $stmt->execute();
        if ($row = $stmt->fetch()) {
            $clientId = (int)$row['id'];
            $clientFullname = htmlspecialchars($row['fullname']);
        }
    }

    // Validate transaction IDs
    if (empty($_GET['tid'])) {
        throw new Exception('No transaction IDs provided');
    }

    $ids = array_map('intval', explode(',', $_GET['tid']));
    $idsString = implode(',', $ids); // Safe for SQL as all values are integers

    // Check if BL exists
    $stmt = $bdd->prepare("SELECT code, dateadd FROM bls WHERE client = :client AND cmds = :cmds");
    $stmt->bindValue(':client', $clientId);
    $stmt->bindValue(':cmds', $_GET['tid']);
    $stmt->execute();

    if ($stmt->rowCount() == 0) {
        // Create new BL
        $date = date('d/m/Y');
        $bl = 'BL-' . date('dmY') . '-' . date('His');

        $stmt = $bdd->prepare("INSERT INTO bls (id, dlm, subdlm, client, code, cmds, done, dateadd, trash) 
                              VALUES ('0', '0', '0', :client, :code, :cmds, 'off', :dateadd, '1')");
        $stmt->bindValue(':client', $clientId);
        $stmt->bindValue(':code', $bl);
        $stmt->bindValue(':cmds', $_GET['tid']);
        $stmt->bindValue(':dateadd', time());
        $stmt->execute();
    } else {
        $row = $stmt->fetch();
        $bl = $row['code'];
        $date = date('d/m/Y', $row['dateadd']);
    }

    // Start HTML content
    ?>
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="utf-8">
        <style>
            @page { margin: 25px; }
            body { font-family: 'Arial'; }
            table { width: 100%; border-collapse: collapse; }
            th, td { padding: 4px; border: 1px solid #000000; }
            .document-container { padding: 20px; border: 2px solid #000000; }
            .header-logo { width: 200px; }
            .bl-title { margin: 40px 0 20px; font-size: 24px; text-align: center; }
            .data-table { font-size: 12px; text-align: center; }
        </style>
    </head>
    <body>
    <div class="document-container">
        <table>
            <tr>
                <td style="width: 50%; border: none;">
                    <?php
                    $logo = "images/Logo.png";
                    if (!empty($settings['logo'])) {
                        $logo = "uploads/" . htmlspecialchars($settings['logo']);
                    }
                    ?>
                    <img src="<?php echo $logo; ?>" class="header-logo" alt="Logo">
                </td>
                <td style="width: 50%; font-weight: bold; border: none;">
                    <p>Client: <?php echo $clientFullname; ?></p>
                    <p>Nb. commandes: <?php echo count($ids) - 1; ?></p>
                    <p>Date: <?php echo $date; ?></p>
                </td>
            </tr>
        </table>

        <h1 class="bl-title"><?php echo htmlspecialchars($bl); ?></h1>

        <table class="data-table">
            <tr>
                <th style="width: 35px;">N°</th>
                <th style="width: 180px;">Code d'envoi</th>
                <th>Client</th>
                <th>Adresse</th>
                <th>Ville</th>
                <th style="width: 60px;">CRBT</th>
            </tr>
            <?php
            $stmt = $bdd->prepare("SELECT code, fullname, phone, address, city, price 
                                     FROM commands WHERE id IN ($idsString)");
            $stmt->execute();
            $i = 1;
            while ($fd = $stmt->fetch()) {
                ?>
                <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php echo htmlspecialchars($fd['code']); ?></td>
                    <td>
                        <?php
                        echo htmlspecialchars($fd['fullname']) . "<br />" .
                            htmlspecialchars($fd['phone']);
                        ?>
                    </td>
                    <td><?php echo htmlspecialchars($fd['address']); ?></td>
                    <td><?php echo htmlspecialchars($fd['city']); ?></td>
                    <td>
                        <?php
                        echo htmlspecialchars($fd['price']) . " " .
                            htmlspecialchars($settings['currency']);
                        ?>
                    </td>
                </tr>
                <?php
                $i++;
            }
            ?>
        </table>
    </div>
    </body>
    </html>
    <?php
    $content = ob_get_clean();

    // Debug: Check if content is empty
    if (empty($content)) {
        error_log('Content is empty /////');
    } else {
        error_log('Content is NOT empty /////');
    }

    // Generate PDF
    $mpdf = new Mpdf\Mpdf(['autoScriptToLang' => true, 'autoLangToFont' => true]);
    $mpdf->WriteHTML($content);
    $mpdf->Output($bl . '.pdf', 'D');

} catch (Exception $e) {
    error_log("Error generating PDF: " . $e->getMessage());
    // Handle error appropriately - maybe show user-friendly message
    echo "An error occurred while generating the PDF. Please try again.";
}
?>