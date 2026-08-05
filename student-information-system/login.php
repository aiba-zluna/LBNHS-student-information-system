<?php

	session_start();
	$lrn="";
	$lastname="";
	
	
	$errors=array();
	$db=mysqli_connect('localhost','root','','student_database');

// If form submitted, insert values into the database.
if (isset($_POST['loginid'])){
        // removes backslashes
 $loginid = stripslashes($_REQUEST['loginid']);
        //escapes special characters in a string
 $loginid = mysqli_real_escape_string($db,$loginid);
 $password = stripslashes($_REQUEST['password']);
 $password = mysqli_real_escape_string($db,$password);
 //Checking is user existing in the database or not
        $query = "SELECT * FROM `users_tbl` WHERE loginid='$loginid'
and password='$password'";
 $result = mysqli_query($db,$query) or die(mysql_error());
 $rows = mysqli_num_rows($result);
        if($rows==1){
     $_SESSION['loginid'] = $loginid;
            // Redirect user to profile.php
     header("Location: profile.php");
         }else{
 echo "<div class='form'>
<h3>Login ID/password is incorrect.</h3></div>";
 }
    }
		

?>