<?php
header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
header('Content-Disposition: attachment;filename="Colis-'.date('d-m-Y').'.xls"'); 
include('config.php');

// Output buffering to prevent any unexpected output before headers
ob_start();

?>
<html>
	<head>
		<meta charset='UTF-8'>
		<style>
			.text{
			  mso-number-format:"\@";/*force text*/
			}
		</style>
	</head>
	<body>
<table cellpadding="0" cellspacing="0" border="1">
    <tr align="center" valign="top">        
        <td style="font-weight:bold;background:#39add1;">Destinataire</td>
        <td style="font-weight:bold;background:#39add1;">Telephone</td>
        <td style="font-weight:bold;background:#39add1;">Ville</td>
        <td style="font-weight:bold;background:#39add1;">Adresse</td>
        <td style="font-weight:bold;background:#39add1;">Produit</td>
        <td style="font-weight:bold;background:#39add1;">Qté</td>
        <td style="font-weight:bold;background:#39add1;">Prix</td>
        <td style="font-weight:bold;background:#39add1;">Code</td>
        <td style="font-weight:bold;background:#39add1;">Change</td>
        <td style="font-weight:bold;background:#39add1;">Ouvrir colis</td>
        <td style="font-weight:bold;background:#39add1;">Note</td>
    </tr>
    <?php
    $ids = "";
    if(isset($_GET['tid'])){
        if(sanitize_vars($_GET['tid']) != ""){
            $ids = " AND id IN(".sanitize_vars($_GET['tid']).")";
        }
    }
    $req = "SELECT * FROM commands WHERE trash='1'".$ids;
    $back = $bdd->query($req);
    while($row = $back->fetch()){
        ?>
    <tr align="center" valign="top">
        <td><?php echo $row['fullname'];?></td>
        <td class="text"><?php echo $row['phone'];?></td>
        <td><?php echo $row['city'];?></td>
        <td><?php echo $row['address'];?></td>
        <td>
            <?php
			$product = "";
			$qty = "";
            $qtys = explode(",",$row['qty']);
            if(preg_match("#^[0-9]+(,[0-9]+)*$#",$row['product'])){
                $i = 0;
				$back1 = $bdd->query("SELECT title FROM products WHERE id IN(".$row['product'].") ORDER BY FIELD(id,".$row['product'].")");
                while($row1 = $back1->fetch()){
					$product .= ";".$row1['title'];
					$qty .= ";".$qtys[$i];
					$i++;
                }
            }
            else{
                $products = explode(",",$row['product']);
                for($i=0;$i<count($products);$i++){
 					$product .= ";".$products[$i];
					$qty .= ";".$qtys[$i];
                }                            
            }
			echo substr($product,1);
            ?>        
        </td>
        <td><?php echo substr($qty,1);?></td>
        <td><?php echo $row['price'];?></td>
        <td><?php echo $row['code'];?></td>
        <td><?php echo ($row['change']=="1")?"Oui":"Non";?></td>
        <td><?php echo ($row['openpackage']=="1")?"Oui":"Non";?></td>
        <td><?php echo $row['note'];?></td>
    </tr>                
        <?php
    }
    ?>
</table>
	</body>
</html>
<?php
function encodeToUtf8($string) {
     return mb_convert_encoding($string, "UTF-8", mb_detect_encoding($string, "UTF-8, ISO-8859-1, ISO-8859-15", true));
}
function sanitize_vars($var){
	if(preg_match("#script|select|update|delete|concat|create|table|union|length|show_table|mysql_list_tables|mysql_list_fields|mysql_list_dbs#i",$var)){
		$var = "";
	}
	return htmlspecialchars(addslashes(trim($var)));
}
// Clean output buffer
ob_end_flush();
?>
