<?php  

    session_start();  

?>  
<html>
	<head>
		<title>Student Management Insert Data</title>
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
		  left: 645px;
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
		  height: 370px;
		  border: 3px solid #57A585;
		  background-color: #BFFFF2;
		}
		td{
		  font-size: 25px;
		}
		table{
		  width: 555px;
		  padding: 5px 5px;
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
		
		input[type=text], input[type=password], input[type=email], input[type=date]{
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
			$dbname = $_SESSION["dbname"];
		 
			$conn = mysql_connect($dbhost, $dbuser, $dbpass);
		 
			if(! $conn )
			{
				die('Could not connect: ' . mysql_error());
			}
			else
			{
				$table_name = $_SESSION['tblname'];
				
				$field_1 = $_SESSION['field1name'];
				$field_2 = $_SESSION['field2name'];
				$field_3 = $_SESSION['field3name'];
				$field_4 = $_SESSION['field4name'];
				$field_5 = $_SESSION['field5name'];
				
				$value_1 = mysql_real_escape_string($_POST['insert1name']);
				
				$value_2 = mysql_real_escape_string($_POST['insert2name']);

				$value_3 = mysql_real_escape_string($_POST['insert3name']);
				
				$value_4 = mysql_real_escape_string($_POST['insert4name']);
				
				$value_5 = mysql_real_escape_string($_POST['insert5name']);
			 
				$sqlinsert = "INSERT INTO `$dbname`.`$table_name`(".
							 "`$field_1` ,`$field_2` ,`$field_3` ,`$field_4` ,`$field_5`)".
							 "VALUES ".
							 "('$value_1','$value_2','$value_3','$value_4','$value_5')";

				$retval = mysql_query( $sqlinsert, $conn );	

				
				if (!$retval)
				{
					echo '<script type="text/javascript">';
					echo ' alert("Could not insert data '. mysql_error() . '");';  
					echo ' window.location.href = "InsertData-MyStudent.php";';
					echo '</script>';
				}
					
				echo '<script type="text/javascript">';
				echo ' alert("Data inserted to database!");';  
				echo ' window.location.href = "Menu-MyStudent.php";';  
				echo '</script>';
					
			}
			mysql_close($conn);
		}
		else 
		{
		
		?>
		<h1 class = 'header'>STUDENT INFO MANAGEMENT SYSTEM</h1>
		<h2 class = 'subheader'>Insert the values of Table</h2>
		<div class = "options">
			<form method="post" action="<?php $_PHP_SELF?>">
				<table>
				<br>
				<tr>
				<td width="45%"><?php echo $_SESSION['field1name'].": "; ?> </td> 
				</td>
				<td> 
				<input name="insert1name" type="text" id="insert1name" maxlength = "11" size="25" placeholder="..."> 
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
				<td width="45%"><?php echo $_SESSION['field2name'].": "; ?> </td> 
				</td>
				<td> 
				<input name="insert2name" type="text" id="insert2name" maxlength = "30" size="25" placeholder="..." required> 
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
				<td width="45%"><?php echo $_SESSION['field3name'].": "; ?> </td> 
				</td>
				<td> 
				<input name="insert3name" type="date" id="insert3name" size="45" required> 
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
				<td width="45%"><?php echo $_SESSION['field4name'].": "; ?> </td> 
				</td>
				<td> 
				<input name="insert4name" type="text" id="insert4name" maxlength = "50" size="25" placeholder="..." required> 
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
				<td width="45%"><?php echo $_SESSION['field5name'].": "; ?> </td> 
				</td>
				<td> 
				<input name="insert5name" type="email" id="insert5name" maxlength = "25" size="25" placeholder="..." required> 
				</td>
				</tr>
				<tr>
				<td> </td>
				<td>
				<br> <br> <br>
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