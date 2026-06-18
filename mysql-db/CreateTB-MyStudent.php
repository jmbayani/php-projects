<?php  

    session_start();  

?>  
<html>
	<head>
		<title>Student Management Create Table</title>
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
		  left: 650px;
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
			$dbname = $_SESSION["dbname"];
		 
			$conn = mysql_connect($dbhost, $dbuser, $dbpass);
		 
			if(! $conn )
			{
				die('Could not connect: ' . mysql_error());
			}
			else
			{
		 
				$table_name = mysql_real_escape_string($_POST['tblname']);
				
				$field_1 = mysql_real_escape_string($_POST['field1name']);
				
				$field_2 = mysql_real_escape_string($_POST['field2name']);
				$num_2 = $_POST['num2'];
				
				$field_3 = mysql_real_escape_string($_POST['field3name']);
				
				$field_4 = mysql_real_escape_string($_POST['field4name']);
				$num_4 = $_POST['num4'];
				
				$field_5 = mysql_real_escape_string($_POST['field5name']);
				$num_5 = $_POST['num5'];
			 
				$sqlcreatetbl = "CREATE TABLE `$dbname`.`$table_name` (".
								"`$field_1` INT NOT NULL AUTO_INCREMENT PRIMARY KEY ,".
								"`$field_2` VARCHAR( $num_2 ) NOT NULL ,".
								"`$field_3` DATE NOT NULL ,".
								"`$field_4` VARCHAR( $num_4 ) NOT NULL ,".
								"`$field_5` VARCHAR( $num_5 ) NOT NULL); ";

				$retval = mysql_query( $sqlcreatetbl, $conn );	

				
				if (!$retval)
				{
					echo '<script type="text/javascript">';
					echo ' alert("Could not create table '. mysql_error() . '");';  
					echo ' window.location.href = "CreateTB-MyStudent.php";';
					echo '</script>';
				}
				
				$_SESSION['tblname'] = $table_name;
				
				$_SESSION['field1name'] = $field_1;
				$_SESSION['field2name'] = $field_2;
				$_SESSION['field3name'] = $field_3;
				$_SESSION['field4name'] = $field_4;
				$_SESSION['field5name'] = $field_5;
				
				echo '<script type="text/javascript">';
				echo ' alert("Table '. $table_name .' created!");';  
				echo ' window.location.href = "Menu-MyStudent.php";';  
				echo '</script>';
					
			}
			   
		 mysql_close($conn);
		}
		else
		{
		?>
		<h1 class = 'header'>STUDENT INFO MANAGEMENT SYSTEM</h1>
		<h2 class = 'subheader'>Input the fields of Table </h2>
		<div class = "options">
			<form method="post" action="<?php $_PHP_SELF?>">
				<table>
				<br>
				<tr>
				<td width="600">Table Name: </td>
				<td>
				<input name="tblname" type="text" id="tblname" maxlength = "20" size="45" required>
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
				<td width="600">Field 1 Name: </td> 
				</td>
				<td> 
				<input name="field1name" type="text" id="field1name" maxlength = "20" size="45" placeholder="INT Data Type w/ Auto Increment" required> 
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
				<td width="600">Field 2 Name: </td> 
				</td>
				<td> 
				<input name="field2name" type="text" id="field2name" maxlength = "20" size="25" placeholder="VARCHAR Data Type" required> 
				No. :
				<input name="num2" type="text" id="num2" maxlength = "3" size="5" required> 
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
				<td width="600">Field 3 Name: </td> 
				</td>
				<td> 
				<input name="field3name" type="text" id="field3name" maxlength = "20" size="45" placeholder="DATE Data Type" required> 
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
				<td width="600">Field 4 Name: </td> 
				</td>
				<td> 
				<input name="field4name" type="text" id="field4name" maxlength = "20" size="25" placeholder="VARCHAR Data Type" required> 
				No. :
				<input name="num4" type="text" id="num4" maxlength = "3" size="5" required> 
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
				<td width="600">Field 5 Name: </td> 
				</td>
				<td> 
				<input name="field5name" type="text" id="field5name" maxlength = "20" size="25" placeholder="VARCHAR Data Type" required> 
				No. :
				<input name="num5" type="text" id="num5" maxlength = "3" size="5" required> 
				</td>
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