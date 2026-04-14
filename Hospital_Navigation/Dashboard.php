<?php 

// Database configuration
$servername = "localhost";  // usually "localhost"
$username   = "root";       // your MySQL username
$password   = "";           // your MySQL password
$dbname     = "hospital_navigation"; // your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

include 'header.php'; // top menu

// Fetch counts from database
$buildings = $conn->query("SELECT COUNT(*) AS total FROM buildings")->fetch_assoc()['total'];
$rooms     = $conn->query("SELECT COUNT(*) AS total FROM rooms")->fetch_assoc()['total'];
$users     = $conn->query("SELECT COUNT(*) AS total FROM visitors")->fetch_assoc()['total'];
?>
<div class="container" style="background-image: url('h3.png'); 
                             background-size: cover; 
                             background-position: center; 
                             min-height: 100vh; 
                             color: white;">
<div class="container mt-4">

    <div class="row">
        
        <!-- Buildings Card -->
        <div class="col-md-3">
            <div class="card text-white bg-primary mb-3 shadow">
                <div class="card-body">
                    <h5 class="card-title">Buildings</h5>
                    <p class="card-text fs-4"><?php echo $buildings; ?></p>
                </div>
            </div>
        </div>

        <!-- Rooms Card -->
        <div class="col-md-3">
            <div class="card text-white bg-success mb-3 shadow">
                <div class="card-body">
                    <h5 class="card-title">Rooms</h5>
                    <p class="card-text fs-4"><?php echo $rooms; ?></p>
                </div>
            </div>
        </div>

        <!-- Users Card -->
        <div class="col-md-3">
            <div class="card text-white bg-warning mb-3 shadow">
                <div class="card-body">
                    <h5 class="card-title">Users</h5>
                    <p class="card-text fs-4"><?php echo $users; ?></p>
                </div>
            </div>
        </div>

        <!-- Last Update Card (Static Example) -->
        <div class="col-md-3">
            <div class="card text-white bg-danger mb-3 shadow">
                <div class="card-body">
                    <h5 class="card-title">Last Map Update</h5>
                    <p class="card-text fs-6">Sept 5, 2025</p>
                </div>
            </div>
        </div>
    </div>
</div>
</div>


</body>
</html>