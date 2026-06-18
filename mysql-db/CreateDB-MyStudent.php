<?php  

    session_start();  

?>  
<html>
	<head>
		<title>Student Management Create Database</title>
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
		  top: 55px;
		  left: 630px;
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
		  width: 555px;
		  cellspacing: 0; 
		  cellpaddings: 0;
		}
		
		input[type=submit], input[type=reset], input[type=button]{
		  background-color: #2A927C;
		  color: white;
		  padding: 12px 20px;
		  border: 2px solid #217765;
		  cursor: pointer;
		  float: right;
		}
		
		input[type=submit]:hover, input[type=reset]:hover, input[type=button]:hover{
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
	</style>
	<body>
		<?php
		
		//connecting MYSQL to PHP script
		if(isset($_POST['enter']))
		{
			$dbhost = 'localhost';
			$dbuser = $_SESSION["user"];
			$dbpass = $_SESSION["pass"];
		 
			$conn = mysql_connect($dbhost, $dbuser, $dbpass);
		 
			if(! $conn )
			{
				die('Could not connect: ' . mysql_error());
			}
			else
			{
		 
				$dbname = $_POST['dbname'];
			 
				$sqlcreatedb = "CREATE DATABASE $dbname";
				
				$retval = mysql_query( $sqlcreatedb, $conn );	

				
				if (!$retval)
				{
					echo '<script type="text/javascript">';
					echo ' alert("Could not create database '. mysql_error() . '");';  
					echo ' window.location.href = "CreateDB-MyStudent.php";';
					echo '</script>';
				}
				else {
					$_SESSION["dbname"] = $dbname;
					
					echo '<script type="text/javascript">';
					echo ' alert("Database '. $dbname .' created!");';  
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
		<h2 class = 'subheader'>Enter the name of Database </h2>
		<div class = "options">
			<form method="post" action="<?php $_PHP_SELF?>">
				<table>
				<br> <br>
				<br> <br>
				<tr>
				<td width="500">Database Name: </td>
				<td>
				<input name="dbname" type="text" id="dbname" maxlength = "50" size="43" required>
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
				<td> </td>
				<td> </td>
				</tr>
				<tr>
				</tr>
				<tr>
				</tr>
				<tr>
				<td> </td>
				<td>
				<br>
				<input name="enter" type="submit" id="enter" value="Enter">
				<input name="reset" type="reset" id="reset" value="Reset">
				<input name="return" type="button" id="return" onclick=location.href="Menu-MyStudent.php" value="Return to Menu">
				</td>
				</tr>
				</table>
			</form>
		</div>
		<?php
		}
		?>
	</body>
</html>