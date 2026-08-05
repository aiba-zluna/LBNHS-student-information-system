<?php

	session_start();
	$lrn="";
	$lastname="";
	
	
	$errors=array();
	$db=mysqli_connect('localhost','root','','student_database');

if(isset($_POST['register'])){
	$lrn=mysqli_real_escape_string($db,$_POST['lrn']);
	$lastname=mysqli_real_escape_string($db,$_POST['last_name']);
	$firstname=mysqli_real_escape_string($db,$_POST['first_name']);
	$middlename=mysqli_real_escape_string($db,$_POST['middle_name']);
	$birthdate=mysqli_real_escape_string($db,$_POST['birthdate']);
	$age=mysqli_real_escape_string($db,$_POST['age']);
	$gender=mysqli_real_escape_string($db,$_POST['gender']);
	$contactnumber=mysqli_real_escape_string($db,$_POST['contact_number']);
	$section=mysqli_real_escape_string($db,$_POST['section']);
	$gradelevel=mysqli_real_escape_string($db,$_POST['grade_level']);
	$adviser=mysqli_real_escape_string($db,$_POST['adviser']);
	$guardian=mysqli_real_escape_string($db,$_POST['guardian']);
	$guardiansnumber=mysqli_real_escape_string($db,$_POST['guardians_number']);
	$fathersname=mysqli_real_escape_string($db,$_POST['fathers_name']);
	$maidenname=mysqli_real_escape_string($db,$_POST['maiden_name']);
	$religion=mysqli_real_escape_string($db,$_POST['religion']);
	$mothertongue=mysqli_real_escape_string($db,$_POST['mother_tongue']);
	$dialects=mysqli_real_escape_string($db,$_POST['dialects']);
	$currentresidence=mysqli_real_escape_string($db,$_POST['current_residence']);
	$loginid=mysqli_real_escape_string($db,$_POST['loginid']);
	$password=mysqli_real_escape_string($db,$_POST['password']);
	$confirmpassword=mysqli_real_escape_string($db,$_POST['confirm_password']);
if (empty($lrn)){
	array_push($errors,"LRN is Required!!");
}
if (empty($loginid)){
	array_push($errors,"LogIn ID is Required!!");
}
if (empty($password)){
	array_push($errors,"Password is Required!!");
}
if (empty($confirmpassword)){
	array_push($errors,"Confirm Password is Required!!");
}


if ($password !=$confirmpassword){
	array_push($errors,"Passwords do not match");
}
if (count($errors)==0){
	//$password=md5($password);
	$sql="INSERT INTO users_tbl(lrn,last_name,first_name,middle_name,birthdate,age,gender,contact_number,section,grade_level,adviser,guardian,guardians_number,
	fathers_name,maiden_name,religion,mother_tongue,dialects,current_residence,loginid,password)
	VALUES ('$lrn','$lastname','$firstname','$middlename','$birthdate','$age','$gender','$contactnumber','$section','$gradelevel','$adviser',
'$guardian','$guardiansnumber','$fathersname','$maidenname','$religion','$mothertongue','$dialects','$currentresidence','$loginid','$password')";

	mysqli_query($db,$sql);
	$_SESSION['loginid']=$loginid;
	$_SESSION['success']="Welcome, User!";
	header('location:register.php');
}
}

?>