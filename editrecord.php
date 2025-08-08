<html>
<body>

<?php
$id=$_POST['id'];
$username=$_POST['username'];
$password=$_POST['password'];

$con = mysqli_connect("localhost","root","mypass123","navtac");

// Check connection
if (mysqli_connect_errno())
  {
  echo "Failed to connect to MySQL: " . mysqli_connect_error();
  }

$qry="UPDATE user SET username='$username', password='$password' WHERE id='$id'";
$result=mysqli_query($con,$qry);

if($result)
{
header("location: viewuser.php");

}

else
{
	echo "failed to edit data into database";
}
?>



</body>
</html>

