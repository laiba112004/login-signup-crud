<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>User Dashboard</title>
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
        }

        h1 {
            text-align: center;
            color: #343a40;
            margin-bottom: 30px;
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px 15px;
            text-align: center;
        }

        th {
            background-color: #007bff;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        a {
            text-decoration: none;
            padding: 6px 12px;
            color: white;
            border-radius: 6px;
        }

        .edit-btn {
            background-color: #28a745;
        }

        .delete-btn {
            background-color: #dc3545;
        }

        .add-btn {
            display: inline-block;
            margin-bottom: 20px;
            padding: 10px 20px;
            background-color: #17a2b8;
            color: white;
            border-radius: 8px;
            text-decoration: none;
        }

        .add-btn:hover {
            background-color: #138496;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>User Management Dashboard</h1>
    <a href="register.php" class="add-btn">+ Add New User</a>

    <?php
    $conn = mysqli_connect("localhost", "root", "mypass123", "navtac");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    } 

    $sql = "SELECT * from user";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<table>
                <tr><th>ID</th><th>Username</th><th>Password</th><th>Edit</th><th>Delete</th></tr>";
        
        while($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['username']}</td>
                    <td>{$row['password']}</td>
                    <td><a href='edit.php?id={$row['id']}' class='edit-btn'>Edit</a></td>
                    <td><a href='deleterecord.php?id={$row['id']}' class='delete-btn' onclick=\"return confirm('Are you sure you want to delete this user?');\">Delete</a></td>
                  </tr>";
        }

        echo "</table>";
    } else {
        echo "<p style='text-align:center;'>No users found.</p>";
    }

    $conn->close();
    ?>
</div>

</body>
</html>
