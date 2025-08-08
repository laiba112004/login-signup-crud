<?php

$username=$_POST['username'];
$password=$_POST['password'];


$con = mysqli_connect("localhost","root","mypass123","navtac");

// Check connection
if (mysqli_connect_errno())
  {
  echo "Failed to connect to MySQL: " . mysqli_connect_error();
  }


 $qry="INSERT into `user` (username, password)VALUES ('$username', '$password')";
 $result=mysqli_query($con,$qry);



if($result)
{
header("location: signin.html");

}

else
{
	echo "failed to insert data into database";
}
?>

