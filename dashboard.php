<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard | Online Food Management</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="header">
    <h1>🍽 Online Food Management</h1>
</header>

<nav class="nav">
    <a href="index.html">Home</a>
    <a href="#">Menu</a>
    <a href="#">My Orders</a>
    <a href="logout.php" class="logout">Logout</a>
</nav>

<div class="container">

    <!-- Profile Section -->
    <div class="profile-card">
        <img src="<?php echo $user['profile']; ?>" class="profile-img" alt="Profile Image">
        <h2>Welcome, <?php echo $user['name']; ?> 👋</h2>
        <p>Email: <?php echo $user['email']; ?></p>
        <p>Status: <span class="active">Active User</span></p>
    </div>

    <!-- Quick Actions -->
    <div class="actions">
        <div class="card">
            <h3>🛒 Order Food</h3>
            <p>Browse delicious meals and place an order.</p>
            <button>Order Now</button>
        </div>

        <div class="card">
            <h3>📦 Track Orders</h3>
            <p>Check the status of your recent orders.</p>
            <button>Track</button>
        </div>

        <div class="card">
            <h3>⚙ Update Profile</h3>
            <p>Edit your personal information.</p>
            <button>Edit</button>
        </div>
    </div>

    <!-- Food Gallery -->
    <h2 class="section-title">Popular Meals 🍕🍔🍜</h2>

    <div class="food-gallery">
        <div class="food-card">
            <img src="images/pizza.jpeg" alt="Pizza">
            <h4>Delicious Pizza</h4>
        </div>

        <div class="food-card">
            <img src="images/burger.jpg" alt="Burger">
            <h4>Cheese Burger</h4>
        </div>

        <div class="food-card">
            <img src="images/pasta.jpg" alt="Pasta">
            <h4>Italian Pasta</h4>
        </div>

        <div class="food-card">
            <img src="images/jollof.jpg" alt="Jollof">
            <h4>Jollof Rice</h4>
        </div>

        <div class="food-card">
            <img src="images/braised.jpg" alt="Braised Rice">
            <h4>Braised Rice With Pork</h4>
        </div>

        
        <div class="food-card">
            <img src="images/chicken.jpg" alt="Roasted Chicken With Gravy">
            <h4>Roast Chicken With gravy</h4>
        </div>

        
        <div class="food-card">
            <img src="images/fried-yam.jpg" alt="French Fries">
            <h4>French Fries Chips</h4>
        </div>

        
        <div class="food-card">
            <img src="images/noddles.jpg" alt="Noddles">
            <h4>Stir-Fried Noodles</h4>
        </div>
    </div>
</div>

<footer class="footer">
    <p>&copy; <?php echo date("Y"); ?> Online Food Management Project_Group 12 | All Rights Reserved</p>
</footer>

</body>
</html>