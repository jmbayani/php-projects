<?php  

	session_start();
    session_unset();  

?>  
<html>
	<head>
		<title>Student Management Create User</title>
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
	</head>
	<style>
		body{
		  background-image: url('Background1.png');
		  background-repeat: no-repeat;
		  font-family: Arial, Helvetica, sans-serif;
		}
		
		.header{
		  position: absolute;
		  top: 5px;
		  left: 505px;
		  width: 631px;
		  height: 112px;
		}
		
		.subheader{
		  position: absolute;
		  top: 255px;
		  left: 450px;
		  width: 750px;
		  height: 112px;
		}
		
		.login, .sign-up{
		  background-color: #4096CA;
		  border: none;
		  color: white;
		  padding: 15px 32px;
		  text-align: center;
		  text-decoration: none;
		  display: inline-block;
		  font-size: 16px;
		  margin: 4px 2px;
		  cursor: pointer;
		}
		
		.options{
		  position: absolute;
		  margin: 15px, 15px, 15px, 15px;
		  top: 350px;
		  left: 530px;
		  width: 555px;
		  height: 220px;
		}
		
		button:hover {
		  border: 1px solid #4096CA;
		  background-color: #9FEBFF;
		  color: #000000;
		  padding: 15px 32px;
		}
		
		button:disabled, button[disabled]{
		  border: 1px solid #999999;
		  background-color: #cccccc;
		  color: #666666;
		  padding: 15px 32px;
		}
	</style>
	<body>
		<h1 class = 'header'>STUDENT INFO MANAGEMENT SYSTEM</h1>
		<h2 class = 'subheader'> <center> Thank you for using this website. Please Login again or Sign-up by pressing Login and Sign Up buttons </center> </h2>
		<div class = 'options'>
			<center>
				<button class="login" onclick=location.href='LoginUser-MyStudent.php'>Login</button>
				<button class="sign-up" onclick=location.href='CreateUser-MyStudent.php'>Sign Up</button>
			</center>
		</div>
	</body>
</html>