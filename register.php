<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $password = htmlspecialchars($_POST['password']);

    // File upload
    
    $target_dir = "uploads/";

    //make sure file is selected
    if (isset($_FILES["profile"]) && $_FILES["profile"]["error"] == 0) {
    $target_file = $target_dir . basename($_FILES["profile"]["name"]);
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Save user data (for demo, store in session)
    session_start();
    //allow only jpg annd png
    if ($imageFileType == "jpg" || $imageFileType == "jpeg" || $imageFileType == "png") {

    if (move_uploaded_file($_FILES["profile"]["tmp_name"], $target_file)) {
    $_SESSION['user'] = [
        'name' => $name,
        'email' => $email,
        'password' => $password,
        'profile' => $target_file
    ];

    header("Location: login.php");
    

    } else {
            echo "Error uploading file.";
        }

    } else {
        echo "Only JPG and PNG files are allowed.";
    }
    } else{
        echo " Please select an image";
    }
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
     <title>Register</title>
    <link rel="stylesheet" href="css/register.css">
</head>
<body>
<h2>Register</h2>
<form method="POST" enctype="multipart/form-data">
    Name: <input type="text" name="name" required><br>
    Email: <input type="email" name="email" required><br>
    Password: <input type="password" name="password" required><br>
    Profile Image: <input type="file" name="profile" required><br>
    <button type="submit">Register</button>
</form>
</body>
</html>