<?php
require_once __DIR__ . '/vendor/autoload.php'; // Ensure you include mPDF autoloader

// Start output buffering
ob_start();

// Include your configuration file
include('config.php');

$bdd = $GLOBALS['bdd'];

// Generate HTML content
?>
<html>
    <head>
        <meta charset='UTF-8'>
        <style>
            table {
                width: 100%;
                border-collapse: collapse;
            }
            th, td {
                border: 1px solid #000;
                padding: 8px;
                text-align: center;
            }
            th {
                background-color: #39add1;
                font-weight: bold;
            }
            .text {
                mso-number-format: "\@"; /* Force text format */
            }
        </style>
    </head>
    <body>
    <table cellpadding="0" cellspacing="0" border="1">
        <tr align="center" valign="top">
            <th>Destinataire</th>
            <th>Telephone</th>
            <th>Ville</th>
            <th>Adresse</th>
            <th>Produit</th>
            <th>Qté</th>
            <th>Prix</th>
            <th>Code</th>
            <th>Change</th>
            <th>Ouvrir colis</th>
            <th>Note</th>
        </tr>
        <?php
        $ids = "";
        if (isset($_GET['tid'])) {
            if (sanitize_vars($_GET['tid']) != "") {
                $ids = " AND id IN(" . sanitize_vars($_GET['tid']) . ")";
            }
        }
        $req = "SELECT * FROM commands WHERE trash='1'" . $ids;
        $back = $bdd->query($req);
        while ($row = $back->fetch()) {
            ?>
            <tr align="center" valign="top">
                <td><?php echo $row['fullname']; ?></td>
                <td class="text"><?php echo $row['phone']; ?></td>
                <td><?php echo $row['city']; ?></td>
                <td><?php echo $row['address']; ?></td>
                <td>
                    <?php
                    $product = "";
                    $qty = "";
                    if (!empty($row['product']) && !empty($row['qty'])) {
                        $qtys = explode(",", $row['qty']);
                        if (preg_match("#^[0-9]+(,[0-9]+)*$#", $row['product'])) {
                            $i = 0;
                            $back1 = $bdd->query("SELECT title FROM stocks WHERE id IN(" . $row['product'] . ") ORDER BY FIELD(id," . $row['product'] . ")");
                            while ($row1 = $back1->fetch()) {
                                $product .= ";" . $row1['title'];
                                $qty .= ";" . $qtys[$i];
                                $i++;
                            }
                        } else {
                            $products = explode(",", $row['product']);
                            for ($i = 0; $i < count($products); $i++) {
                                $product .= ";" . $products[$i];
                                $qty .= ";" . $qtys[$i];
                            }
                        }
                    }
                    echo substr($product, 1);
                    ?>
                </td>
                <td><?php echo substr($qty, 1); ?></td>
                <td><?php echo $row['price']; ?></td>
                <td><?php echo $row['code']; ?></td>
                <td><?php echo ($row['change'] == "1") ? "Oui" : "Non"; ?></td>
                <td><?php echo ($row['openpackage'] == "1") ? "Oui" : "Non"; ?></td>
                <td><?php echo $row['note']; ?></td>
            </tr>
        <?php
        }
        ?>
    </table>
    </body>
</html>

<?php
// Get the HTML content
$html = ob_get_clean();

// Clean the HTML content to remove invalid UTF-8 characters
$html = encodeToUtf8($html);

// Create an instance of mPDF
$mpdf = new \Mpdf\Mpdf([ 
    'mode' => 'utf-8',  // Set mode to UTF-8
    'format' => 'A4',   // Set the PDF format
    'default_font' => 'dejavusans',  // Use a font that supports UTF-8
]);

// Write the HTML content to the PDF
$mpdf->WriteHTML($html);

// Output the PDF as a downloadable file
$mpdf->Output('Colis-' . date('d-m-Y') . '.pdf', 'D');

// Helper functions
function encodeToUtf8($string) {
    return mb_convert_encoding($string, "UTF-8", mb_detect_encoding($string, "UTF-8, ISO-8859-1, ISO-8859-15", true));
}

function sanitize_vars($var) {
    if (preg_match("#script|select|update|delete|concat|create|table|union|length|show_table|mysql_list_tables|mysql_list_fields|mysql_list_dbs#i", $var)) {
        $var = "";
    }
    return htmlspecialchars(addslashes(trim($var)));
}
?>
