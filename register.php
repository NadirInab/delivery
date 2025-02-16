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
    </style>
</head>
<body>
<!-- Map Background -->
<div id="map"></div>


<div class="container">
    <!-- Left Side: Form -->
    <div class="form-container">
        <h1>CREATE ACCOUNT</h1>
        <p>Join our delivery network today!</p>
        <form class="registration-form" action="register.php" method="POST">
            <!-- Full Name -->
            <div class="form-group">
                <input type="text" id="fullname" name="fullname" placeholder="Your Name" required>
            </div>

            <!-- Email -->
            <div class="form-group">
                <input type="email" id="email" name="email" placeholder="Your Email" required>
            </div>

            <!-- Password -->
            <div class="form-group">
                <input type="password" id="password" name="password" placeholder="Password" required>
            </div>

            <!-- Repeat Password -->
            <div class="form-group">
                <input type="password" id="repeat-password" name="repeat-password" placeholder="Repeat your password" required>
            </div>

            <!-- Phone -->
            <div class="form-group">
                <input type="text" id="phone" name="phone" placeholder="Your Phone" required>
            </div>

            <!-- City -->
            <div class="form-group">
                <input type="text" id="city" name="city" placeholder="Your City" required>
            </div>

            <div class="form-group file-upload">
                <label for="personal-id">
                    <i class="fas fa-id-card"></i> Upload Personal ID (Both Faces)
                </label>
                <input type="file" id="personal-id" name="personal-id" accept="image/*" required>
            </div>

            <!-- Terms of Service -->
            <div class="form-group terms">
                <input type="checkbox" id="terms" name="terms" required>
                <label for="terms">I agree to all statements in <a href="#">Terms of service</a></label>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="submit-button">SIGN UP</button>

            <!-- Login Link -->
            <p class="login-link">Have already an account? <a href="#">Login here</a></p>
        </form>
    </div>

    <!-- Right Side: Image -->
    <div class="image-container">
        <img src="images/regi.png" alt="Delivery Management" class="side-image">
<!--        <div class="image-overlay">-->
<!--            <h2>Orizone Express</h2>-->
<!--        </div>-->
    </div>
</div>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    // Initialize Leaflet Map
    const map = L.map('map').setView([31.7917, -8.0926], 7);

    // Add OpenStreetMap tiles
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);


    map.dragging.disable();
    map.touchZoom.disable();
    map.doubleClickZoom.disable();
    map.scrollWheelZoom.disable();
</script>
</body>
</html>