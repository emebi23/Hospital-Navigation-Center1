<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hospital_navigation";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: ".$conn->connect_error);


//  users count

$page = basename($_SERVER['PHP_SELF']);

if (!isset($_SESSION['visited_map']))
 {
$stmt = $conn->prepare("INSERT INTO visitors (page) VALUES (?)");
$stmt->bind_param("s", $page);
$stmt->execute();
$stmt->close();
 $_SESSION['visited_map'] = true;
}

//  count total visits for this page
$result = $conn->query("SELECT COUNT(*) AS total FROM visitors WHERE page='$page'");
$totalVisits = $result->fetch_assoc()['total'];

//echo "Total visitors on this page: " . $totalVisits;





$search = isset($_GET['search']) ? trim($_GET['search']) : "";

// Find the room/department in database
$marker = null;
if($search !== ""){
    $sql = "SELECT Room_name, Building_id, room_no, description, y_coord, x_coord
            FROM rooms WHERE room_name LIKE ?";
    $stmt = $conn->prepare($sql);
    $like = "%".$search."%";
    $stmt->bind_param("s", $like);
    $stmt->execute();
    $result = $stmt->get_result();
    if($row = $result->fetch_assoc()){
        $marker = [
            'y' => $row['y_coord'],
            'x' => $row['x_coord'],
            'name' => $row['Room_name'],
            'building' => $row['Building_id'],
            'room' => $row['room_no'],
            'description' => $row['description']
        ];
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Hospital Map</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <style>#map { width: 800px; height: 600px; }

body {
  margin: 0;
  padding: 0;
 
  font-family: Arial, sans-serif;
  background: linear-gradient(135deg, #d6d6d6 0%, #f9f9f9 25%, #bfbfbf 50%, #f0f0f0 75%, #c2c2c2 100%);
  background-attachment: fixed;
  background-size: cover; /* makes it fill the screen */
}
h1{
    color: #177cabff;              
    background: linear-gradient(135deg,#00a0ff,#00d084);
   -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    font-weight: 700;
    letter-spacing: .5px;
}


    </style>
</head>
<body>
<h1>Hospital Map</h1>
<div id="map"></div>

<script>
var mapBounds = [[0,0],[612,1002]]; // adjust to your image size
var map = L.map('map', {crs:L.CRS.Simple, minZoom:-1, maxZoom:4});
var image = L.imageOverlay('hospital_map.png', mapBounds).addTo(map);
map.fitBounds(mapBounds);

<?php if($marker){ ?>
    var coords = [<?php echo $marker['y']; ?>, <?php echo $marker['x']; ?>];
    var marker = L.marker(coords).addTo(map);
    map.setView(coords, 2); // zoom to the marker
    marker.bindPopup("<b><?php echo $marker['name']; ?></b><br>Building: <?php echo $marker['building']; ?><br>Room: <?php echo $marker['room']; ?><br><?php echo $marker['description']; ?>").openPopup();
<?php } ?>
</script>
</body>
</html>

