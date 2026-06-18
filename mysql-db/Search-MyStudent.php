<?php  

    session_start();  

?>  
<html>
	<head>
		<title>Student Management Search Data</title>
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
		  height: 230px;
		  border: 3px solid #57A585;
		  background-color: #BFFFF2;
		}
		
		label{
		  position: absolute;
		  font-size: 25px;
		  padding: 15px 15px;
		}
		
		.text-container {
			position: absolute;
			top: 55px;
			left: 200px;
			padding: 15px 15px;
		}
		
		.option-container {
			position: absolute;
			top: 0;
			left: 300px;
			padding: 15px 15px;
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
		
		input[type=text], .fields{
		  height: 30px;
		  border: 1px solid #ccc;
		  border-radius: 4px;
		}
	</style>
	<body>
		<?php
			$dbhost = 'localhost';
			$dbuser = $_SESSION["user"];
			$dbpass = $_SESSION["pass"];
			$dbname = $_SESSION["dbname"];
		 
			$conn = mysql_connect($dbhost, $dbuser, $dbpass);
			mysql_select_db($dbname);
		 
			if(! $conn )
			{
				die('Could not connect: ' . mysql_error());
			}
				
				$table_name = $_SESSION['tblname'];
				
				$field_1 = $_SESSION['field1name'];
				$field_2 = $_SESSION['field2name'];
				$field_3 = $_SESSION['field3name'];
				$field_4 = $_SESSION['field4name'];
				$field_5 = $_SESSION['field5name'];
				
				$searchOpt = array(
					$field_1 => "Student ID",
					$field_2 => "Name",
					$field_3 => "Birthday",
					$field_4 => "Course",
					$field_5 => "Email",
				);
			   
			mysql_close($conn);
		?>
		<h1 class = 'header'>STUDENT INFO MANAGEMENT SYSTEM</h1>
		<h2 class = 'subheader'>Search the value from Table</h2>
		<div class = "options">
			<form method="post" action="Menu-MyStudent.php">
				<label>Select any field to search: </label> <br> <br> <br>
				
				<div class = "option-container">
					<select name="fields" class="fields" required>
						<?php
							foreach ($searchOpt as $value => $desc) {
								echo "<option value='$value'>$desc</option>";
							}
						?>
					</select>
				</div>
				
				<label>Search any data: </label> <br> <br> <br> <br>
				
				<div class = "text-container">
					<input name="searchName" type="text" id="searchName" maxlength = "30" size="25" placeholder="Input to search..." required> 
				</div>
				
				<br> <br> <br>
				
				<input name="search" type="submit" id="search" value="Search">
				<input name="reset" type="reset" id="reset" value="Reset">
				<input name="return" type="button" id="return" onclick=location.href="Menu-MyStudent.php" value="Return to Menu">
			</form>
		</div>
	</body>
</html>