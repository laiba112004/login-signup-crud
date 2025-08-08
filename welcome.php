<?php

session_start();

if($_SESSION['username']==true)
{

echo "welcome to PHP".$_SESSION['username'];
header("location: viewuser.php");

}

else
{
 echo "kithay pain ??????????????";
header("location: signin.html");
}


?>
<br>
<a href="logout.php">logout</a>