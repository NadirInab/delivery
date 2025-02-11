<?php
include("config.php");

header("Content-type: application/json; charset=utf-8");

$myObj = new stdClass();
if(isset($_GET['tk']) AND isset($_GET['sk']) AND isset($_GET['code']) AND isset($_GET['fullname']) AND isset($_GET['phone']) AND isset($_GET['city'])
	AND isset($_GET['address']) AND isset($_GET['price']) AND isset($_GET['product']) AND isset($_GET['qty']) AND isset($_GET['note'])){
	if($_GET['tk'] != "" AND $_GET['sk'] != "" AND $_GET['code'] != "" AND $_GET['fullname'] != "" AND $_GET['phone'] != "" AND $_GET['city'] != "" AND $_GET['price'] != ""){
			$back = $bdd->query("SELECT id FROM users WHERE MD5(email)='".sanitize_vars($_GET['tk'])."' AND MD5(phone)='".sanitize_vars($_GET['sk'])."' AND trash='1'");
			if($back->rowCount() == 1){
				$row = $back->fetch();
				$req = $bdd->prepare("INSERT INTO commands(id,code,product,qty,dlm,client,fullname,phone,address,city,price,state,datereported,note,invoiced,collected,treated,dateadd,dateupdate,trash) 
				VALUES ('0','".sanitize_vars($_GET['code'])."','".sanitize_vars($_GET['product'])."','".sanitize_vars($_GET['qty'])."','0','".$row['id']."','".sanitize_vars($_GET['fullname'])."','".sanitize_vars($_GET['phone'])."','".sanitize_vars($_GET['address'])."','".sanitize_vars($_GET['city'])."','".sanitize_vars($_GET['price'])."','Ajouté','','".sanitize_vars($_POST['note'])."','off','off','off','".time()."','".time()."','1')");
				$req->execute();
				$req = $bdd->prepare("INSERT INTO commandshistory(id,command,state,agent,dateadd) VALUES ('0','".sanitize_vars($_GET['code'])."','Ajouté','".$row['fullname']."','".time()."')");
				$req->execute();
				$myObj->succes = "true";
				$myObj->message = "Package added succesfully";
				$myObj->code = $_GET['code'];
			}
			else{
				$myObj->succes = "false";
				$myObj->message = "This account doesn't exist or it is disabled";
			}

	}
	else{
		$myObj->succes = "false";
		$myObj->message = "Some parameter are empty";
	}
}
else{
	$myObj->succes = "false";
	$myObj->message = "Some parameter are missing";
}
$myJSON = json_encode($myObj);
echo str_replace("\u00e9","é",$myJSON);

function randomColis(){
	$alphabet = "0123456789";
	$pass = array(); //remember to declare $pass as an array
	$alphaLength = strlen($alphabet) - 1; //put the length -1 in cache
	for ($j = 0; $j < 5; $j++) {
		$n = rand(0, $alphaLength);
		$pass[] = $alphabet[$n];
	}
	return implode($pass);
}
function ToObject($Array) {
     
    // Create new stdClass object
    $object = new stdClass();
     
    // Use loop to convert array into
    // stdClass object
    foreach ($Array as $key => $value) {
        if (is_array($value)) {
            $value = ToObject($value);
        }
        $object->$key = $value;
    }
    return $object;
}

function sanitize_vars($var){
	if(preg_match("#script|select|update|delete|concat|create|table|union|length|show_table|mysql_list_tables|mysql_list_fields|mysql_list_dbs#i",$var)){
		$var = "";
	}
	return htmlspecialchars(addslashes(trim($var)));
}