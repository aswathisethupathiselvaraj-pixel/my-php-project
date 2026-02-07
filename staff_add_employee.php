<?php
include "config/db.php";
include "config/jwt.php";

if (!isset($_GET["token"])) die("Token not provided");

$data = decodeToken($_GET["token"]);

if ($data["role"] != "Staff") {
    die("Access denied. Your role is ".$data["role"]);
}
?>

<form method="POST">
Name: <input name="name"><br>
Email: <input name="email"><br>
Phone: <input name="phone"><br>
Password: <input type="password" name="password"><br>
<button>Add Employee</button>
</form>

<?php
if ($_POST) {
    $pass = password_hash($_POST["password"], PASSWORD_DEFAULT);
    $conn->query("INSERT INTO employees VALUES (NULL,'$_POST[name]','$_POST[email]','$_POST[phone]','$pass')");
    echo "Employee added";
}
?>
