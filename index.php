<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="jumbotron mt-5">
                    <h1 class="display-4">Hello there, <?php echo $_SESSION['username']; ?>!</h1>
                    <p class="lead">Welcome to the user management system.</p>
                    <hr class="my-4">
                    <?php if ($_SESSION['is_admin']) : ?>
                        <a class="btn btn-primary btn-lg" href="all_users.php" role="button">Manage Users</a>
                    <?php endif; ?>
                    <a class="btn btn-danger btn-lg" href="logout.php" role="button">Logout</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>