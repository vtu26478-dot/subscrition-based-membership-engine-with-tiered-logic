<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("../config/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // 🔍 Check if email already exists
    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    if (mysqli_num_rows($check) > 0) {
        echo "❌ Email already registered!";
    } else {

        // 🔐 Hash password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // 📝 Insert user
        $sql = "INSERT INTO users (name, email, password)
                VALUES ('$name', '$email', '$hashed_password')";

        if (mysqli_query($conn, $sql)) {
            echo "✅ Registration successful!";
        } else {
            echo "❌ Error: " . mysqli_error($conn);
        }
    }
}
?>

<h2>Register</h2>

<form method="POST">
    Name: <input type="text" name="name" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <button type="submit">Register</button>
</form>