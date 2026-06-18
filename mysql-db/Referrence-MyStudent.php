<?php  

    session_start();  
	//session_destroy();

?>
<html>
	<head>
		<title>Admin Login User</title>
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
		  left: 500px;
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
		  margin: 15px, 15px, 15px, 15px;
		  top: 230px;
		  left: 530px;
		  width: 555px;
		  height: 220px;
		  border: 3px solid #57A585;
		  background-color: #BFFFF2;
		}
		td{
		  font-size: 25px;
		}
		table{
		  height: 50px;
		  width: 555px;
		  cellspacing: 0; 
		  cellpaddings: 0;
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
		  height: 30px;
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
			$dbuser = $_POST['user'];
			$dbpass = $_POST['pass'];
		 
			$connect = mysql_connect('localhost', $dbuser, $dbpass);
		 
			if(! $connect )
			{
				die('Could not connect: ' . mysql_error());
			}
			
			$sql = "SELECT * FROM user WHERE user = '$dbuser'";
				 
			mysql_select_db('mysql');
				
					
			$retval = mysql_query( $sql, $connect );
					
			if (! $retval)
			{
				die('Could not enter data: ' . mysql_error());
			}
			if(mysql_num_rows($retval) == 0)
			{
				while($row = mysql_fetch_assoc($retval)){
				
					if($dbuser!=$row['User'] && $dbpass==$row['Password'])
					{
						echo '<script type="text/javascript">';
						echo ' alert("User Invalid!");';  
						echo ' window.location.href = "Login-MyStudent.php";';  
						echo '</script>';
					}
					if($dbuser==$row['User'] && $dbpass!=$row['Password'])
					{
						echo '<script type="text/javascript">';
						echo ' alert("Password Invalid!");';  
						echo ' window.location.href = "Login-MyStudent.php";';  
						echo '</script>';
					}
					if($dbuser!=$row['User'] && $dbpass!=$row['Password'])
					{
						echo '<script type="text/javascript">';
						echo ' alert("Both User and Password Invalid!");';  
						echo ' window.location.href = "Login-MyStudent.php";';  
						echo '</script>';
					}
				
				}
			}
				
			if(password_verify($dbpass, $row['password']))
			{
				echo '<script type="text/javascript">';
				echo ' alert("Login Successful! Welcome back user '. $dbuser .'");';  
				echo ' window.location.href = "Main_Page.php";';  
				echo '</script>';
			}
				
			mysql_close($connect);
		}
		else
		{
		?>
		<h1 class = 'header'>STUDENT INFO MANAGEMENT SYSTEM</h1>
		<h2 class = 'subheader'>Login using Username and Password </h2>
		<div class = "options">
			<form method="post" action="<?php $_PHP_SELF?>">
				<table>
				<br> <br>
				<br> <br>
				<tr>
				<td width="500">Username: </td>
				<td>
				<input name="user" type="text" id="user" maxlength = "50" size="43" required>
				</td>
				</tr>
				<tr>
				<td> </td>
				<td> </td>
				</tr>
				<tr>
				<td> </td>
				<td> </td>
				</tr>
				<tr>
				<td> </td>
				<td> </td>
				</tr>
				<tr>
				<td> </td>
				<td> </td>
				</tr>
				<tr>
				<td> </td>
				<td> </td>
				</tr>
				<tr>
				<td> </td>
				<td> </td>
				</tr>
				<tr>
				<td> </td>
				<td> </td>
				</tr>
				<tr>
				</tr>
				<tr>
				<td> </td>
				<td>
				<input name="login" type="submit" id="login" value="Login">
				<input name="reset" type="reset" id="reset" value="Reset">
				</td>
				</tr>
				</table>
			</form>
			<center>
			<button class="login" disabled>Login</button>
			<button class="sign-up" onclick=location.href='Signup-MyStudent.php'>Sign Up</button>
			</center>
		</div>	
		<?php
		}
		?>
	</body>
</html>
