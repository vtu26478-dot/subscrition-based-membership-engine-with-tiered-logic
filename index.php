<?php
session_start();

// 🔐 Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

// ✅ DB connection
include("../config/db.php");

// Get user data
$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
?>

<!-- HEADER -->
<div style="background:black; color:white; padding:15px;">
    <h2>Membership Website</h2>
</div>

<h2>Dashboard</h2>

<p>Welcome <?php echo $user_name; ?> 👋</p>

<a href="../logout.php">Logout</a>

<hr>

<!-- SUBSCRIPTION STATUS -->
<?php
$query = "SELECT plans.name, subscriptions.end_date 
          FROM subscriptions 
          JOIN plans ON subscriptions.plan_id = plans.id
          WHERE subscriptions.user_id = $user_id
          ORDER BY subscriptions.id DESC LIMIT 1";

$result = mysqli_query($conn, $query);

if ($row = mysqli_fetch_assoc($result)) {

    $end_date = $row['end_date'];

    echo "<h3>Your Subscription</h3>";
    echo "Plan: " . $row['name'] . "<br>";
    echo "Valid till: " . $end_date . "<br>";

    if (strtotime($end_date) < time()) {
        echo "<p style='color:red;'>❌ Expired</p>";
    } else {
        echo "<p style='color:green;'>✅ Active</p>";
    }

} else {
    echo "<p>No active subscription</p>";
}
?>

<hr>

<!-- PLANS -->
<h3>Available Plans</h3>

<div style="display:flex; gap:20px; flex-wrap:wrap;">

<?php
$result = mysqli_query($conn, "SELECT * FROM plans");

while ($row = mysqli_fetch_assoc($result)) {
?>

<div style="border:1px solid #ddd; padding:15px; width:250px; border-radius:10px; box-shadow:0 0 10px #ccc; text-align:center;">

    <img src="../<?php echo $row['image']; ?>" 
         style="width:100%; height:150px; object-fit:cover; border-radius:8px;">

    <h3><?php echo $row['name']; ?></h3>

    <p>💰 ₹<?php echo $row['price']; ?></p>
    <p>⏳ <?php echo $row['duration']; ?> days</p>

    <a href="subscribe.php?plan_id=<?php echo $row['id']; ?>" 
       style="display:inline-block; padding:10px 15px; background:blue; color:white; border-radius:5px; text-decoration:none;">
       Subscribe
    </a>

</div>

<?php } ?>

</div>