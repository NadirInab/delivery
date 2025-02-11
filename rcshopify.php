<?php
// Shopify Data
define('SHOPIFY_APP_SECRET', '977d94e16c1c87ddd8631340ec651496e221091e99ccc41eb0c521e1f8dc1061');
function verify_webhook($data, $hmac_header)
{
  $calculated_hmac = base64_encode(hash_hmac('sha256', $data, SHOPIFY_APP_SECRET, true));
  return hash_equals($hmac_header, $calculated_hmac);
}
$hmac_header = $_SERVER['HTTP_X_SHOPIFY_HMAC_SHA256'];
$data = file_get_contents('php://input');
$verified = verify_webhook($data, $hmac_header);

// Retreive Order Data
$data = json_decode($data,true);
$fullname = $data['customer']['first_name']." ".$data['customer']['last_name'];
$phone = $data['customer']['phone'];
$address = $data['customer']['default_address']['address1']." ".$data['customer']['default_address']['address2'];
$city = $data['customer']['default_address']['city'];
$products = "";
$qtys = "";
for($i=0;$i<count($data['line_items']);$i++){
	$products .= ",".$data['line_items'][$i]['title']." - ".$data['line_items'][$i]['variant_title'];
	$qtys .= ",".$data['line_items'][$i]['quantity'];
}
$products = substr($products,1);
$qtys =  substr($qtys,1);
$price = $data['total_price_set']['shop_money']['amount'];

// Saving Data
include("config.php");

$back = $bdd->query("SELECT id FROM commands WHERE trash='1'");
$rand = 'CMD-'.date('dmY').'-'.sprintf("%05d",($back->rowCount()+1));
$req = $bdd->prepare("INSERT INTO commands(id,code,product,qty,dlm,subdlm,worker,store,source,fullname,phone,address,city,price,fees,phase,state,datereported,note,workers,invoiced,dateadd,dateupdate,trash) 
VALUES ('0','".$rand."','".sanitize_vars($products)."','".sanitize_vars($qtys)."','0','','0','0','Site','".sanitize_vars($fullname)."','".sanitize_vars($phone)."','".sanitize_vars($address)."','".sanitize_vars($city)."','".sanitize_vars($price)."','0','confirmation','Nouveau','','','0','off','".time()."','".time()."','1')");
$req->execute();
$req = $bdd->prepare("INSERT INTO commandshistory(id,command,state,dateadd) VALUES ('0','".$rand."','Nouveau','".time()."')");
$req->execute();

function sanitize_vars($var){
	return htmlspecialchars(addslashes(trim($var)));
}