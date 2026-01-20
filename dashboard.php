<?php
require 'db.php';
require 'session.php';

if (isset($_POST['logout'])) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit;
}

if (!isset($_SESSION['user_id'])) {
    ?>
    <!DOCTYPE html>
    <html>
    <body>
        <h2>You are not logged in</h2>
        <a href="login.php"><button>Login</button></a>
    </body>
    </html>
    <?php
    exit;
}

$stmt = $pdo->prepare("SELECT email FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Dashboard </h2>

    <p>Welcome,<br><strong><?= htmlspecialchars($user['email']) ?></strong></p>

    <form method="post">
        <button type="submit" name="logout">Logout</button>
    </form>
</div>

</body>
</html>
