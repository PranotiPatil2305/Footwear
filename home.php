<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: lo.php");
    exit();
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Footwear Collection</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="homestyle.css">
</head>
<body>
    <header>
<nav>
        <div class="logo">
            <img src="image/logo.jpg" alt="Logo">
        </div>
        <ul class="navbar">
            <li><a href="home.php"><i class="fas fa-home"></i> Home</a></li>
             
           
            <li> <a href="category.php" class="dropbtn">Product</a></li>
             <li><a href="aboutus.php"><i class="fas fa-infp-circle"></i>About Us</a></li>
            <li><a href="contact.php"><i class="fas fa-envelope"></i>Contact Us</a></li>
            <li><a href="feed.php">Feedback</a></li>

        </ul>
        <div class="nav-buttons">
      <div class="logout">
        <a href="logout.php">Logout</a>
      </div>
      <div class="login">
        <a href="lo.php"><i class="fas fa-user-circle"></i> </a>
      </div>
      </div>
    </nav>
</header>
            <footer>
        &copy; © 2025 Footwear Co. All rights reserved.
    </footer>    

    </nav>     
</body>
</html>

