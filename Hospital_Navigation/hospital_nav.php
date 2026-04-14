
<?php
$servername = "localhost";
$username = "root";      
$password = "";          
$dbname = "hospital_navigation"; 

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// Default query
    $sql = "SELECT * FROM rooms";
    // search

$search = isset($_GET['search']) ? trim($_GET['search']) : "";

// Base query
$sql = "SELECT id, Room_name, Building_id, room_no, description, y_coord, x_coord FROM rooms";
$params = [];
$types  = "";

if ($search !== "") {
    $sql .= " WHERE room_name LIKE ? OR building_id LIKE ? OR room_no LIKE ?";
    $like = "%".$search."%";
    $params = [$like, $like, $like];
    $types  = "sss";
}

$stmt = $conn->prepare($sql);
if ($types !== "") { $stmt->bind_param($types, ...$params); }
$stmt->execute();
$result = $stmt->get_result();

    $conn->close();

?>

