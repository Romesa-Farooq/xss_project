<!DOCTYPE html>
<html>
<head>
    <title>Stored XSS Demo</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f6f8;
            padding: 30px;
        }
        .box {
            background: white;
            padding: 20px;
            border-radius: 8px;
            width: 500px;
        }
        input, button {
            padding: 8px;
            width: 100%;
            margin-top: 10px;
        }
        .vuln { color: red; }
        .secure { color: green; }
    </style>


</head>
<body>

<div class="box">

<h2>Stored XSS Demonstration</h2>

<!-- 🔁 MODE SWITCH -->
<form method="GET">
    <button name="mode" value="vulnerable">Vulnerable Mode</button>
    <button name="mode" value="secure">Secure Mode</button>
</form>
<!-- Clear Button -->
<form method="post">
    <button type="submit" name="clear">❌ Clear All Comments</button>
</form>

<hr>

<!-- 💬 COMMENT FORM -->
<form method="POST">
   <input type="text" name="comment" placeholder="Enter comment or XSS payload">
    <button type="submit">Post Comment</button>
</form>

<?php
// SAVE COMMENT
if (isset($_POST['comment'])) {
    file_put_contents("comments.txt", $_POST['comment'] . "\n", FILE_APPEND);
}

// MODE SELECTION
$mode = $_GET['mode'] ?? 'secure';
?>

<hr>

<?php if ($mode == "vulnerable"): ?>
    <h3 class="vuln">🔴 Vulnerable Output</h3>
<?php else: ?>
    <h3 class="secure">🟢 Secure Output</h3>
<?php endif; ?>

<?php
// DISPLAY COMMENTS
if (file_exists("comments.txt")) {
    $comments = file("comments.txt");
    foreach ($comments as $c) {
        if ($mode == "vulnerable") {
            echo $c . "<br>";   // ❌ NO sanitization
        } else {
            echo htmlspecialchars($c, ENT_QUOTES, 'UTF-8') . "<br>"; // ✅ SECURE
        }
    }
}
?>
<?php
if (isset($_POST['clear'])) {
    file_put_contents("comments.txt", "");
}
?>



</div>
</body>
</html>
