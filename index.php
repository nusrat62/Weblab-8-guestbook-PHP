<?php
include "db.php";

if (isset($_POST['name'])) {
    $name = $_POST['name'];
    $message = $_POST['message'];

    mysqli_query(
        $conn,
        "INSERT INTO student (name, message) VALUES ('$name', '$message')"
    );
}
?>

<?php
// Handle deletion request
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    $stmt = mysqli_prepare($conn, "DELETE FROM student WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $delete_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Guestbook</title>

<style>
body {
    font-family: 'Segoe UI', Tahoma, sans-serif;
    background: linear-gradient(135deg, #9fe6e0ff, #9face6);
    max-width: 700px;
    margin: 40px auto;
    padding: 20px;
    color: #333;
}
h2 {
    text-align: center;
    color: #222;
    margin-bottom: 30px;
    font-weight: 700;
    font-size: 28px;
}
form {
    background: #fff;
    padding: 25px 30px;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    margin-bottom: 40px;
}
form input,
form textarea {
    width: 100%;
    padding: 14px 16px;
    margin-bottom: 20px;
    border: 1.5px solid #ccc;
    border-radius: 10px;
    font-size: 16px;
    font-family: inherit;
    box-sizing: border-box;
    resize: vertical;
}
form button {
    width: 100%;
    padding: 16px;
    background: linear-gradient(135deg, #4caf50, #388e3c);
    border: none;
    border-radius: 12px;
    color: white;
    font-size: 18px;
    font-weight: 600;
}

.message-box {
    background: #fff;
    padding: 16px 20px;
    margin: 15px 0;
    border-radius: 14px;
    border-left: 6px solid #4CAF50;
    position: relative;
}

.message-box b {
    display: block;
    color: #2e7d32;
    font-size: 16px;
    margin-bottom: 8px;
    font-weight: 600;
}
.remove-btn {
    position: absolute;
    top: 12px;
    right: 12px;
    color: #f44336;
    text-decoration: none;
    font-size: 14px;
    font-weight: bold;
    background: transparent;
    padding: 6px 8px;
    border-radius: 6px;
}
.remove-btn:hover {
    text-decoration: underline;
    background: rgba(244,67,54,0.05);
} 
</style>

</head>
<body>

<h2>Guestbook</h2>

<form method="POST">
    <input type="text" name="name" placeholder="Your Name" required>
    <br><br>
    <textarea name="message" placeholder="Your Message" required></textarea>
    <br><br>
    <button type="submit">Submit</button>
</form>

<?php
$result = mysqli_query($conn, "SELECT * FROM student ORDER BY id desc");

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}

while ($row = mysqli_fetch_assoc($result)) {
    echo "<div class='message-box'>";
    echo "<a href='index.php?delete=" . $row['id'] . "' class='remove-btn' onclick='return confirm(\"Are you sure?\")'>Remove</a>";
    echo "<b>" . htmlspecialchars($row['name']) . "</b><br>";
    echo nl2br(htmlspecialchars($row['message']));
    echo "</div>";
}
?>

</body>
</html>