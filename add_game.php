<?php
include("database.php");
$message ="";
if($_SERVER["REQUEST_METHOD"] === "POST"){

    $name = $_POST["name"];
    $price = $_POST["price"];
    $stmt = $conn->prepare("INSERT INTO games (name, price) VALUES (?, ?)");
    $stmt->bind_param("sd", $name, $price);
    if($stmt->execute()):{

        $message = "Game added successfully!";

        exit;

    }else:{

        $message = "An error occured while adding game!";
    }
    endif;
}



?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>Add Game</title>
</head>
<body>

<h2>Add New Game</h2>

<?php echo $message; ?>

<form method="POST">
    <label>:Game Name</label><br>
    <input type="text" name="name" required><br><br>

    <label>:Price</label><br>
    <input type="number" name="price" required><br><br>

    <button type="submit">Save</button>
</form>

<a href="همون فایل نمایشت.php">Show</a>

</body>
</html>
