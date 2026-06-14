<?php
session_start();
include("config.php");
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/classes/phpqrcode/qrlib.php';

$bdd = $GLOBALS['bdd'];
if($_GET['tid'] != "") {
    // Create an A4 page to fit 4 tickets
    $mpdf = new \Mpdf\Mpdf([
        'mode' => 'utf-8',
        'format' => 'A4',
        'margin_left' => 10,
        'margin_right' => 10,
        'margin_top' => 10,
        'margin_bottom' => 10
    ]);
    $mpdf->autoScriptToLang = true;
    $mpdf->autoLangToFont = true;
    
    // Get all requested tickets
    $back = $bdd->query("SELECT * FROM commands WHERE id IN(" . $_GET['tid'] . ")");
    $ticketsOnPage = 0;
    $html = '';
    
    // Start the HTML document
    $html .= '<!DOCTYPE html>
    <html lang="zxx">
        <head>
            <meta charset="utf-8">
            <style>
                @page {
                    margin: 10px;
                }
                .ticket-container {
                    float: left;
                    width: 48%;
                    margin: 1%;
                    height: 48%;
                }
                .page-break {
                    page-break-after: always;
                    clear: both;
                }
            </style>
        </head>
        <body>';
    
    while($row = $back->fetch()) {
        // Check if we need to start a new page
        if ($ticketsOnPage == 4) {
            $html .= '<div class="page-break"></div>';
            $ticketsOnPage = 0;
        }
        
        // Generate ticket HTML
        $ticketHtml = '<div class="ticket-container">';
        
        // Header with logo
        $ticketHtml .= '<div style="border:2px solid #242424;border-bottom:0px;">
            <table style="width:100%;height:40px;">
                <tr>
            
                    <td style="width:50%;padding:5px 10px;font-family:\'Arial\';font-size:16px;font-weight:bold;text-align:center;">';
        
        if($settings['logo'] != "") {
            $ticketHtml .= '<img src="uploads/' . $settings['logo'] . '" height="30px" />';
        }
            
        $ticketHtml .= '</td>
                </tr>
            </table>
        </div>';
        
        // Customer info and QR code
        $ticketHtml .= '<div style="border:2px solid #242424;border-bottom:0px;">
            <table style="border-spacing:0px;border-collapse:collapse;">
                <tr>
                    <td style="width:70%;padding:10px;font-family:\'Arial\';font-size:10px;border-right:2px solid #242424;">
                        <div style="padding:5px;font-family:\'Arial\';font-size:10px;">
                            <b>Nom complet:</b> ' . $row['fullname'] . '
                            <br />
                            <b>Téléphone:</b> ' . $row['phone'] . '
                            <br />
                            <b>Adresse:</b> ' . substr($row['address'], 0, 100) . '
                            <br />
                            <b>Ville:</b> ' . $row['city'] . '
                            <br />
                            <b>Date d\'envoi</b>: ' . date("d/m/Y") . '*
                            <table style="margin-top:10px;font-family:\'Arial\';font-size:11px;border-spacing:0px;border-collapse:collapse;">
                                <tr>
                                    <td style="width:16px;height:16px;text-align:center;border:1px solid #242424;">' . ($row['openpackage'] == "1" ? "&#10003;" : "") . '</td>
                                    <td style="padding:0px 20px 0px 5px;">Ouvrir le colis</td>
                                    <td style="width:16px;height:16px;text-align:center;border:1px solid #242424;">' . ($row['echange'] == "1" ? "&#10003;" : "") . '</td>
                                    <td style="padding:0px 0px 0px 5px;">Change</td>
                                </tr>
                            </table>
                        </div>
                    </td>
                    <td style="width:30%;paddin-top:10px;font-family:\'Arial\';font-size:9px;text-align:center;">';
        
        // Generate QR code
        $text = $row['code'];
        $folder = "images/";
        $file_name = $row['code'] . ".png";
        $file_name = $folder . $file_name;
        QRcode::png($text, $file_name);
        $ticketHtml .= '<img src="' . $file_name . '" width="100" height="100">';
        
        $ticketHtml .= '</td>
                </tr>
            </table>
        </div>';
        
        // Product section with delivery method 
        $ticketHtml .= '<div style="border:2px solid #242424;border-bottom:0px;">
            <div style="padding:5px;font-family:\'Arial\';font-size:9px;">
                <strong>Produit:</strong>
                <br />';
        
        if(preg_match("#^[0-9]+(,[0-9]+)*$#", $row['product'])) {
            $products = explode(",", $row['product']);
            $qtys = explode(",", $row['qty']);
            for($i = 0; $i < count($products); $i++) {
                $back1 = $bdd->query("SELECT * FROM stocks WHERE id='" . $products[$i] . "'");
                $row1 = $back1->fetch();
                $ticketHtml .= $row1['title'] . " - " . $row1['ref'] . " x " . $qtys[$i] . " (Stock)<br />";
            }
        } else {
            $ticketHtml .= $row['product'] != "null" ? $row['product'] : "";
        }
        
        // Delivery method
        if (!empty($row['deliverymethod'])) {
            // Determine delivery method and set color
            $deliveryColor = "#04c721"; // Default gray for normal
            $deliveryText = "Normal";
            
            if (strtolower($row['deliverymethod']) == "urgent") {
                $deliveryColor = "#FF0000"; // Red for urgent
                $deliveryText = "URGENT";
            } else if (strtolower($row['deliverymethod']) == "same_day" || strtolower($row['deliverymethod']) == "same_day") {
                $deliveryColor = "#FFCC00"; // Yellow for same day
                $deliveryText = "Même jour";
            } else {
                $deliveryText = $row['deliverymethod'];
            }
            
            $ticketHtml .= '<div style="margin-top: 5px; background-color: ' . $deliveryColor . '; color: #000000; font-family:\'Arial\'; font-size:14px; padding: 5px 10px; height: 20px; display: flex; align-items: center;">
                <strong>Méthode:</strong>
                <span style="font-weight: bold; margin-left: 5px;">' . $deliveryText . '</span>
            </div>';
        }
        
        $ticketHtml .= '</div>
        </div>';
        
        // Price section
        $ticketHtml .= '<div style="border:2px solid #242424;border-bottom:0px;">
            <div style="padding:5px;font-family:\'Arial\';font-size:14px;font-weight:bold;text-align:center;">
                CRBT: ' . $row['price'] . ' ' . $settings['currency'] . '
            </div>
        </div>';
        
        // Store info section
        $ticketHtml .= '<div style="padding:5px;font-family:\'Arial\';font-size:9px;text-align:center;border:2px solid #242424;border-bottom:0px;">';
        
        $back1 = $bdd->query("SELECT store,phone FROM users WHERE type='client' AND id='" . $row['client'] . "'");
        $row1 = $back1->fetch();
        
        $ticketHtml .= '<b>' . $row1['store'] . ', plus d\'information sur : ' . $row1['phone'] . '</b>
        </div>';
        
        // Barcode section
        $ticketHtml .= '<div style="font-family:\'Arial\';font-size:10px;text-align:center;border:2px solid #242424;">';
        
        $code = "NOCODEBAR";
        if($row['code'] != "") {
            $code = $row['code'];
        }
        $generator = new \Picqer\Barcode\BarcodeGeneratorJPG();
        $ticketHtml .= '<img src="data:image/jpeg;base64,' . base64_encode($generator->getBarcode($code, $generator::TYPE_CODE_128)) . '" style="width:190px;height:30px;margin:5px auto;"><br />';
        $ticketHtml .= $code;
        
        $ticketHtml .= '</div>';
        $ticketHtml .= '</div>'; // Close ticket container
        
        // Add the ticket to the page
        $html .= $ticketHtml;
        $ticketsOnPage++;
    }
    
    // Close the HTML document
    $html .= '</body></html>';
    
    // Write the HTML to the PDF
    $mpdf->WriteHTML($html);
    $mpdf->Output(date("d-m-Y") . '-TICKETS.pdf', 'D');
}