<?php
session_start();
include("../config/db.php");

$user_id = $_SESSION['user_id'];
$plan_id = $_GET['plan_id'];

// 🔍 Check existing active subscription
$check = mysqli_query($conn, "SELECT * FROM subscriptions 
                             WHERE user_id=$user_id 
                             AND end_date >= CURDATE()");

if (mysqli_num_rows($check) > 0) {
    echo "⚠️ You already have an active subscription!";
    echo "<br><a href='index.php'>Go Back</a>";
    exit();
}

// Get plan
$plan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM plans WHERE id=$plan_id"));

$start_date = date("Y-m-d");
$end_date = date("Y-m-d", strtotime("+".$plan['duration']." days"));

// Insert
$sql = "INSERT INTO subscriptions (user_id, plan_id, start_date, end_date)
        VALUES ('$user_id', '$plan_id', '$start_date', '$end_date')";

if (mysqli_query($conn, $sql)) {
    echo "✅ Subscription Activated!";
    echo "<br><a href='index.php'>Go Back</a>";
} else {
    echo "❌ Error: " . mysqli_error($conn);
}
?>