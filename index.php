<!DOCTYPE html>
<html>
<head>
    <title>Login | XSS Project</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="container">
    <h2>Login</h2>

    <form method="GET" action="dashboard.php">
        <input type="text" name="username" placeholder="Username">
        <input type="password" placeholder="Password">
        <button type="submit">Login</button>
    </form>
<form method="post">
    <button type="submit" name="clear">Clear All Comments</button>
</form>

</div>

</body>
</html>
