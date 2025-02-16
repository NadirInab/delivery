<?php
session_start();
include("config.php");

$bdd = $GLOBALS['bdd'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize input data
    $fullname = sanitize_vars($_POST['fullname']);
    $email = sanitize_vars($_POST['email']);
    $password = sanitize_vars($_POST['password']);
    $repeat_password = sanitize_vars($_POST['repeat-password']);
    $phone = sanitize_vars($_POST['phone']);
    $city = sanitize_vars($_POST['city']);
    $type = sanitize_vars($_POST['type']); // Set to "client"
    $active = sanitize_vars($_POST['active']); // Set to "off"

    if ($password !== $repeat_password) {
        echo json_encode(['success' => false, 'message' => 'Passwords do not match.']);
        exit();
    }

    // Hash the password
//    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Check if the email already exists
    $back = $bdd->prepare("SELECT id FROM users WHERE email = ?");
    $back->execute([$email]);

    if ($back->rowCount() > 0) {
        echo json_encode(['success' => false, 'message' => 'Email already exists.']);
        exit();
    }

    // Insert the new user into the database
    $req = $bdd->prepare("
        INSERT INTO users (
            upuser, fullname, picture, email, password, phone, sav, city, cin, store, bank, rib, stockout, emailstockout, type, roles, active, datesignup, trash
        ) VALUES (
            1, ?, 'avatar.png', ?, ?, ?, '', ?, '', '', '', '', '', '', ?, '', ?, ?, 1
        )
    ");
    $req->execute([
        $fullname,
        $email,
        $password,
        $phone,
        $city,
        $type,
        $active,
        time() // Current timestamp for datesignup
    ]);

    // Return success response
    echo json_encode(['success' => true]);
    exit();
}

// Function to sanitize input data
function sanitize_vars($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery Management Registration</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        #map { height: 100vh; width: 100%; position: absolute; top: 0; left: 0; z-index: -1; }
        .overlay { position: absolute; top: 0; left: 0; width: 100%; height: 100%; display: flex; justify-content: center; align-items: center; }

        /* Success Modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
        }
        .modal-content {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            max-width: 400px;
            width: 100%;
        }
        .modal-content h2 {
            margin-bottom: 20px;
            color: #2C3E50;
        }
        .modal-content p {
            margin-bottom: 20px;
            color: #34495E;
        }
        .modal-content button {
            padding: 10px 20px;
            background: #3498DB;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
    </style>
</head>
<body>
<div id="map"></div>

<!-- Success Modal -->
<div id="successModal" class="modal">
    <div class="modal-content">
        <h2>Registration Successful!</h2>
        <p>Your account has been created successfully. You will be redirected to the login page shortly.</p>
        <button onclick="redirectToLogin()">OK</button>
    </div>
</div>

<div class="container">
    <!-- Left Side: Form -->
    <div class="form-container">
        <h1>CREATE ACCOUNT</h1>
        <p>Join our delivery network today!</p>
        <form id="registrationForm" class="registration-form" action="register.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="type" value="client">
            <input type="hidden" name="active" value="off">

            <div class="form-group">
                <input type="text" id="fullname" name="fullname" placeholder="Your Name" required>
            </div>

            <div class="form-group">
                <input type="email" id="email" name="email" placeholder="Your Email" required>
            </div>

            <div class="form-group">
                <input type="password" id="password" name="password" placeholder="Password" required>
            </div>

            <div class="form-group">
                <input type="password" id="repeat-password" name="repeat-password" placeholder="Repeat your password" required>
            </div>

            <div class="form-group">
                <input type="text" id="phone" name="phone" placeholder="Your Phone" required>
            </div>

            <div class="form-group">
                <input type="text" id="city" name="city" placeholder="Your City" required>
            </div>

            <!-- Personal ID Upload -->
<!--            <div class="form-group file-upload">-->
<!--                <label for="personal-id">-->
<!--                    <i class="fas fa-id-card"></i> Upload Personal ID (Both Faces)-->
<!--                </label>-->
<!--                <input type="file" id="personal-id" name="personal-id" accept="image/*" required>-->
<!--            </div>-->

            <div class="form-group terms">
                <input type="checkbox" id="terms" name="terms" required>
                <label for="terms">I agree to all statements in <a href="#">Terms of service</a></label>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="submit-button">SIGN UP</button>

            <!-- Login Link -->
            <p class="login-link">Have already an account? <a href="login.php">Login here</a></p>
        </form>
    </div>

    <!-- Right Side: Image -->
    <div class="image-container">
        <img src="images/regi.png" alt="Delivery Management" class="side-image">
    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    // Initialize Leaflet Map
    const map = L.map('map').setView([31.7917, -8.0926], 7);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);

    map.dragging.disable();
    map.touchZoom.disable();
    map.doubleClickZoom.disable();
    map.scrollWheelZoom.disable();

    // Handle Form Submission
    document.getElementById('registrationForm').addEventListener('submit', function (e) {
        e.preventDefault(); // Prevent default form submission

        const formData = new FormData(this);

        fetch('register.php', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show success modal
                    document.getElementById('successModal').style.display = 'flex';
                } else {
                    alert(data.message || 'Registration failed. Please try again.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred. Please try again.');
            });
    });

    // Redirect to Login Page
    function redirectToLogin() {
        window.location.href = 'login.php';
    }
</script>
</body>
</html>