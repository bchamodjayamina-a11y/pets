<?php
include 'config.php';

 $message = "";

// Handle Form Submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $pet_name = mysqli_real_escape_string($conn, $_POST['pet_name']);
    $pet_type = mysqli_real_escape_string($conn, $_POST['pet_type']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    
    $image_name = $_FILES['image']['name'];
    $image_tmp = $_FILES['image']['tmp_name'];
    $target_dir = "uploads/";
    
    // Create uploads folder if not exists
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $target_file = $target_dir . basename($image_name);

    // Move uploaded file and insert into DB
    if (move_uploaded_file($image_tmp, $target_file)) {
        $sql = "INSERT INTO pets (pet_name, pet_type, description, image_path, email, phone) 
                VALUES ('$pet_name', '$pet_type', '$description', '$target_file', '$email', '$phone')";
        
        if (mysqli_query($conn, $sql)) {
            $message = "Pet listed successfully!";
        } else {
            $message = "Error: " . mysqli_error($conn);
        }
    } else {
        $message = "Error uploading image.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Sell a Pet</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <a href="index.php" class="logo">PetMarket</a>
    <div class="links">
        <a href="index.php">Home</a>
        <a href="buy.php">Buy Pets</a>
        <a href="sell.php">Sell a Pet</a>
    </div>
</nav>

<div class="container">
    <div class="form-box">
        <h2>Sell Your Pet</h2>
        <p style="margin-bottom:20px;">Fill the form below to list your pet.</p>

        <?php if ($message): ?>
            <p style="color:green; font-weight:bold;"><?php echo $message; ?></p>
        <?php endif; ?>

        <form action="sell.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Pet Image:</label>
                <input type="file" name="image" accept="image/*" required>
            </div>
            <div class="form-group">
                <label>Pet Name:</label>
                <input type="text" name="pet_name" required>
            </div>
            <div class="form-group">
                <label>Pet Type (e.g., Dog, Cat):</label>
                <input type="text" name="pet_type" required>
            </div>
            <div class="form-group">
                <label>Description:</label>
                <textarea name="description" rows="4"></textarea>
            </div>
            <div class="form-group">
                <label>Your Email:</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Phone Number:</label>
                <input type="text" name="phone" required>
            </div>
            <button type="submit" class="btn">Submit Listing</button>
        </form>
    </div>
</div>

</body>
</html>