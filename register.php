<?php
session_start();
include("config.php");

$bdd = $GLOBALS['bdd'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize input data
    $fullname = sanitize_vars($_POST['fullname']);
    $email = sanitize_vars($_POST['email']);
    $password = sanitize_vars($_POST['password']);
    $phone = sanitize_vars($_POST['phone']);
    $city = sanitize_vars($_POST['city']);
    $cin = sanitize_vars($_POST['cin']);
    $bank = sanitize_vars($_POST['bank']);
    $rib = sanitize_vars($_POST['rib']);
    $store = sanitize_vars($_POST['store']); 
    $type = sanitize_vars($_POST['type']); 
    $active = sanitize_vars($_POST['active']);// off by default until the admin activate


   
    $back = $bdd->prepare("SELECT id FROM users WHERE email = ?");
    $back->execute([$email]);

    if ($back->rowCount() > 0) {
        echo json_encode(['success' => false, 'message' => 'Cet email existe déjà.']);
        exit();
    }

    $req = $bdd->prepare("
        INSERT INTO users (
            upuser, fullname, picture, email, password, phone, sav, city, cin, store, bank, rib, stockout, emailstockout, type, roles, active, datesignup, trash
        ) VALUES (
            1, ?, 'avatar.png', ?, ?, ?, '', ?, ?, ?, ?, ?, '', '', ?, '', ?, ?, 1
        )
    ");
    $req->execute([
        $fullname,
        $email,
        $password,
        $phone,
        $city,
        $cin,
        $store,
        $bank,
        $rib,
        $type,
        $active,
        time(),
    ]);


    echo json_encode(['success' => true]);
    exit();
}


function sanitize_vars($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription à la Gestion de Livraison</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        #map { height: 100vh; width: 100%; position: absolute; top: 0; left: 0; z-index: -1; }
        .overlay { position: absolute; top: 0; left: 0; width: 100%; height: 100%; display: flex; justify-content: center; align-items: center; }
        .container {
            display: flex;
            justify-content: space-around;
            align-items: center;
            width: 70%;
            margin: auto;
        }
        .form-container {
            width: 50%;
            padding: 20px;
        }
        .form-container h1 {
            text-align: center;
            margin:10px ;
        }
        .image-container {
            width: 40%;
        }
        .image-container img {
            width: 100%;
        }
        .registration-form {
            display: flex;
            flex-direction: column;
        }
        .form-row {
            display: flex;
            justify-content: space-between;
            gap: 10px;
        }
        .form-group {
            flex: 1;
            /*box-shadow: rgba(0, 0, 0, 0.1) 0px 0px 5px 0px, rgba(0, 0, 0, 0.1) 0px 0px 1px 0px;*/
        }
        .file-upload label {
            display: block;
            margin-bottom: 5px;
        }
        .terms {
            margin-top: 10px;
        }
        .submit-button {
            background-color: #3498db;
            color: #fff;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
        }
          .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.6); /* Slightly darker overlay for better focus */
            justify-content: center;
            align-items: center;
            backdrop-filter: blur(5px); /* Adds a blur effect to the background */
            animation: fadeIn 0.3s ease-in-out; /* Smooth fade-in animation */
        }

        /* Modal Content */
        .modal-content {
            background-color: #fff;
            padding: 30px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2); /* Deeper shadow for a "lifted" effect */
            width: 90%;
            max-width: 400px;
            animation: slideIn 0.3s ease-in-out; /* Smooth slide-in animation */
        }

        /* Modal Heading */
        .modal-content h2 {
            margin: 0 0 15px;
            font-size: 26px;
            color: #2C3E50; /* Darker color for better contrast */
            font-weight: 600; /* Semi-bold for emphasis */
        }

        /* Modal Paragraph */
        .modal-content p {
            font-size: 16px;
            color: #555; /* Slightly darker gray for better readability */
            margin-bottom: 25px;
            line-height: 1.5; /* Improved line spacing */
        }

        /* Modal Button */
        .modal-content button {
            background-color: #3498db;
            color: #fff;
            padding: 12px 24px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 500; /* Medium font weight */
            transition: background-color 0.3s ease, transform 0.2s ease; /* Smooth hover effects */
        }

        /* Button Hover Effect */
        .modal-content button:hover {
            background-color: #2980b9;
            transform: translateY(-2px); /* Slight lift on hover */
        }

        /* Button Active Effect */
        .modal-content button:active {
            transform: translateY(0); /* Reset lift when clicked */
        }

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        @keyframes slideIn {
            from {
                transform: translateY(-20px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        /* Success Icon Styling */
        .success-icon {
            margin-bottom: 20px; /* Space below the icon */
            color: #4CAF50; /* Green color for success */
            font-size: 60px; /* Size of the icon */
            animation: bounce 0.6s ease-in-out; /* Bounce animation for the icon */
        }

        /* Bounce Animation for the Icon */
        @keyframes bounce {
            0% {
                transform: scale(0.8);
            }
            50% {
                transform: scale(1.1);
            }
            100% {
                transform: scale(1);
            }
        }

        select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
            background-color: #fff;
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
        }

        @media (max-width: 1024px) {
            .container {
                width: 90%;
            }
        }

        @media (max-width: 768px) {
            .container {
                flex-direction: column;
                width: 90%;
                overflow: scroll;
                margin-top: 2rem;
                box-shadow: rgba(50, 50, 93, 0.25) 0px 50px 100px -20px, rgba(0, 0, 0, 0.3) 0px 30px 60px -30px, rgba(10, 37, 64, 0.35) 0px -2px 6px 0px inset;
            }
            .form-container {
                width: 90%;
            }
            .form-container h1 {
                text-align: center;
            margin:10px ;
            }
            .image-container {
                display: none;
            }
            .form-row {
                flex-direction: column;
            }
        }

        @media (min-width: 769px) {
            .image-container {
                display: block;
            }
        }
    </style>
</head>
<body>
<div id="map"></div>

<div id="successModal" class="modal">
    <div class="modal-content">
        <div class="success-icon">
            <i class="fas fa-check-circle"></i> <!-- Font Awesome checkmark icon -->
        </div>
        <h2>Inscription réussie !</h2>
        <p>Votre compte a été créé avec succès. Vous serez redirigé vers la page de connexion sous peu.</p>
        <button onclick="redirectToLogin()">OK</button>
    </div>
</div>

<div class="container">
    <div class="form-container">
        <h1>CRÉER UN COMPTE</h1>
<!--        <p>Rejoignez notre réseau de livraison aujourd'hui !</p>-->
        <form id="registrationForm" class="registration-form" action="register.php" method="POST">
            <input type="hidden" name="type" value="client">
            <input type="hidden" name="active" value="off">

            <div class="form-row">
                <div class="form-group">
                    <input type="text" id="fullname" name="fullname" placeholder="Nom et prenom" required>
                </div>
                <div class="form-group">
                    <input type="email" id="email" name="email" placeholder="Votre email" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <input type="password" id="password" name="password" placeholder="Mot de passe" required>
                </div>
                <div class="form-group">
                    <input type="text" id="phone" name="phone" placeholder="Votre téléphone" required>
                </div>
            </div>

            <div class="form-row">
            
                <!--<div class="form-group">-->
                <!--    <input type="text" id="cin" name="cin" placeholder="CIN (Identifiant national)" required>-->
                <!--</div>-->
            </div>

            <!--<div class="form-row">-->
            <!--    <div class="form-group">-->
            <!--        <input type="text" id="bank" name="bank" placeholder="Nom de la banque" required>-->
            <!--    </div>-->
            <!--    <div class="form-group">-->
            <!--        <input type="text" id="rib" name="rib" placeholder="RIB (Numéro de compte bancaire)" required>-->
            <!--    </div>-->

            <!--</div>-->

            <div class="form-row">
                <div class="form-group">
                    <input type="text" id="store" name="store" placeholder="Nom du magasin" required>
                </div>
            </div>
            
                <div class="form-group">
                    <select id="city" name="city" required>
                        <option value="">Sélectionnez votre ville</option>
                        <?php
                        $citiesQuery = $bdd->query("SELECT * FROM cities c WHERE c.city IN ('Casablanca', 'Rabat', 'Benslimane', 'Berrechid','Bouznika','Deroua oulad ziane','Ain el aouda');");
                        while ($city = $citiesQuery->fetch(PDO::FETCH_ASSOC)) {
                            echo "<option value='" . $city['id'] . "'>" . $city['city'] . "</option>";
                        }
                        ?>
                    </select>
                </div>

            <div class="form-group terms">
                <input type="checkbox" id="terms" name="terms" required>
                <label for="terms">J'accepte toutes les déclarations dans <a href="#">les conditions d'utilisation</a></label>
            </div>

            <button type="submit" class="submit-button">S'INSCRIRE</button>

            <p class="login-link">Vous avez déjà un compte ? <a href="login.php">Connectez-vous ici</a></p>
        </form>
    </div>

    <!-- Right Side: Image -->
    <div class="image-container">
        <img src="images/Logo.png" alt="Gestion de Livraison" class="side-image">
    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    const map = L.map('map', { zoomControl: false }).setView([31.7917, -8.0926], 7);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        // attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributeurs'
    }).addTo(map);

    map.dragging.disable();
    map.touchZoom.disable();
    map.doubleClickZoom.disable();
    map.scrollWheelZoom.disable();

    document.getElementById('registrationForm').addEventListener('submit', function (e) {
        e.preventDefault();

        const formData = new FormData(this);

        fetch('register.php', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                console.log('Response Data:', data); 
                if (data.success) {
                   
                    document.getElementById('successModal').style.display = 'flex';
                } else {
                    
                    alert(data.message || 'L\'inscription a échoué. Veuillez réessayer.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Une erreur s\'est produite. Veuillez réessayer.');
            });
    });
    // Redirect to Login Page
    function redirectToLogin() {
        window.location.href = 'login.php';
    }
</script>
</body>
</html>