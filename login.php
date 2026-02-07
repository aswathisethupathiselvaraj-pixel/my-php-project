<?php
include "config/db.php";
include "config/jwt.php";
?>

<h2>Login</h2>

<form method="POST">
Email: <input type="email" name="email"><br><br>
Password: <input type="password" name="password"><br><br>
<button name="login">Login</button>
<a href="register.php"><button type="button">Register Now</button></a>
</form>

<?php
if (isset($_POST["login"])) {

    $email = $_POST["email"];
    $password = $_POST["password"];

    $tables = [
        "admins" => "Admin",
        "staffs" => "Staff",
        "employees" => "Employee"
    ];

    $found = false;

    foreach ($tables as $table => $role) {

        $res = $conn->query("SELECT * FROM $table WHERE email='$email'");

        if ($res && $res->num_rows == 1) {
            $user = $res->fetch_assoc();

            if (password_verify($password, $user["password"])) {
                echo "<h3>Login successful</h3>";
                echo "Name: ".$user["name"]."<br>";
                echo "Role: $role<br>";

                if ($role != "Employee") {
                    $token = createToken([
                        "email"=>$email,
                        "role"=>$role
                    ]);
                    echo "Token: $token<br>";
                } else {
                    echo "No token for Employee<br>";
                }

                $found = true;
                break;
            }
        }
    }

    if (!$found) {
        echo "<b>Not yet registered</b>";
    }
}
?>
