<html>
<head>
<title>Student Information System Log-in</title>
<link href= "./css/index.css" rel='stylesheet' type='text/css'>
</head>
<style>
.button1 {
  display: inline-block;
  border-radius: 4px;
  background-color: #00bfff;
  border: none;
  color: #FFFFFF;
  text-align: center;
  font-size: 12px;
  padding: 20px;
  width: 150px;
  transition: all 0.5s;
  cursor: pointer;
  margin: 5px;
}

.button1 span {
  cursor: pointer;
  display: inline-block;
  position: relative;
  transition: 0.5s;
}

.button1 span:after {
  content: '\00bb';
  position: absolute;
  opacity: 0;
  top: 0;
  right: -20px;
  transition: 0.5s;
}

.button1:hover span {
  padding-right: 25px;
}

.button1:hover span:after {
  opacity: 1;
  right: 0;
}
</style>
<body>
<?php require('login.php');?>
<center>
  <div class="form">
      

      
		<div class="box">

          <img src=logo.png>
          <form action="" method="post" name="login">
          
            <div class="field-wrap">
            <label>
              Login ID
            </label>
            <input type="text" required autocomplete="off" name="loginid" id="loginid"/>
          </div>
          
          <div class="field-wrap">
            <label>
              Password
            </label>
            <input type="password" required autocomplete="off" name="password" id="password"/>
          </div>
		  <button class="button3" name="login" type="submit">Log In</button>
          <br>
		  <br>
		  <br>
          <p>Don't have an account? <a href="register.php"><button type="button" name="registernow" class="button1" style="vertical-align:middle"><span>Register Now!</span></button></a></p>
          </form>
        </div>
</center>

</body>
</html>