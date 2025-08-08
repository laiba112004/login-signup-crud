<?php
session_start();

if (isset($_POST['username']) && isset($_POST['password'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $con = mysqli_connect("localhost", "root", "mypass123", "navtac");

    if (mysqli_connect_errno()) {
        die("Failed to connect to MySQL: " . mysqli_connect_error());
    }

    // Use prepared statements to avoid SQL injection
    $stmt = $con->prepare("SELECT * FROM user WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $username, $password); // s = string
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $_SESSION['username'] = $username;
        $_SESSION['auth'] = 1;
        header('Location: welcome.php');
        exit();
    } else {
        echo "Unauthorized user";
    }

    $stmt->close();
    mysqli_close($con);
} else {
    echo "Please enter username and password.";
}
?>
