<?php
session_start();

// Simple authentication (change the credentials)
$admin_user = "admin";
$admin_pass = "password";

if (!isset($_SESSION["loggedin"])) {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if ($_POST["username"] == $admin_user && $_POST["password"] == $admin_pass) {
            $_SESSION["loggedin"] = true;
        } else {
            echo "Invalid credentials!";
        }
    } else {
?>
        <form method="post">
            <label>Username:</label>
            <input type="text" name="username" required>
            <label>Password:</label>
            <input type="password" name="password" required>
            <button type="submit">Login</button>
        </form>
<?php
        exit;
    }
}

// Database connection
$host = "localhost";
$dbname = "message_db";
$username = "root";
$password = "";

$conn = mysqli_connect($host, $username, $password, $dbname);

if (!$conn) {
    die("Connection error: " . mysqli_connect_error());
}

// Handle delete request
if (isset($_GET["delete"])) {
    $id = intval($_GET["delete"]);
    $delete_sql = "DELETE FROM users WHERE id = ?";
    $delete_stmt = mysqli_prepare($conn, $delete_sql);
    mysqli_stmt_bind_param($delete_stmt, "i", $id);
    mysqli_stmt_execute($delete_stmt);
    header("Location: admin.php"); // Refresh the page
    exit;
}

// Fetch all user data
$sql = "SELECT * FROM users ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/water.css@2/out/water.css">
</head>
<body>
    <h1>Admin Panel</h1>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Type</th>
            <th>Submitted At</th>
            <th>Action</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)) : ?>
            <tr>
                <td><?php echo htmlspecialchars($row["id"]); ?></td>
                <td><?php echo htmlspecialchars($row["name"]); ?></td>
                <td><?php echo htmlspecialchars($row["email"]); ?></td>
                <td><?php echo ($row["type"] == 1) ? "Muslim" : "Not Muslim"; ?></td>
                <td><?php echo htmlspecialchars($row["created_at"]); ?></td>
                <td><a href="admin.php?delete=<?php echo $row["id"]; ?>" onclick="return confirm('Are you sure?')">Delete</a></td>
            </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>

<?php mysqli_close($conn); ?>
