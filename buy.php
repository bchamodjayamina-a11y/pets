<?php
include 'config.php';

// Fetch all pets from database
 $sql = "SELECT * FROM pets ORDER BY created_at DESC";
 $result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Buy Pets</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Simple style for the hidden contact box */
        .contact-box {
            display: none; /* Hidden by default */
            margin-top: 10px;
            border-top: 1px solid #eee;
            padding-top: 10px;
        }
    </style>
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
    <h2 style="margin-bottom: 20px;">Available Pets</h2>
    
    <div class="pet-grid">
        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                ?>
                <div class="pet-card">
                    <!-- Display Image. Use placeholder if missing -->
                    <img src="<?php echo $row['image_path']; ?>" alt="<?php echo $row['pet_name']; ?>">
                    
                    <div class="pet-card-body">
                        <h3><?php echo htmlspecialchars($row['pet_name']); ?></h3>
                        <p><strong>Type:</strong> <?php echo htmlspecialchars($row['pet_type']); ?></p>
                        <p><?php echo htmlspecialchars($row['description']); ?></p>
                        
                        <!-- Button to toggle contact info -->
                        <button class="btn btn-secondary" onclick="toggleContact(<?php echo $row['id']; ?>)">
                            Contact Seller
                        </button>
                        
                        <!-- Hidden Contact Info Box -->
                        <div id="contact-<?php echo $row['id']; ?>" class="contact-box">
                            <p><strong>Email:</strong> <?php echo htmlspecialchars($row['email']); ?></p>
                            <p><strong>Phone:</strong> <?php echo htmlspecialchars($row['phone']); ?></p>
                        </div>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<p>No pets listed yet. Be the first to sell!</p>";
        }
        ?>
    </div>
</div>

<!-- Minimal JavaScript for interaction -->
<script>
    function toggleContact(id) {
        var box = document.getElementById('contact-' + id);
        if (box.style.display === "block") {
            box.style.display = "none";
        } else {
            box.style.display = "block";
        }
    }
</script>

</body>
</html>