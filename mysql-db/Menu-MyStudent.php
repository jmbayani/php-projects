<?php  

    session_start();  

?>
<html>
	<head>
		<title>Student Management Database System</title>
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
	</head>
	
	<link rel="stylesheet" href="fontawesome-6.4.2\css\all.min.css">
	<style>
		body{
		  background-image: url('Background1.png');
		  background-repeat: no-repeat;
		  font-family: Arial, Helvetica, sans-serif;
		}
		
		.create-database, .create-table, .insert-data, .search-data, .edit-data{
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
		
		.logout{
		  background-color: #FF5449;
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
		
		.logout:hover{
		  background-color: #FFAFAA;
		  color: #000000;
		  padding: 15px 31px;
		}
		
		button:hover {
		  background-color: #9FEBFF;
		  color: #000000;
		  padding: 15px 31px;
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
		
		.message-box{
		  position: static;
		  background-color: #FF9994;
		  padding: 5px 5px;
		  border: 2px solid black;
		  top: 10px;
		  left: 10px;
		  width: 652px;
		  height: 25px;
		}
		
		.display-content{
		  position: relative;
		  background-color: #C6FFB0;
		  top: 110px;
		  left: 478px;
		  width: 664px;
		  height: 500px;
		  border: 5px solid #57A585;
		}
		
		th, tr, td{
			background-color: #ECFFE0;
			border: 1px solid white;
			text-align: center;
		}
		
		.display {
		  width: 100%;
		  border: 1px solid white;
		  cellspacing: 0; 
		  cellpaddings: 0;
		}
		
		.options{
		  position: absolute;
		  top: 660px;
		  left: 575px;
		  width: 476px;
		  height: 113px;
		  border: 3px solid #57A585;
		}
	</style>
	<body>
		<h1 class = 'header'>STUDENT INFO MANAGEMENT SYSTEM</h1>
		<div class = "options">
			<center>
				<button class="logout" onclick=location.href='Logout-MyStudent.php'>Logout</button>
				<button class="create-database" onclick=location.href='CreateDB-MyStudent.php'>Create Database</button>
				<button class="create-table" onclick=location.href='CreateTB-MyStudent.php'>Create Table</button>
				<button class="insert-data" onclick=location.href='InsertData-MyStudent.php'>Insert Data</button>
				<button class="search-data" onclick=location.href='Search-MyStudent.php'>Search Data</button>
				<button class="edit-data" onclick=location.href='Edit-MyStudent.php'>Update Data</button>
			<center>
		</div>
		<div class = "display-content">
				<?php
	
				$dbhost = 'localhost';
				$dbuser = $_SESSION['user'];
				$dbpass = $_SESSION['pass'];
				
				$conn = mysql_connect($dbhost, $dbuser, $dbpass);
				
				$dbname = $_SESSION['dbname'];
				
				mysql_select_db($dbname);
				
				$table_name = $_SESSION['tblname'];
				
				if(isset($_POST['search'])){
					
					$searchKey = $_POST['searchName'];
					$selectedOpt = $_POST['fields'];
					
					$sqlletter = "SELECT * FROM `$table_name` WHERE `$selectedOpt` LIKE '" . mysql_real_escape_string($searchKey) . "%'";
						
					$retval = mysql_query($sqlletter, $conn);
					
					if (!$retval)
					{
						 die ('<div style="background-color: #FF9994; color: black; border: 1px solid black; padding: 10px; text-align: center;">
								<b> Error: ' . mysql_error() . ' </b>
								<span style="float: right; cursor: pointer;" onclick="this.parentElement.style.display=\'none\';"><i class="fa-solid fa-xmark"></i></span>
							   </div>');
						
					}
					if(mysql_num_rows($retval) > 0) {
						
						echo "<table class = 'display'><tr>".
							 "<th>StudentNo.</th>".
							 "<th>Name</th>".
							 "<th>Birthday</th>".
							 "<th>Course</th>".
							 "<th>Email</th>".
							 "</tr>";
							 
						while($row = mysql_fetch_assoc($retval)){

								
							
							echo "<tr><td>" . $row["StudentNo."] . 
								 "</td><td>" . $row["Name"] . 
								 "</td><td>" . $row["Birthday"] . 
								 "</td><td>" . $row["Course"] . 
								 "</td><td>" . $row["Email"] . 
								 "</td></tr>";
						}
						echo "</table>";
					}
					else 
					{
						die ('<div style="background-color: #FF9994; color: black; border: 1px solid black; padding: 10px; text-align: center;">
								<b> No Result </b>
								<span style="float: right; cursor: pointer;" onclick="this.parentElement.style.display=\'none\';"><i class="fa-solid fa-xmark"></i></span>
							  </div>');
					}
					mysql_free_result($retval);
				}
				else{
					
					$sqldisplay = "SELECT * FROM `$table_name`";
					
					$retval = mysql_query ($sqldisplay, $conn);
		
					if (!$retval)
					{
						 die ('<div style="background-color: #FF9994; color: black; border: 1px solid black; padding: 10px; text-align: center;">
								<b> Error: ' . mysql_error() . ' </b>
								<span style="float: right; cursor: pointer;" onclick="this.parentElement.style.display=\'none\';"><i class="fa-solid fa-xmark"></i></span>
							   </div>');
						
					}
					if(mysql_num_rows($retval) > 0) {
						
						echo "<table class = 'display'><tr>".
							 "<th>StudentNo.</th>".
							 "<th>Name</th>".
							 "<th>Birthday</th>".
							 "<th>Course</th>".
							 "<th>Email</th>".
							 "</tr>";
							 
						while($row = mysql_fetch_assoc($retval)){

								
							
							echo "<tr><td>" . $row["StudentNo."] . 
								 "</td><td>" . $row["Name"] . 
								 "</td><td>" . $row["Birthday"] . 
								 "</td><td>" . $row["Course"] . 
								 "</td><td>" . $row["Email"] . 
								 "</td></tr>";
						}
						echo "</table>";
					}
					else 
					{
						die ('<div style="background-color: #FF9994; color: black; border: 1px solid black; padding: 10px; text-align: center;">
								<b> No Result </b>
								<span style="float: right; cursor: pointer;" onclick="this.parentElement.style.display=\'none\';"><i class="fa-solid fa-xmark"></i></span>
							  </div>');
					}
					mysql_free_result($retval);
				}
				mysql_close($conn);
				?>
		</div>
	</body>
</html>
