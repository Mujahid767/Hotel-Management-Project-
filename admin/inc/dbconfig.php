<?php
 $hname='localhost';
 $uname='root';
 $pass='';
 $db='hbwebsite';
 $con=mysqli_connect($hname,$uname,$pass,$db);

 if(!$con){
     die("Database connection failed".mysqli_connect_error()); //die function stops the script execution if connection fails
 }
 //here under filteration function we are sanitizing the user input to prevent sql injection and cross site scripting attacks and the data is array
 function filteration($data){
    foreach($data as $key=>$value){
        $data[$key]=trim($value);//removes whitespace from both sides of a string
        $data[$key]=stripslashes($value);//removes backslashes
        $data[$key]=htmlspecialchars($value);//converts special characters to HTML entities
        $data[$key]=strip_tags($value);//removes HTML and PHP tags from a string
    }
    return $data;
 }
 function select($sql, $values, $datatypes)
 {
     $con = $GLOBALS['con'];//global connection variable
 
     if ($stmt = mysqli_prepare($con, $sql)) { // prepare statement
 
         mysqli_stmt_bind_param($stmt, $datatypes, ...$values); //...bind values
 
         if (mysqli_stmt_execute($stmt)) { // execute
             $res = mysqli_stmt_get_result($stmt);
             mysqli_stmt_close($stmt);
             return $res;
         } else {
             mysqli_stmt_close($stmt);
             die("Query execution failed");
         }
 
     } else {
         die("Query preparation failed: " . mysqli_error($con));
     }
 }
 
?>