<?php

try {
    $GLOBALS['bdd'] = new PDO(
        'mysql:host=localhost;port=3306;dbname=orizor8g_gliv1;charset=utf8',
        'orizor8g_orizone',
        'rain@orizone',
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_PERSISTENT => true
        ]
    );
} catch (Exception $e) {
    die('Database connection failed: ' . $e->getMessage());
}


// cities cases ;
$specialCases = [
    'AGADIR' => 'AGDR',
    'CASABLANCA' => 'CASA',
    'OUJDA' => 'OUJD',
    'MARRAKECH' => 'MRRK',
    'RABAT' => 'RABT',
    'TANGER' => 'TANG',
    'FES' => 'FEZ',
    'MEKNES' => 'MEKN',
    'KENITRA' => 'KENT',
    'SAFI' => 'SAFI',
    'EL JADIDA' => 'JDD',
    'NADOR' => 'NADR',
    'TETOUAN' => 'TETN',
    'BERKANE' => 'BERK',
    'ERRACHIDIA' => 'ERCH',
    'OUARZAZATE' => 'OUAR',
    'SETTAT' => 'SETT',
    'KHOURIBGA' => 'KHOU',
    'BENGUERIR' => 'BENG',
    'TIZNIT' => 'TIZN'
];



function dumper($data)
{
    echo "<pre>" ;
        var_dump($data);
    echo "</pre>" ;

    die() ;
}


function generateQRCode($code, $width = 120, $height = 120) {
  
    $folder = "images/";

   
    if (!is_dir($folder)) {
        mkdir($folder, 0755, true);
    }

   
    $file_name = $folder . $code . ".png";


    QRcode::png($code, $file_name);

    // Display the QR code image with the specified width and height
    echo "<img src='" . $file_name . "' width='" . $width . "' height='" . $height . "' alt='QR Code'>";
}

if(isset($_COOKIE['id'])){
	$_SESSION['id'] = $_COOKIE['id'];
	$_SESSION['fullname'] = $_COOKIE['fullname'];
	$_SESSION['picture'] = $_COOKIE['picture'];
	$_SESSION['phone'] = $_COOKIE['phone'];
	$_SESSION['email'] = $_COOKIE['email'];
	$_SESSION['roles'] = $_COOKIE['roles'];
	$_SESSION['type'] = $_COOKIE['type'];
	$_SESSION['upuser'] = $_COOKIE['upuser'];
}
$websiteurl = 'http://' . $_SERVER['SERVER_NAME'] . dirname($_SERVER['PHP_SELF']);
if(isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off'){ 
	$websiteurl = 'https://' . $_SERVER['SERVER_NAME'] . dirname($_SERVER['PHP_SELF']);
}
$userwhere = "";
$userid = 0;
if(isset($_SESSION['type'])){
	if($_SESSION['type'] == "client"){
		$userwhere = " AND client='".$_SESSION['id']."'";
		$userid = $_SESSION['id'];
	}
	if($_SESSION['type'] == "worker"){
		$userwhere = " AND client='".$_SESSION['upuser']."'";
		$userid = $_SESSION['upuser'];
	}
	if($_SESSION['type'] == "dlm"){
		$userwhere = " AND dlm='".$_SESSION['id']."'";
		$userid = $_SESSION['id'];
	}
	$back = $bdd->query("SELECT * FROM parametres WHERE user='".$_SESSION['id']."'");
	$parametres = $back->fetch();	
}
$back = $bdd->query("SELECT * FROM settings");
$settings = $back->fetch();
//dumper($bdd);
if($settings['cmdprefix'] == ""){
	$settings['cmdprefix'] = "CMD";
}
?>