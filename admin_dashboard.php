<?php
include("database.php");
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {

    $message = "";
    header("Location: auth.php");
}

$result = $conn->query("SELECT * FROM games");

while($row = $result->fetch_assoc()):
    ?>

    <div>

        <p> <?php echo htmlspecialchars($row["name"]); ?></p>
        <p> <?php echo number_format($row["price"]); ?>$</p>
        <a href="edit_game.php?id=<?php echo $row['id']; ?>">Edit</a>
        <a href="delete_game.php?id=<?php echo $row['id']; ?>"
           onclick="return confirm('Are you sure?')">Delete</a>

    </div>

<?php endwhile; ?>

    <div>
        <a href="add_game.php"> + </a>
    </div>
