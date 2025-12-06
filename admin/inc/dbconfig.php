<?php
 $hname='localhost';
 $uname='root';
 $pass='';
 $db='hbwebsite';
 $con=mysqli_connect($hname,$uname,$pass,$db);

 if(!$con){
     die("Database connection failed".mysqli_connect_error());
 }


?>