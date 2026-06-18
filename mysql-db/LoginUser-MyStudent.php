<?php  

    session_start();  

?>  
<html>
	<head>
		<title>Student Management Login User</title>
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
	</head>
	
	<link rel="stylesheet" href="fontawesome-6.4.2\css\all.min.css">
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
		  top: 55px;
		  left: 600px;
		  width: 631px;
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
		  padding: 30px;
		  margin: 15px, 15px, 15px, 15px;
		  top: 240px;
		  left: 500px;
		  width: 555px;
		  height: 310px;
		  border: 3px solid #57A585;
		  background-color: #BFFFF2;
		}
		
		label{
		  font-size: 25px;
		}
		
		.password-container {
			position: relative
		}
		
		.fa-eye {
			position: absolute;
			top: 14%;
			right: 2%;
			cursor: pointer;
			color: #329958;
		}
		
		.fa-eye-slash {
			position: absolute;
			top: 14%;
			right: 2%;
			cursor: pointer;
			color: #329958;
		}
		
		input[type=submit], input[type=reset] {
		  background-color: #2A927C;
		  color: white;
		  padding: 12px 20px;
		  border: 2px solid #217765;
		  cursor: pointer;
		  float: right;
		}
		
		input[type=submit]:hover, input[type=reset]:hover {
		  background-color: #C0FFE4;
		  color: #000000;
		  padding: 12px 20px;
		  border: 2px solid #2A927C;
		  cursor: pointer;
		  float: right;
		}
		
		input[type=text], input[type=password]{
		  font-size: 20px;
		  height: 30px;
		  width: 100%;
		  padding: 5px 30px 5px 5px;
		  box-sizing: border-box;
		  border: 1px solid #ccc;
		  border-radius: 4px;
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
		<?php
		
		//connecting MYSQL to PHP script
		if(isset($_POST['login']))
		{
			$dbhost = 'localhost';
			$dbuser = 'root';
			$dbpass = '';
		 
			$conn = mysql_connect($dbhost, $dbuser, $dbpass);
		 
			if(! $conn )
			{
				die('Could not connect: ' . mysql_error());
			}
			else
			{
		 
				$dbuser = $_POST['user'];
				$dbpass = $_POST['pass'];
				
				$dbpass = md5($dbpass);
			 
				$sqllogin = "SELECT User, Password FROM user WHERE User = '$dbuser'";
				
				mysql_select_db('mysql');
				
				$retval = mysql_query( $sqllogin, $conn );	

				
				if (!$retval)
				{
					echo '<script type="text/javascript">';
					echo ' alert("Could not input data: '. mysql_error().'");';  
					echo ' window.location.href = "LoginUser-MyStudent.php";';
					echo '</script>';
				}
				if(mysql_num_rows($retval) > 0)
				{
					while($row = mysql_fetch_assoc($retval)){
				
						if($dbuser!=$row['User'])
						{
							echo '<script type="text/javascript">';
							echo ' alert("User Invalid!");';  
							echo ' window.location.href = "LoginUser-MyStudent.php";';
							echo '</script>';
						}
						else
						{
							$_SESSION['user'] = $dbuser;
							$_SESSION['pass'] = $dbpass;
							
							echo '<script type="text/javascript">';
							echo ' alert("Login Successful! Welcome back user '. $dbuser .'");';  
							echo ' window.location.href = "Menu-MyStudent.php";';  
							echo '</script>';
						}
				
					}
				}
				else 
				{
					echo '<script type="text/javascript">';
					echo ' alert("User does not exist in Database. Please sign up first!");';  
					echo ' window.location.href = "LoginUser-MyStudent.php";';
					echo '</script>';
				}
			}
			   
		mysql_close($conn);
		}
		else
		{
		?>
		<h1 class = 'header'>STUDENT INFO MANAGEMENT SYSTEM</h1>
		<h2 class = 'subheader'>Login using Username and Password</h2>
		<div class = "options">
			<form method="post" action="<?php $_PHP_SELF?>">
				
				<br> 
				<label>Username: </label> <br> <br>
				<input name="user" type="text" id="user" maxlength = "50" size="43" required> <br> <br>
				<label>Password: </label> <br> <br>
				<div class = "password-container"> 
					<input name="pass" type="password" id="pass" maxlength = "50" size="43" required>
					<i class="fa-solid fa-eye-slash" id="togglePass1"></i> <br> <br>
				</div>
				
				<br> <br> <br>
				
				<input name="login" type="submit" id="login" value="Login">
				<input name="reset" type="reset" id="reset" value="Reset">
				
				<br> <br> <br>
				<br> <br>
			</form>
			<center>
			<button class="login" disabled>Login</button>
			<button class="sign-up" onclick=location.href='CreateUser-MyStudent.php'>Sign Up</button>
			</center>
		</div>
		
		<script type="text/javascript">
			const togglePWD1 = document.querySelector
			("#togglePass1");
			const fieldPWD1 = document.querySelector
			("#pass");
			
			togglePWD1.addEventListener("click", function(){
				this.classList.toggle("fa-eye");
				const type = fieldPWD1.getAttribute("type")
				=== "password" ? "text" : "password";
				fieldPWD1.setAttribute("type", type);
			})
		</script>
		<?php
		}
		?>
	</body>
</html>
