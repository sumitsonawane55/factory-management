
<?php
$host = 'localhost';
$user = 'root';
$pass = ''; // Default XAMPP/WAMP password
$db   = 'factory_management';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
