<?php
session_start();
$conn = new mysqli("localhost", "root", "", "hospital_navigation");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM admin_users WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['admin'] = $username;
            header("Location: admin_panel.php");
            exit();
        } else {
            $error = "Invalid password!";
        }
    } else {
        $error = "No such user!";
    }
}
?>

<form method="post">
  <h2>Admin Login</h2>
  <input type="text" name="username" placeholder="Username" required><br>
  <input type="password" name="password" placeholder="Password" required><br>
  <button type="submit">Login</button>
  <?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>
</form>

