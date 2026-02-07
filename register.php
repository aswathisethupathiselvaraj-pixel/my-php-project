<?php
include "config/db.php";
?>

<h2>Register</h2>

<form method="POST">
Name: <input name="name" required><br><br>
Email: <input type="email" name="email" required><br><br>
Phone: <input name="phone" required><br><br>
Password: <input type="password" name="password" required><br><br>

Role:
<select name="role">
    <option>Admin</option>
    <option>Staff</option>
    <option>Employee</option>
</select><br><br>

<button>Register</button>
</form>

<?php
if ($_POST) {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $role = $_POST["role"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    if ($role == "Admin") {
        $sql = "INSERT INTO admins VALUES (NULL,'$name','$email','$phone','$password')";
    } elseif ($role == "Staff") {
        $sql = "INSERT INTO staffs VALUES (NULL,'$name','$email','$phone','$password')";
    } else {
        $sql = "INSERT INTO employees VALUES (NULL,'$name','$email','$phone','$password')";
    }

    if ($conn->query($sql)) {
        header("Location: login.php");
        exit;
    }
}
?>
