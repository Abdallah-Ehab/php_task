<?php
require "../style/navbar.php";
require "db_connection.php";

if (!isset($_COOKIE['user_id'])) {
    header("location:login.php");
    exit;
}

// Fetch all users
$query = "SELECT * FROM users";
$stmt = $connection->prepare($query);
$stmt->execute();
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h1>Admin Panel</h1>
<?php
require "../style/navbar.php";
if (isset($_GET["message"])) {
    echo "<p class='alert alert-success w-57 text-center'>" . $_GET["message"] . "</p>";
}

?>
<div style="display:flex; flex-wrap:wrap; gap:20px;">
<?php foreach($users as $user): ?>
    <div style="border:1px solid #ccc; padding:15px; width:250px;">
        <h3><?= $user['name'] ?></h3>
        <p><?= $user['email'] ?></p>

        <!-- Update Button -->
        <a href="edit_user.php?id=<?= $user['id'] ?>">
            <button>Update</button>
        </a>

        <!-- Delete Button -->
        <form method="POST" action="server.php" style="margin-top:10px;">
            <input type="hidden" name="id" value="<?= $user['id'] ?>">
            <button type="submit" name="deleteUser">Deletee</button>
        </form>
    </div>
<?php endforeach; ?>
</div>