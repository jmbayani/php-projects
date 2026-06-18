<?php  

    session_start();  

?>  
<html>
	<head>
		<title>Student Management Create User</title>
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
		  top: 200px;
		  left: 500px;
		  width: 555px;
		  height: 350px;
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
		if(isset($_POST['signup']))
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
				$chkpass = $_POST['retype-pass'];
				
				$dbpass = md5($dbpass);
				$chkpass = md5($chkpass);
			 
				$sqlcreate = "CREATE USER '$dbuser'@'$dbhost' IDENTIFIED BY '$dbpass';";
				$sqlgrant = "GRANT ALL PRIVILEGES ON * . * TO '$dbuser'@'$dbhost' IDENTIFIED BY '$dbpass' WITH GRANT OPTION MAX_QUERIES_PER_HOUR 0 MAX_CONNECTIONS_PER_HOUR 0 MAX_UPDATES_PER_HOUR 0 MAX_USER_CONNECTIONS 0 ;";
				$sqlgrantall = "GRANT ALL PRIVILEGES ON `$dbuser\_%` . * TO '$dbuser'@'$dbhost';";
				$sqlflush = "FLUSH PRIVILEGES;";
				
				$sqlverify = "SELECT User FROM user WHERE user = '$dbuser'";
				
				
				mysql_select_db('mysql');
				
				$retvall = mysql_query( $sqlcreate, $conn );	
				$retval2 = mysql_query( $sqlgrant, $conn );	
				$retval3 = mysql_query( $sqlgrantall, $conn );	
				$retval4 = mysql_query( $sqlflush, $conn );	
				$retval5 = mysql_query( $sqlverify, $conn );	

				
				if (!$retvall)
				{
					echo '<script type="text/javascript">';
					echo ' alert("Could not input data: '. mysql_error().'");';
					echo ' window.location.href = "CreateUser-MyStudent.php";';
					echo '</script>';
					
					if(!$retval5)
					{
						echo '<script type="text/javascript">';
						echo ' alert("Could not input data: '. mysql_error().'");';  
						echo ' window.location.href = "CreateUser-MyStudent.php";';
						echo '</script>';
					}
					else if(mysql_num_rows($retval5) > 0)
					{
						echo '<script type="text/javascript">';
						echo ' alert("User already existed");';  
						echo ' window.location.href = "CreateUser-MyStudent.php";';
						echo '</script>';
					}
				}
				if ($dbpass != $chkpass)
				{
				
					echo '<script type="text/javascript">';
					echo ' alert("Password and Re-type Password does not match!");';  
					echo ' window.location.href = "CreateUser-MyStudent.php";';
					echo '</script>';
					
				}
				else
				{
					$_SESSION['user'] = $dbuser;
					$_SESSION['pass'] = $dbpass;
					
					echo '<script type="text/javascript">';
					echo ' alert("Welcome to system user, '. $dbuser.'");';  
					echo ' window.location.href = "Menu-MyStudent.php";';  
					echo '</script>';
					
				}
			}
			   
		 mysql_close($conn);
		}
		else
		{
		?>
		<h1 class = 'header'>STUDENT INFO MANAGEMENT SYSTEM</h1>
		<h2 class = 'subheader'>Enter your Username and Password </h2>
		<div class = "options">
			<form method="post" action="<?php $_PHP_SELF?>">

				<label>Username: </label> <br> <br>
				<input name="user" type="text" id="user" maxlength = "50" size="43" required> <br> <br>
				<label>Password: </label> <br> <br>
				<div class = "password-container"> 
					<input name="pass" type="password" id="pass" maxlength = "50" size="43" required>
					<i class="fa-solid fa-eye-slash" id="togglePass1"></i> <br> <br>
				</div>
				<label>Repeat Password: </label> <br> <br>
				<div class = "password-container"> 
					<input name="retype-pass" type="password" id="retype-pass" maxlength = "50" size="43" required>
					<i class="fa-solid fa-eye-slash" id="togglePass2"></i> <br> <br>
				</div>
				
				<br>
				
				<input name="signup" type="submit" id="signup" value="Sign Up">
				<input name="reset" type="reset" id="reset" value="Reset">
				
				<br> <br> <br>
				<br> <br>
			</form>
			<center>
			<button class="login" onclick=location.href='LoginUser-MyStudent.php'>Login</button>
			<button class="sign-up" disabled>Sign Up</button>
			</center>
		</div>
		
		<script type="text/javascript">
			const togglePWD1 = document.querySelector
			("#togglePass1");
			const fieldPWD1 = document.querySelector
			("#pass");
			const togglePWD2 = document.querySelector
			("#togglePass2");
			const fieldPWD2 = document.querySelector
			("#retype-pass");
			
			togglePWD1.addEventListener("click", function(){
				this.classList.toggle("fa-eye");
				const type = fieldPWD1.getAttribute("type")
				=== "password" ? "text" : "password";
				fieldPWD1.setAttribute("type", type);
			})
			
			togglePWD2.addEventListener("click", function(){
				this.classList.toggle("fa-eye");
				const type = fieldPWD2.getAttribute("type")
				=== "password" ? "text" : "password";
				fieldPWD2.setAttribute("type", type);
			})
		</script>
		<?php
		}
		?>
	</body>
</html>
