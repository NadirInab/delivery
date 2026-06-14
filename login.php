<?php
session_start();
include("config.php");
$bdd = $GLOBALS['bdd'] ;
//dumper($_SESSION);

if(isset($_POST['username'])){
    $back = $bdd->query("SELECT id FROM users WHERE email='".sanitize_vars($_POST['username'])."' AND password='".sanitize_vars($_POST['password'])."'");
    if($back->rowCount() == 1){
        $back = $bdd->query("SELECT * FROM users WHERE email='".sanitize_vars($_POST['username'])."' AND password='".sanitize_vars($_POST['password'])."' AND active='on' AND trash='1'");
        if($back->rowCount() == 1){
            $row = $back->fetch();
            $_SESSION['id'] = $row['id'];
            $_SESSION['fullname'] = $row['fullname'];
            $_SESSION['picture'] = $row['picture'];
            $_SESSION['phone'] = $row['phone'];
            $_SESSION['email'] = $row['email'];
            $_SESSION['roles'] = $row['roles'];
            $_SESSION['type'] = $row['type'];
            $_SESSION['upuser'] = $row['upuser'];

            if(isset($_POST['rememberme'])){
                setcookie('rememberme', 'yes', time() + (86400 * 30));
                setcookie('id', $_SESSION['id'], time() + (86400 * 30));
                setcookie('fullname', $_SESSION['fullname'], time() + (86400 * 30));
                setcookie('picture', $_SESSION['picture'], time() + (86400 * 30));
                setcookie('phone', $_SESSION['phone'], time() + (86400 * 30));
                setcookie('email', $_SESSION['email'], time() + (86400 * 30));
                setcookie('roles', $_SESSION['roles'], time() + (86400 * 30));
                setcookie('type', $_SESSION['type'], time() + (86400 * 30));
                setcookie('upuser', $_SESSION['upuser'], time() + (86400 * 30));
            }

            header('location: commands.php');
        }
        else{
            $error = 'Votre compte n\'est pas active';
        }
    }
    else{
        $error = 'E-mail ou mot de passe est incorrect';
    }
}

function sanitize_vars($var){
    if(preg_match("#script|select|update|delete|concat|create|table|union|length|show_table|mysql_list_tables|mysql_list_fields|mysql_list_dbs#i",$var)){
        $var = "";
    }
    return htmlspecialchars(addslashes(trim($var)));
}

if(file_exists("configdb.data")){
    unlink("configdb.data");
}
if(file_exists("installer.php")){
    unlink("installer.php");
}

?>
<!DOCTYPE html>
<html lang="zxx">
<head>
    <meta charset="utf-8">
    <title><?php echo $settings['appname']; ?> - CPanel</title>
    <meta name="description" content="<?php echo $settings['appname']; ?> - CPanel">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow" />
    <!-- General CSS Settings -->
    <link rel="stylesheet" href="css/general_style.css">
    <!-- Main Style of the template -->
    <link rel="stylesheet" href="css/main_style.php">
    <!-- Landing Page Style -->
    <link rel="stylesheet" href="css/reset_style.css">
    <!-- Awesomefont -->
    <link href="https://use.fontawesome.com/releases/v5.0.7/css/all.css" rel="stylesheet">
    <!-- Fav Icon -->
    <link rel="shortcut icon" href="../favicon.ico">
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <?php include("onesignal.php"); ?>
    <style>
        #map { height: 100vh; width: 100%; position: absolute; top: 0; left: 0; z-index: -1; }
        .overlay { position: absolute; top: 0; left: 0; width: 100%; height: 100%; display: flex; justify-content: center; align-items: center; }

        .container {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .form-container {
            background: rgba(255, 255, 255, 0.9);
            padding: 40px;
            border-radius: 8px;
            max-width: 420px;
            width: 100%;
            text-align: center;
            box-shadow: rgba(50, 50, 93, 0.25) 0px 50px 100px -20px, rgba(0, 0, 0, 0.3) 0px 30px 60px -30px, rgba(10, 37, 64, 0.35) 0px -2px 6px 0px inset;
        }

        .form-container h1 {
            font-size: 32px;
            margin-bottom: 10px;
            color: #2C3E50;
        }

        .form-container h2 {
            font-size: 18px;
            margin-bottom: 20px;
            color: #34495E;
        }

        .form-container .form-group {
            margin-bottom: 20px;
        }

        .form-container input {
            width: 100%;
            padding: 10px;
            border: 1px solid #D3D3D3;
            border-radius: 4px;
            font-size: 14px;
        }

        .form-container .terms {
            text-align: left;
            margin-bottom: 20px;
        }

        .form-container .terms label {
            font-size: 14px;
            color: #34495E;
        }

        .form-container .submit-button {
            width: 100%;
            padding: 10px;
            background: #3498DB;
            color: #fff;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
        }

        .form-container .submit-button:hover {
            background: #2980B9;
        }

        .form-container .login-link {
            margin-top: 20px;
            font-size: 14px;
            color: #34495E;
        }

        .form-container .login-link a {
            color: #3498DB;
            text-decoration: none;
        }

        .form-container .login-link a:hover {
            text-decoration: underline;
        }

        /* Right Side: Image */
        .image-container {
            display: none; /* Hide image container for login page */
        }
        @media (max-width: 768px) {
            .form-container {
                /*padding: 20px;*/
                width: 90%;
            }

    </style>
</head>
<body>
<!-- Map Background -->
<div id="map"></div>

<div class="container">
    <!-- Left Side: Form -->
    <div class="form-container">
        <img src="images/Logo.png" alt="Delivery Management" class="side-image" style="width: 40%; margin-bottom: 10px;" />

        <h2>Se connecter à votre compte</h2>
        <form action="login.php" method="post">
            <?php
            if (isset($error)) {
                echo '<p class="lx-login-error">' . $error . '</p>';
            }
            ?>
            <div class="form-group">
                <input type="text" name="username" placeholder="Adresse E-mail" required>
            </div>
            <div class="form-group">
                <input type="password" name="password" placeholder="Mot de passe" required>
            </div>
            <div class="form-group terms">
<!--                <label style="float: left;">-->
<!--                    <input type="checkbox" name="rememberme" value="yes" --><?php //echo isset($_COOKIE['rememberme']) ? 'checked' : ''; ?><!-- />-->
<!--                    Se souvenir de moi-->
<!--                </label>-->
<!--                <a href="password.php" class="lx-password-forgotten" style="float: right;">Mot de passe oublié?</a>-->
                <div class="lx-clear-fix"></div>
            </div>
            <button type="submit" class="submit-button">Se connecter</button>
        </form>
        <p class="login-link">Pas encore de compte? <a href="register.php">Inscrivez-vous ici</a></p>
    </div>
</div>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    // Initialize Leaflet Map
    const map = L.map('map', { zoomControl: false }).setView([31.7917, -8.0926], 7);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);



    map.dragging.disable().style.display = "none";
    map.touchZoom.disable().style.display = "none";
    map.doubleClickZoom.disable().style.display = "none";
    map.scrollWheelZoom.disable().style.display = "none";

    // Toggle password visibility
    // document.querySelector('.fa-eye-slash').addEventListener('click', function () {
    //     const passwordInput = document.querySelector('input[name="password"]');
    //     if (passwordInput.type === 'password') {
    //         passwordInput.type = 'text';
    //         this.classList.remove('fa-eye-slash');
    //         this.classList.add('fa-eye');
    //     } else {
    //         passwordInput.type = 'password';
    //         this.classList.remove('fa-eye');
    //         this.classList.add('fa-eye-slash');
    //     }
    // });
</script>
</body>
</html>