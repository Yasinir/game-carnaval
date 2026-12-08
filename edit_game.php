<?php
include("database.php");
$message = "";
$id = $_GET['id']??0;
if($_SERVER["REQUEST_METHOD"] === "POST"){

    $name = $_POST["name"];
    $price = $_POST["price"];
    $stmt = $conn->prepare("UPDATE games SET name = ?, price = ? WHERE id = ?");
    $stmt->bind_param("sdi", $name, $price, $id);

    if($stmt->execute()){

        $stmt->close();

    }else{

        $message = "error";

    }

}

$stmt = $conn->prepare("SELECT * FROM games WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$game = $result->fetch_assoc();
$stmt->close();

if(!$game){

    $message = "Game Not Found";
}

?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>Edit Game</title>
</head>
<body>

<h2>Edit Game</h2>

<?php echo $message; ?>

<form method="POST">
    <label>:Game Name</label><br>
    <input type="text" name="name" value="<?php echo htmlspecialchars($game['name']); ?>" required><br><br>

    <label>Price:</label><br>
    <input type="number" name="price" value="<?php echo $game['price']; ?>" required><br><br>

    <button type="submit">Save</button>
</form>

<a href="products.php">Exit</a>

</body>
</html>
