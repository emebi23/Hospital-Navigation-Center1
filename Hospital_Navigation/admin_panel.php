<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hospital_navigation";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

$success_msg = "";
$error_msg = "";
   
        //  admin password
/*
$hash = password_hash("admin123", PASSWORD_DEFAULT);
$sql = "INSERT INTO admin_users (username, password) VALUES ('admin', '$hash')";
$conn->query($sql);


session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
*/


// ---------- ADD Building ----------
if (isset($_POST['add_building'])) {
    $name = $_POST['building_name'];
    $desc = $_POST['building_desc'];

    $stmt = $conn->prepare("INSERT INTO buildings (Name, Description) VALUES (?, ?)");
    $stmt->bind_param("ss", $name, $desc);
    if($stmt->execute()){
        $success_msg = "Building added successfully!";
    } else {
        $error_msg = "Error: ".$stmt->error;
    }
    $stmt->close();
}

// ---------- EDIT Building ----------
if (isset($_POST['edit_building'])) {
    $id = $_POST['building_id'];
    $name = $_POST['building_name'];
    $desc = $_POST['building_desc'];

    $stmt = $conn->prepare("UPDATE buildings SET Name=?, Description=? WHERE Id=?");
    $stmt->bind_param("ssi", $name, $desc, $id);
    if($stmt->execute()){
        $success_msg = "Building updated successfully!";
    } else {
        $error_msg = "Error: ".$stmt->error;
    }
    $stmt->close();
}

// ---------- DELETE Building ----------
if (isset($_GET['delete_building'])) {
    $id = $_GET['delete_building'];

    $stmt = $conn->prepare("DELETE FROM buildings WHERE Id=?");
    $stmt->bind_param("i", $id);
    if($stmt->execute()){
        $success_msg = "Building deleted successfully!";
    } else {
        $error_msg = "Error: ".$stmt->error;
    }
    $stmt->close();
}

// ---------- ADD Room ----------
if (isset($_POST['add_room'])) {
    $room_name = $_POST['room_name'];
    $room_no = $_POST['room_no'];
    $building_id = $_POST['building_id'];
    $desc = $_POST['room_desc'];
    $x = $_POST['x_coord'];
    $y = $_POST['y_coord'];

    $stmt = $conn->prepare("INSERT INTO rooms (Room_name, room_no, Building_id, description, x_coord, y_coord) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssissd", $room_name, $room_no, $building_id, $desc, $x, $y);
    if($stmt->execute()){
        $success_msg = "Room added successfully!";
    } else {
        $error_msg = "Error: ".$stmt->error;
    }
    $stmt->close();
}

// ---------- EDIT Room ----------
if (isset($_POST['edit_room'])) {
    $id = $_POST['room_id'];
    $room_name = $_POST['room_name'];
    $room_no = $_POST['room_no'];
    $building_id = $_POST['building_id'];
    $desc = $_POST['room_desc'];
    $x = $_POST['x_coord'];
    $y = $_POST['y_coord'];

    $stmt = $conn->prepare("UPDATE rooms SET Room_name=?, room_no=?, Building_id=?, description=?, x_coord=?, y_coord=? WHERE Id=?");
    $stmt->bind_param("ssissdi", $room_name, $room_no, $building_id, $desc, $x, $y, $id);
    if($stmt->execute()){
        $success_msg = "Room updated successfully!";
    } else {
        $error_msg = "Error: ".$stmt->error;
    }
    $stmt->close();
}

// ---------- DELETE Room ----------
if (isset($_GET['delete_room'])) {
    $id = $_GET['delete_room'];

    $stmt = $conn->prepare("DELETE FROM rooms WHERE Id=?");
    $stmt->bind_param("i", $id);
    if($stmt->execute()){
        $success_msg = "Room deleted successfully!";
    } else {
        $error_msg = "Error: ".$stmt->error;
    }
    $stmt->close();
}

// ---------- UPLOAD Map ----------
if (isset($_POST['upload_map']) && isset($_FILES['map_image'])) {
    $targetDir = "uploads/";
    if (!is_dir($targetDir)) mkdir($targetDir);

    $fileName = time() . "_" . basename($_FILES['map_image']['name']);
    $targetFilePath = $targetDir . $fileName;

    $allowed_types = ['image/jpeg','image/png','image/jpg'];
    if(in_array($_FILES['map_image']['type'], $allowed_types)){
        if (move_uploaded_file($_FILES['map_image']['tmp_name'], $targetFilePath)) {
            $stmt = $conn->prepare("INSERT INTO map_settings (map_image) VALUES (?)");
            $stmt->bind_param("s", $targetFilePath);
            if($stmt->execute()){
                $success_msg = "Map uploaded successfully!";
            } else {
                $error_msg = "Error: ".$stmt->error;
            }
            $stmt->close();
        } else {
            $error_msg = "Error uploading map!";
        }
    } else {
        $error_msg = "Only JPG or PNG files allowed!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel - Hospital Navigation</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="container py-4" style="background: linear-gradient(135deg, #020101ff, #cdcd28ff, #2fc7dcff); min-height:100vh; color:white;">

<h2 class="mb-4 text-center">  Hospital Navigation - Admin Panel</h2>

<?php
if($success_msg!="") echo "<div class='alert alert-success'>$success_msg</div>";
if($error_msg!="") echo "<div class='alert alert-danger'>$error_msg</div>";
?>

<!-- Nav Tabs -->
<ul class="nav nav-tabs" id="myTab" role="tablist">
  <li class="nav-item" role="presentation">
    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#buildings" type="button">Buildings</button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#rooms" type="button">Rooms</button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#map" type="button">Map</button>
  </li>
</ul>

<div class="tab-content mt-3">

    <!-- Buildings Section -->
    <div class="tab-pane fade show active" id="buildings">
        <h4>Add / Edit Building</h4>
        <form method="post">
            <input type="hidden" name="building_id" id="building_id">
            <input type="text" name="building_name" id="building_name" placeholder="Building Name" required class="form-control mb-2">
            <textarea name="building_desc" id="building_desc" placeholder="Description" class="form-control mb-2"></textarea>
            <button type="submit" name="add_building" class="btn btn-primary" id="add_btn">Add Building</button>
            <button type="submit" name="edit_building" class="btn btn-warning" id="edit_btn" style="display:none;">Update Building</button>
        </form>
        <hr>
        <h4>Building List</h4>
        <table class="table table-bordered">
            <tr><th>ID</th><th>Name</th><th>Description</th><th>Actions</th></tr>
            <?php
            $res = $conn->query("SELECT * FROM buildings");
            while ($row = $res->fetch_assoc()) {
                echo "<tr>
                    <td>{$row['Id']}</td>
                    <td>{$row['Name']}</td>
                    <td>{$row['Description']}</td>
                    <td>
                        <button class='btn btn-sm btn-warning editBuilding' 
                                data-id='{$row['Id']}' 
                                data-name='{$row['Name']}' 
                                data-desc='{$row['Description']}'>Edit</button>
                        <a href='?delete_building={$row['Id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Delete this building?\")'>Delete</a>
                    </td>
                </tr>";
            }
            ?>
        </table>
    </div>

    <!-- Rooms Section -->
    <div class="tab-pane fade" id="rooms">
        <h4>Add / Edit Room</h4>
        <form method="post">
            <input type="hidden" name="room_id" id="room_id">
            <input type="text" name="room_name" id="room_name" placeholder="Room Name" required class="form-control mb-2">
            <input type="text" name="room_no" id="room_no" placeholder="Room No" required class="form-control mb-2">
            <select name="building_id" id="room_building_id" class="form-control mb-2" required>
                <option value="">Select Building</option>
                <?php
                $res = $conn->query("SELECT * FROM buildings");
                while ($row = $res->fetch_assoc()) {
                    echo "<option value='{$row['Id']}'>{$row['Name']}</option>";
                }
                ?>
            </select>
            <textarea name="room_desc" id="room_desc" placeholder="Description" class="form-control mb-2"></textarea>
            <input type="text" name="x_coord" id="x_coord" placeholder="X Coord" class="form-control mb-2">
            <input type="text" name="y_coord" id="y_coord" placeholder="Y Coord" class="form-control mb-2">
            <button type="submit" name="add_room" class="btn btn-primary" id="add_room_btn">Add Room</button>
            <button type="submit" name="edit_room" class="btn btn-warning" id="edit_room_btn" style="display:none;">Update Room</button>
        </form>
        <hr>
        <h4>Room List</h4>
        <table class="table table-bordered">
            <tr><th>ID</th><th>Name</th><th>No</th><th>Building</th><th>Description</th><th>X</th><th>Y</th><th>Actions</th></tr>
            <?php
            $res = $conn->query("SELECT r.*, b.Name as BuildingName FROM rooms r 
                                LEFT JOIN buildings b ON r.Building_id=b.Id");
            while ($row = $res->fetch_assoc()) {
                echo "<tr>
                    <td>{$row['Id']}</td>
                    <td>{$row['Room_name']}</td>
                    <td>{$row['room_no']}</td>
                    <td>{$row['BuildingName']}</td>
                    <td>{$row['description']}</td>
                    <td>{$row['x_coord']}</td>
                    <td>{$row['y_coord']}</td>
                    <td>
                        <button class='btn btn-sm btn-warning editRoom' 
                                data-id='{$row['Id']}' 
                                data-name='{$row['Room_name']}' 
                                data-no='{$row['room_no']}'
                                data-building='{$row['Building_id']}'
                                data-desc='{$row['description']}'
                                data-x='{$row['x_coord']}'
                                data-y='{$row['y_coord']}'>Edit</button>
                        <a href='?delete_room={$row['Id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Delete this room?\")'>Delete</a>
                    </td>
                </tr>";
            }
            ?>
        </table>
    </div>

    <!-- Map Section -->
    <div class="tab-pane fade" id="map">
        <h4>Upload New Map</h4>
        <form method="post" enctype="multipart/form-data">
            <input type="file" name="map_image" class="form-control mb-2" required>
            <button type="submit" name="upload_map" class="btn btn-success">Upload</button>
        </form>
        <hr>
        <h4>Current Map</h4>
        <?php
        $res = $conn->query("SELECT * FROM map_settings ORDER BY uploaded_at DESC LIMIT 1");
        if ($row = $res->fetch_assoc()) {
            echo "<img src='{$row['map_image']}' class='img-fluid'>";
        } else {
            echo "No map uploaded yet.";
        }
        ?>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Fill building form for editing
document.querySelectorAll('.editBuilding').forEach(btn=>{
    btn.addEventListener('click', function(){
        document.getElementById('building_id').value = this.dataset.id;
        document.getElementById('building_name').value = this.dataset.name;
        document.getElementById('building_desc').value = this.dataset.desc;
        document.getElementById('add_btn').style.display = 'none';
        document.getElementById('edit_btn').style.display = 'inline-block';
    });
});

// Fill room form for editing
document.querySelectorAll('.editRoom').forEach(btn=>{
    btn.addEventListener('click', function(){
        document.getElementById('room_id').value = this.dataset.id;
        document.getElementById('room_name').value = this.dataset.name;
        document.getElementById('room_no').value = this.dataset.no;
        document.getElementById('room_building_id').value = this.dataset.building;
        document.getElementById('room_desc').value = this.dataset.desc;
        document.getElementById('x_coord').value = this.dataset.x;
        document.getElementById('y_coord').value = this.dataset.y;
        document.getElementById('add_room_btn').style.display = 'none';
        document.getElementById('edit_room_btn').style.display = 'inline-block';
    });
});
</script>
</body>
</html>
