<?php include('servers.php'); ?>
<html>
<head>
<title>Student Information System</title>
<link href= "./css/register.css" rel='stylesheet' type='text/css'>
</head>

<body>
<form action="register.php" method="post">
	
<center>
<img src="create a new account.png">
<table style="width:60%">
  <tr>
    <td>
		<div class="input">
	<label>LRN</label>
	<input type="text" name="lrn" required>
		</div>
	</td>
    <td>
		<div class="input">
	<label>Guardian</label>
	<input type="text" name="guardian" required>
		</div>
	</td>
	</tr>
  
	<tr>
    <td>
		<div class="input">
	<label>Last Name</label>
	<input type="text" name="last_name" required>
		</div>
	</td>
    <td>
		<div class="input">
	<label>Guardian's Number</label>
	<input type="text" name="guardians_number">
		</div>
	</td>
	</tr>
  
   <tr>
    <td>
		<div class="input">
	<label>First Name</label>
	<input type="text" name="first_name" required>
		</div>
	</td>
    <td>
		<div class="input">
	<label>Father's Name</label>
	<input type="text" name="fathers_name" required>
		</div>
	</td>
	</tr>
  
	<tr>
    <td>
		<div class="input">
	<label>Middle Name</label>
	<input type="text" name="middle_name" required>
		</div>
	</td>
    <td>
		<div class="input">
	<label>Mother's Maiden Name</label>
	<input type="text" name="maiden_name" required>
		</div>
	</td>
	</tr>
  
	<tr>
    <td>
		<div class="input">
	<label>Birthdate</label>
	<input type="text" name="birthdate" required>
		</div>
	</td>
    <td>
		<div class="input">
	<label>Religion</label>
	<input type="text" name="religion">
		</div>
	</td>
	</tr>
	
	<tr>
    <td>
		<div class="input">
	<label>Age</label>
	<input type="text" name="age" required>
		</div>
	</td>
    <td>
		<div class="input">
	<label for="mother_tongue">Mother Tongue</label>
<select id="mother_tongue" name="mother_tongue">
  <option value="Filipino">Filipino</option>
  <option value="English">English</option>
</select>
		</div>
	</td>
	</tr>	

   <tr>
    <td>
		<div class="input">
	<label for="gender">Gender</label>
<select id="gender" name="gender">
  <option value="male">Male</option>
  <option value="female">Female</option>
</select>
  
		</div>
	</td>
    <td>
		<div class="input">
	<label>Dialects</label>
	<input type="text" name="dialects" required>
		</div>
	</td>
	</tr>
	
   <tr>
    <td>
		<div class="input">
	<label>Contact Number</label>
	<input type="text" name="contact_number">
		</div>
	</td>
    <td>
		<div class="input">
	<label>Current Residence</label>
	<input type="text" name="current_residence" required>
		</div>
	</td>
   </tr>	
	
   <tr>
    <td>
		<div class="input">
	<label>Section</label>
	<input type="text" name="section" required>
		</div>
	</td>
    <td>
		<div class="input">
	<label>LogInID</label>
	<input type="text" name="loginid" required>
		</div>
	</td>
	</tr>	
	
   <tr>
    <td>
		<div class="input">
	<label for="grade_level">Grade Level</label>
<select id="grade_level" name="grade_level">
  <option value="Grade VII">Grade VII</option>
  <option value="Grade VIII">Grade VIII</option>
  <option value="Grade IX">Grade IX</option>
  <option value="Grade X">Grade X</option>
</select>
		</div>
	</td>
    <td>
		<div class="input">
	<label>Password</label>
	<input type="password" name="password" required>
		</div>
	</td>
	</tr>
	
   <tr>
    <td>
		<div class="input">
	<label>Adviser</label>
	<input type="text" name="adviser" required>
		</div>
	</td>
    <td>
		<div class="input">
	<label>Confirm Password</label>
	<input type="password" name="confirm_password" required>
		</div>
	</td>
	</tr>
</table>
<br>
<button type="submit" name="register" class="button1" style="vertical-align:middle"><span>Submit</span></button>
<a href="index.php"><button type="button" name="register" class="button2" style="vertical-align:middle"><span>Cancel</span></button></a>
<?php include('errors.php'); ?>
<center>
</body>
</html>