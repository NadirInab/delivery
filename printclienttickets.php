<?php

session_start();
include("config.php");

$bdd = $GLOBALS['bdd'];
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/classes/phpqrcode/qrlib.php';

ob_start();
?>
<!DOCTYPE html>
<html lang="zxx">
	<head>
		<meta charset="utf-8">
		<style>
			@page {
				margin:15px;
			
        }
        	.page-break {
            page-break-after: always;
			}
		</style>
	</head>
	<body>
		<div>
			<?php
			if($_GET['tid'] != "" AND $_GET['model'] != ""){
				$back = $bdd->query("SELECT * FROM commands WHERE id IN(".$_GET['tid'].")");
				while($row = $back->fetch()){
					if($_GET['model'] == 1){
						?>
                        <div style="page-break-inside: avoid; width: 355px; height: auto; margin: 0 10px 20px; border: 2px solid #242424; padding: 15px; background-color: #f8f8f8; border-radius: 8px; box-sizing: border-box;">
            <!-- Header Section -->
           <div style="height: 100px; border-bottom: 2px solid #242424;">
    <table style="width: 100%; height: 100px;">
        <tr>
            <td style="padding: 5px 10px; font-family: 'Arial'; text-align: center;">
                <?php if ($settings['logo'] != ""): ?>
                    <img src="uploads/<?php echo $settings['logo']; ?>" height="60px"/>
                <?php else: ?>
                    <h1 style="font-size: 40px; font-weight: bold;"><?php echo $settings['appname']; ?></h1>
                <?php endif; ?>
            </td>
        </tr>
    </table>
</div>

            <!-- Client Information Section -->
            <table style="width: 100%; border-spacing: 0; border-collapse: collapse;">
                <tr>
                    <td style="width: 65%; padding: 10px; font-family: 'Arial', sans-serif; font-size: 12px; border-right: 2px solid #242424; border-bottom: 2px solid #242424;">
                        <p style="margin: 0; padding: 0; font-weight: bold;"><?php echo $row['code']; ?></p>
                        <p style="margin: 0; padding: 0;"><?php echo $row['fullname']; ?></p>
                        <p style="margin: 0; padding: 0;"><?php echo $row['phone']; ?></p>
                        <p style="margin: 0; padding: 0;"><?php echo substr($row['address'], 0, 100); ?></p>
                        <p style="margin: 0; padding: 0; font-weight: bold;"><?php echo $row['city']; ?></p>
                        <p style="margin: 0; padding: 0;"><b>Date d'envoi:</b> <?php echo date("d/m/Y"); ?></p>

                        <!-- Checkbox Section -->
                        <table style="margin-top: 10px; font-family: 'Arial', sans-serif; font-size: 12px; border-spacing: 0; border-collapse: collapse;">
                            <tr>
                                <td style="width: 16px; height: 16px; text-align: center; border: 1px solid #242424; background-color: #f9f9f9;">
                                    <?php echo ($row['openpackage'] == "1") ? "&#10003;" : ""; ?>
                                </td>
                                <td style="padding: 0 20px 0 5px;">Ouvrir le colis</td>
                                <td style="width: 16px; height: 16px; text-align: center; border: 1px solid #242424; background-color: #f9f9f9;">
                                    <?php echo ($row['echange'] == "1") ? "&#10003;" : ""; ?>
                                </td>
                                <td style="padding: 0 0 0 5px;">Change</td>
                            </tr>
                        </table>
                    </td>

                    <!-- QR Code Section -->
                    <td style="width: 35%; padding-top: 10px; font-family: 'Arial', sans-serif; font-size: 12px; text-align: center; border-bottom: 2px solid #242424;">
                        <?php
                        
                        generateQRCode($row['code'], 120, 120) ;
                        // $text = $row['code'];
                        // $folder = "images/";
                        // if (!is_dir($folder)) {
                        //     mkdir($folder, 0755, true);
                        // }
                        // $file_name = $folder . $row['code'] . ".png";
                        // QRcode::png($text, $file_name);
                        // echo "<img src='" . $file_name . "' width='120' height='120'>";
                        ?>
                    </td>
                </tr>
            </table>

            <!-- Product and Pricing Section -->
            <table style="width: 100%; border-spacing: 0; border-collapse: collapse;">
                <tr valign="top">
                    <!-- Product Details -->
                    <td style="width: 50%; padding: 10px; font-family: 'Arial', sans-serif; font-size: 12px; border-right: 2px solid #242424;" valign="top">
                        <table style="width: 100%; font-family: 'Arial', sans-serif; font-size: 12px; border-spacing: 0; border-collapse: collapse;">
                            <tr>
                                <td style="height: 30px; padding: 0 3px; font-weight: bold; text-align: center; border: 1px solid #242424; background-color: #f9f9f9;">Produit</td>
                                <td style="width: 30px; height: 30px; padding: 0 3px; font-weight: bold; text-align: center; border: 1px solid #242424; background-color: #f9f9f9;">Qté</td>
                            </tr>
                            <tr>
                                <td style="height: 30px; padding: 0 3px; border: 1px solid #242424;">
                                    <?php
                                    $products = explode(",", $row['product']);
                                    if (preg_match("#^[0-9]+(,[0-9]+)*$#", $row['product'])) {
                                        $qtys = explode(",", $row['qty']);
                                        for ($i = 0; $i < count($products); $i++) {
                                            $back1 = $bdd->query("SELECT * FROM stocks WHERE id='" . $products[$i] . "'");
                                            $row1 = $back1->fetch();
                                            echo $row1['title'] . "<br />";
                                        }
                                    } else {
                                        echo $row['product'];
                                    }
                                    ?>
                                </td>
                                <td style="height: 30px; padding: 0 3px; border: 1px solid #242424;">
                                    <?php
                                    if (preg_match("#^[0-9]+(,[0-9]+)*$#", $row['product'])) {
                                        $qtys = explode(",", $row['qty']);
                                        for ($i = 0; $i < count($products); $i++) {
                                            echo $qtys[$i] . "<br />";
                                        }
                                    }
                                    ?>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2" style="padding-top: 10px; font-size: 14px; font-weight: bold; text-align: right;">CRBT: <?php echo $row['price']; ?>DH</td>
                            </tr>
                        </table>
                    </td>

                    <!-- Additional Info Section -->
                    <td style="width: 50%; padding: 10px;">
                        <table style="width: 100%; font-family: 'Arial', sans-serif; font-size: 12px; border-spacing: 0; border-collapse: collapse;">
                            <tr>
                                <td style="height: 30px; padding: 0 3px; font-weight: bold; text-align: center; border: 1px solid #242424; background-color: #f9f9f9;">PR</td>
                                <td style="height: 30px; padding: 0 3px; font-weight: bold; text-align: center; border: 1px solid #242424; background-color: #f9f9f9;">IN</td>
                                <td style="height: 30px; padding: 0 3px; font-weight: bold; text-align: center; border: 1px solid #242424; background-color: #f9f9f9;">RP</td>
                                <td style="height: 30px; padding: 0 3px; font-weight: bold; text-align: center; border: 1px solid #242424; background-color: #f9f9f9;">AN</td>
                                <td style="height: 30px; padding: 0 3px; font-weight: bold; text-align: center; border: 1px solid #242424; background-color: #f9f9f9;">RF</td>
                            </tr>
                            <tr>
                                <td style="height: 30px; padding: 0 3px; border: 1px solid #242424;"></td>
                                <td style="height: 30px; padding: 0 3px; border: 1px solid #242424;"></td>
                                <td style="height: 30px; padding: 0 3px; border: 1px solid #242424;"></td>
                                <td style="height: 30px; padding: 0 3px; border: 1px solid #242424;"></td>
                                <td style="height: 30px; padding: 0 3px; border: 1px solid #242424;"></td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
<?php
    
    $deliveryColor = "#04c721"; 
    $deliveryText = "Normal";
    
    if (!empty($row['deliverymethod'])) {
        if (strtolower($row['deliverymethod']) == "urgent") {
            $deliveryColor = "#FF0000"; 
            $deliveryText = "URGENT";
        } else if (strtolower($row['deliverymethod']) == "same_day" || strtolower($row['deliverymethod']) == "same_day") {
            $deliveryColor = "#FFCC00"; 
            $deliveryText = "Même jour";
        } else {
            $deliveryText = $row['deliverymethod'];
        }
    }
    ?>
            <!-- Footer Section -->
            <div style="background-color: <?php echo $deliveryColor; ?>; margin-bottom: 10px; padding: 20px 0; font-family: 'Arial', sans-serif; text-align: center; border: 2px solid #242424;">
                 <?php echo $deliveryText; ?>
            </div>
        </div>

                        <?php
					}
					elseif($_GET['model'] == 2){
						?>
    <div style="page-break-inside: avoid; width: 100%; margin-bottom: 20px; border: 2px solid #242424; border-radius: 8px; overflow: hidden;">
        
     <div style="height: 100px; border-bottom: 2px solid #242424;">
    <table style="width: 100%; height: 100px;">
        <tr>
            <td style="padding: 5px 10px; font-family: 'Arial'; text-align: center;">
                <?php if ($settings['logo'] != ""): ?>
                    <img src="uploads/<?php echo $settings['logo']; ?>" height="60px"/>
                <?php else: ?>
                    <h1 style="font-size: 40px; font-weight: bold;"><?php echo $settings['appname']; ?></h1>
                <?php endif; ?>
            </td>
        </tr>
    </table>
</div>

          
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <!-- Recipient Details -->
                    <td style="width: 50%; padding: 15px; font-family: 'Arial'; font-size: 14px; border-right: 2px solid #242424; vertical-align: top;">
                        <strong style="font-size: 16px; display: block; margin-bottom: 10px;">Destinataire:</strong>
                        <p style="margin: 5px 0;"><b>Nom complet:</b> <?php echo htmlspecialchars($row['fullname']); ?></p>
                        <p style="margin: 5px 0;"><b>Téléphone:</b> <?php echo htmlspecialchars($row['phone']); ?></p>
                        <p style="margin: 5px 0;"><b>Adresse:</b> <?php echo htmlspecialchars($row['address']); ?></p>
                        <p style="margin: 5px 0;"><b>Ville:</b> <?php echo htmlspecialchars($row['city']); ?></p>
                        <p style="margin: 5px 0;"><b>Date d'envoi:</b> <?php echo date("d/m/Y"); ?></p>
                    </td>

                  
                   <td style="padding:10px;font-family:'Arial';font-size:14px;height:60px;border-bottom:1px solid #242424;overflow:auto;">
    <strong style="font-size: 16px; display: flex;justify-content:space-evenly ; margin-bottom: 10px;">Produit:</strong>
    <?php
    if (preg_match("#^[0-9]+(,[0-9]+)*$#", $row['product'])) {
        $products = explode(",", $row['product']);
        $qtys = explode(",", $row['qty']);
        echo '<div style="margin-top: 10px;">';
        for ($i = 0; $i < count($products); $i++) {
            $stmt = $bdd->prepare("SELECT title, ref FROM stocks WHERE id = :productId");
            $stmt->bindValue(':productId', $products[$i], PDO::PARAM_INT);
            $stmt->execute();
            $row1 = $stmt->fetch();
            if ($row1) {
                // echo '<p style="margin: 3px 0;">' . htmlspecialchars($row1['title']) . ' - ' .
                //     htmlspecialchars($row1['ref']) . ' x ' . (int)$qtys[$i] . ' (Stock)</p>';
                 echo '<p style="margin: 3px 0;">' . htmlspecialchars($row1['title']) . ' - ' .
                    htmlspecialchars($row1['ref']) . ' </p>';
            }
        }
        echo '</div>';
    } else {
        echo '<p style="margin-top: 10px;">' . htmlspecialchars($row['product']) . '</p>';
    }
    ?>
 <?php
        
        $deliveryColor = "#04c721";
        $deliveryText = "Normal";
        
        if (!empty($row['deliverymethod'])) {
            if (strtolower($row['deliverymethod']) == "urgent") {
                $deliveryColor = "#FF0000"; 
                $deliveryText = "URGENT";
            } else if (strtolower($row['deliverymethod']) == "same_day" || strtolower($row['deliverymethod']) == "same_day") {
                $deliveryColor = "#FFCC00"; 
                $deliveryText = "Même jour";
            } else {
                $deliveryText = $row['deliverymethod'];
            }
        }
        ?>
        <hr>
   
     <div style="background-color: <?php echo $deliveryColor; ?>; color: #000000; font-family:'Arial'; font-size:15px; padding: 15px 10px; height: 40px; display: flex; align-items: center;width:100%">
        <strong>Méthode:</strong>
        <span style="font-weight: bold; margin-left: 5px;">
            <?php echo $deliveryText; ?>
        </span>
    </div>
</td>
                </tr>
            </table>

            <!-- Barcode and QR Code Section -->
            <div style="height: 100px; border-top: 2px solid #242424;">
               <table style="width:100%;height:100px;border:2px solid #242424;border-bottom:0px;">
				<tr>
				<td style="width:30%; padding:10px; font-family:'Arial'; font-size:30px; font-weight:normal; text-align:center; border-right:2px solid #242424;">
    CRBT:<br> 
    <?php echo $row['price']; ?> <?php echo $settings['currency']; ?>
</td>

					<td style="width:50%;padding:5px 10px;font-family:'Arial';text-align:center;border-right:2px solid #242424;">
						<?php
						$code = "NOCODEBAR";
						if($row['code'] != ""){
							$code = $row['code'];
						}
						$generator = new \Picqer\Barcode\BarcodeGeneratorJPG();
						echo '<img src="data:image/jpeg;base64,' . base64_encode($generator->getBarcode($code, $generator::TYPE_CODE_128)) . '" style="width:260px;height:60px;margin:10px auto 5px;"><br />';
						echo $code;
						?>
					</td>
					<td style="width:20%;padding:10px;font-family:'Arial';text-align:center;">
						<?php
						   generateQRCode($row['code'], 100, 100) ;
				// 		$text = $row['code'];
				// 		$folder = "images/";
				// 		$file_name = $row['code'].".png";
				// 		$file_name=$folder.$file_name;
				// 		QRcode::png($text,$file_name);
				// 		echo"<img src='".$file_name."' width='100' height='100'>";
						?>
					</td>
				</tr>
			</table>
            </div>
        </div>						<?php
					}
					elseif($_GET['model'] == 3){
						?>
		 <div style="float:left;width:375px;margin:5px;">
                        <div style="page-break-inside: avoid;height:50px;border:2px solid #242424;border-bottom:0px;">
                            <table style="width:100%;height:50px;">
                                <tr>
                                  
                                    <td style="width:50%;padding:5px 10px;font-family:'Arial';font-size:20px;font-weight:bold;text-align:center;">
                                        <?php
                                        if ($settings['logo'] != "") {
                                            ?>
                                            <img src="uploads/<?php echo $settings['logo']; ?>" height="30px"/>
                                            <?php
                                        }
                                        ?>
                                    </td>
                                </tr>
                            </table>
                        </div>
				<div style="height:160px;border:2px solid #242424;border-bottom:0px;">
					<div style="padding:10px;font-family:'Arial';font-size:14px;">
						<b>Nom complet:</b> <?php echo $row['fullname'];?>
						<br />
						<b>Téléphone:</b> <?php echo $row['phone'];?>
						<br />
						<b>Adresse:</b> <?php echo $row['address'];?>
						<br />
						<b>Ville:</b> <?php echo $row['city'];?>
						<br />
						<b>Date d'envoi</b>: <?php echo date("d/m/Y");?>
					</div>
				</div>
			<div style="height:90px;border:2px solid #242424;border-bottom:0px;">
    <!-- Product Details Section -->
    <div style="padding:10px;font-family:'Arial';font-size:14px;height:60px;border-bottom:1px solid #242424;overflow:auto;">
        <strong>Produit:</strong>
        <br/>
        <?php
        if (preg_match("#^[0-9]+(,[0-9]+)*$#", $row['product'])) {
            $products = explode(",", $row['product']);
            $qtys = explode(",", $row['qty']);
            for ($i = 0; $i < count($products); $i++) {
                $back1 = $bdd->query("SELECT * FROM stocks WHERE id='" . $products[$i] . "'");
                $row1 = $back1->fetch();
                // echo $row1['title'] . " - " . $row1['ref'] . " x " . $qtys[$i] . " (Stock)<br />";
                 echo $row1['title'] . " - " . $row1['ref'];
            }
        } else {
            echo $row['product'] != "null" ? $row['product'] : "";
        }
        ?>
    </div>
    
 
    <?php
 
    $deliveryColor = "#04c721"; 
    $deliveryText = "Normal";
    
    if (!empty($row['deliverymethod'])) {
        if (strtolower($row['deliverymethod']) == "urgent") {
            $deliveryColor = "#FF0000"; 
            $deliveryText = "URGENT";
        } else if (strtolower($row['deliverymethod']) == "same_day" || strtolower($row['deliverymethod']) == "same_day") {
            $deliveryColor = "#FFCC00"; 
            $deliveryText = "Même jour";
        } else {
            $deliveryText = $row['deliverymethod'];
        }
    }
    ?>
     <div style="background-color: <?php echo $deliveryColor; ?>;padding:5px 10px;font-family:'Arial';font-size:14px;height:20px;">
    <strong>Méthode:</strong>
    <span style="color: #000000; font-weight: bold; margin-left: 5px; padding: 2px 5px;">
        <?php echo $deliveryText; ?>
    </span>
</div>
</div>
				<div style="height:50px;border:2px solid #242424;border-bottom:0px;">
					<div style="padding:10px;font-family:'Arial';font-size:24px;font-weight:normal;text-align:center;">
						CRBT: <?php echo $row['price'];?> <?php echo $settings['currency'];?>
					</div>
				</div>
				
				<div style="height:90px;font-family:'Arial';font-size:12px;text-align:center;border:2px solid #242424;">
					<table style="width:100%;height:180px;font-family:'Arial';text-align:center;">
						<tr>
							<td style="width:80%;padding:10px;border-right:2px solid #242424;">
								<?php
								$code = "NOCODEBAR";
								if($row['code'] != ""){
									$code = $row['code'];
								}
								$generator = new \Picqer\Barcode\BarcodeGeneratorJPG();
								echo '<img src="data:image/jpeg;base64,' . base64_encode($generator->getBarcode($code, $generator::TYPE_CODE_128)) . '" style="width:200px;height:50px;"><br />';
								echo $code;
								?>							
							</td>
							<td style="width:20%;padding:10px;">
								<?php
								   generateQRCode($row['code'],90, 90) ;
								// $text = $row['code'];
								// $folder = "images/";
								// $file_name = $row['code'].".png";
								// $file_name=$folder.$file_name;
								// QRcode::png($text,$file_name);
								// echo"<img src='".$file_name."' width='90' height='90'>";
								?>							
							</td>
						</tr>
					</table>		
				</div>	
			</div>
					<?php
					}
					elseif($_GET['model'] == 4){
						?>
			<div style="float:left;width:375px;margin:5px;">
				<div style="height:30px;border:2px solid #242424;border-bottom:0px;">
					<table style="width:100%;height:30px;">
						<tr>
							<td style="width:50%;padding:5px;font-family:'Arial';font-size:12px;font-weight:bold;text-align:left;">
								<h3><?php echo $settings['appname'];?></h3>
							</td>
							<td style="width:50%;padding:5px;font-family:'Arial';font-weight:bold;text-align:right;">
								<?php
								if($settings['logo'] != ""){
									?>
								<img src="uploads/<?php echo $settings['logo'];?>" height="30px" />
									<?php
								}
								?>							
							</td>
						</tr>
					</table>
				</div>
				<div style="height:105px;border:2px solid #242424;border-bottom:0px;">
					<div style="padding:5px 10px;font-family:'Arial';font-size:12px;line-height:16px;">
						<?php
						if(preg_match("#^[0-9]+(,[0-9]+)*$#",$row['product'])){
							$good = "";
							$goods = "";
							if($row['product'] != 0){
								$goods = " - ";
							}
							$products = explode(",",$row['product']);
							$qtys = explode(",",$row['qty']);
							for($i=0;$i<count($products);$i++){
								$back1 = $bdd->query("SELECT * FROM stocks WHERE id='".$products[$i]."'");
								$row1 = $back1->fetch();
								if($qtys[$i] > 1){
									$good .= " + " . $qtys[$i] . " x " . $row1['ref'];
								}
								else{
									$good .= " + " . $row1['ref'];
								}
							}
							$goods .= substr($good,3)." (Stock)";
						}
						else{
							$goods = " - ".$row['product'];
						}
						?>
						<b>Nom complet:</b> <?php echo $row['fullname'].$goods;?>
						<br />
						<b>Téléphone:</b> <?php echo $row['phone'];?>
						<br />
						<b>Adresse:</b> <?php echo $row['address'];?>
						<br />
						<b>Ville:</b> <?php echo $row['city'];?>
						<br />
						<b>Date d'envoi</b>: <?php echo date("d/m/Y");?>
					</div>
				</div>
				<div style="height:30px;border:2px solid #242424;border-bottom:0px;">
					<div style="padding:5px;font-family:'Arial';font-size:16px;font-weight:normal;text-align:center;">
						CRBT: <?php echo $row['price'];?> <?php echo $settings['currency'];?>
					</div>
				</div>
				<div style="height:25px;padding:5px 5px 0px;font-family:'Arial';font-size:10px;text-align:center;border:2px solid #242424;border-bottom:0px;">
					<?php
					$back1 = $bdd->query("SELECT store,phone FROM users WHERE type='client' AND id='".$row['client']."'");
					$row1 = $back1->fetch();
					?>
					<strong style="font-size:10px;"><?php echo $row1['store'];?> Service après vente: <?php echo $row1['phone'];?></strong>
				</div>
				<div style="height:60px;font-family:'Arial';font-size:12px;text-align:center;border:2px solid #242424;">
					<table style="width:100%;height:180px;font-family:'Arial';text-align:center;">
						<tr>
							<td style="width:80%;padding:0px;border-right:2px solid #242424;">
								<?php
								$code = "NOCODEBAR";
								if($row['code'] != ""){
									$code = $row['code'];
								}
								$generator = new \Picqer\Barcode\BarcodeGeneratorJPG();
								echo '<img src="data:image/jpeg;base64,' . base64_encode($generator->getBarcode($code, $generator::TYPE_CODE_128)) . '" style="width:200px;height:35px;"><br />';
								echo $code;
								?>							
							</td>
							<td style="width:20%;padding:0px;">
								<?php
								   generateQRCode($row['code'], 50, 50) ;
								// $text = $row['code'];
								// $folder = "images/";
								// $file_name = $row['code'].".png";
								// $file_name=$folder.$file_name;
								// QRcode::png($text,$file_name);
								// echo"<img src='".$file_name."' width='50' height='50'>";
								?>							
							</td>
						</tr>
					</table>		
				</div>	
			</div>
					<?php						
					}
				}
			}
			?>
		</div>
	</body>
</html>
<?php	
$content = ob_get_clean();
$content = mb_convert_encoding($content, 'UTF-8', 'UTF-8');
$mpdf = new Mpdf\Mpdf(['autoScriptToLang' => true,'autoLangToFont' => true]);
//$mpdf->autoScriptToLang = true;
//$mpdf->autoLangToFont = true;
$mpdf->WriteHTML($content);
$mpdf->output(date("d-m-Y").'-TICKETS.pdf','D');
?>