<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Create a connection to the database
    $conn = mysqli_connect("localhost", "root", "mypass123", "navtac");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Insert new user into the database
    $sql = "INSERT INTO user (username, password) VALUES ('$username', '$password')";

    if (mysqli_query($conn, $sql)) {
        echo "<p style='text-align:center;'>User registered successfully!</p>";
        echo "<p style='text-align:center;'><a href='viewuser.php'>Back to Dashboard</a></p>";
    } else {
        echo "<p style='text-align:center;'>Error: " . $sql . "<br>" . mysqli_error($conn) . "</p>";
    }

    // Close the connection
    mysqli_close($conn);
}
?>
