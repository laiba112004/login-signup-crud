<?php
$conn = mysqli_connect("localhost", "root", "mypass123", "navtac");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} 

$id = $_GET['id'];

$sql = "SELECT * FROM user WHERE id=$id";
$result = $conn->query($sql);

while($row = $result->fetch_assoc()) {
    $username = $row['username'];
    $password = $row['password'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit User</title>
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
        }

        .container {
            max-width: 500px;
            margin: auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            color: #343a40;
            margin-bottom: 30px;
        }

        form input[type="text"],
        form input[type="password"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 16px;
        }

        form input[type="submit"] {
            width: 100%;
            padding: 12px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }

        form input[type="submit"]:hover {
            background-color: #0056b3;
        }

        .back-btn {
            display: block;
            margin-top: 15px;
            text-align: center;
            font-size: 16px;
            color: #007bff;
            text-decoration: none;
        }

        .back-btn:hover {
            color: #0056b3;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Edit User</h1>
    <form name="registration" action="editrecord.php" method="post">
        <input type="hidden" name="id" value="<?php echo $id; ?>" required />
        <input type="text" name="username" value="<?php echo $username; ?>" required />
        <input type="text" name="password" value="<?php echo $password; ?>" required />
        <input type="submit" name="submit" value="Update" />
    </form>

    <a href="viewuser.php" class="back-btn">Back to Dashboard</a>
</div>

</body>
</html>
