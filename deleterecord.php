<html>
<body>

<?php
$id=$_GET['id'];


$con = mysqli_connect("localhost","root","mypass123","navtac");

// Check connection
if (mysqli_connect_errno())
  {
  echo "Failed to connect to MySQL: " . mysqli_connect_error();
  }

$qry="DELETE FROM user WHERE id=$id";
$result=mysqli_query($con,$qry);

if($result)
{
header("location: viewuser.php");

}

else
{
	echo "failed to delete data into database";
}
?>



</body>
</html>



