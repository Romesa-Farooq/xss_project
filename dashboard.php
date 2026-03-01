<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="container">
    <h2>Dashboard</h2>

    <?php
    if (isset($_GET['username'])) {
        echo "<p>Welcome " . $_GET['username'] . "</p>";
    }
    ?>

    <div class="link">
        <a href="comment.php">Stored XSS Demo</a>
    </div>
</div>

</body>
</html>
