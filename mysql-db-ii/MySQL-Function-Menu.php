<!DOCTYPE html>
<html lang="en">
	<head>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>MySQL Functions</title>
	
	<link rel="stylesheet" href="fontawesome-6.4.2\css\all.min.css">
	<style>
		body {
		  font-family: Trebuchet MS, sans-serif;
		  margin: 0;
		  padding: 0;
		  background-image: url("Background II.png");
		  background-repeat: no-repeat;
		  background-size: cover;
		  position: relative;
		} * {box-sizing: border-box;}
	
		nav {
		  background-color: #401F00;
		  color: #fff;
		}
			
		ul {
		  list-style: none;
		  margin: 0;
		  padding: 0;
		  display: flex;
		}
			
		ul li {
		  position: relative;
		}
			
		ul li a {
		  display: block;
		  position: relative;
		  padding: 1em;
		  text-decoration: none;
		  color: #fff;
		}
			
		ul li b, ul li i {
		  display: block;
		  position: relative;
		  padding: 1em;
		  text-decoration: none;
		  color: #fff;
		}

		ul li a:hover {
		  color: black;
		  background-color: orange;
		}
		
		ul li a.return:hover{
		  background-color: #FF7438;
		}
			
		ul ul {
		  display: none;
		  position: absolute;
		  top: 100%;
		  left: 0;
		  max-height: 200px;
		  background-color: #B85900;
		  overflow-x: hidden;
		  overflow-y: scroll;
		}
			
		ul ul li {
		  width: 200px;
		}
			
		ul li:hover > ul {
		  display: block;
		}
		
		.display-content{
		  background-color: #FFE7C2;
		  position: absolute;
		  top: 146px;
		  left: 848px;
		  width: 666px;
		  height: 510px;
		}
		
		.display {
		  width: 100%;
		  cellspacing: 0; 
		  cellpaddings: 0;
		}
		
		th{
			background-color: #FFB028;
			text-align: center;
		}
		tr, td{
			background-color: #E6D0A2;
			text-align: center;
		}
	</style>
	</head>
	<body>
	<div class = "bg-img">
		<nav>
		  <ul>
			<li><b>MySQL Functions</b></li>
			<li>
			  <a>Date Functions</a>
			  <ul>
				<li><a href="MySQL-Function-Date-AddDate.php">ADDDATE()</a></li>
				<li><a href="MySQL-Function-Date-AddTime.php">ADDTIME()</a></li>
				<li><a href="MySQL-Function-Date-CurTime.php">CURTIME()</a></li>
				<li><a href="MySQL-Function-Date-Date.php">DATE()</a></li>
				<li><a href="MySQL-Function-Date-DateDiff.php">DATEDIFF()</a></li>
				<li><a href="MySQL-Function-Date-Date_Format.php">DATE_FORMAT()</a></li>
				<li><a href="MySQL-Function-Date-DayName.php">DAYNAME()</a></li>
				<li><a href="MySQL-Function-Date-DayOfMonth.php">DAYOFMONTH()</a></li>
				<li><a href="MySQL-Function-Date-DayOfWeek.php">DAYOFWEEK()</a></li>
				<li><a href="MySQL-Function-Date-DayOfYear.php">DAYOFYEAR()</a></li>
			  </ul>
			</li>
			<li>
			  <a>String Functions</a>
			  <ul>
				<li><a href="MySQL-Function-String-Ascii.php">ASCII()</a></li>
				<li><a href="MySQL-Function-String-Bin.php">BIN()</a></li>
				<li><a href="MySQL-Function-String-Char.php">CHAR()</a></li>
				<li><a href="MySQL-Function-String-Char_Length.php">CHAR_LENGTH()</a></li>
				<li><a href="MySQL-Function-String-Format.php">FORMAT()</a></li>
				<li><a href="MySQL-Function-String-Hex.php">HEX()</a></li>
				<li><a href="MySQL-Function-String-Insert.php">INSERT()</a></li>
				<li><a href="MySQL-Function-String-Oct.php">OCT()</a></li>
				<li><a href="MySQL-Function-String-Repeat.php">REPEAT()</a></li>
				<li><a href="MySQL-Function-String-Replace.php">REPLACE()</a></li>
			  </ul>
			</li>
			<li><a href="MySQL-Function-Group-By.php">Group By</a></li>
			<li><a href="MySQL-Function-In.php">In</a></li>
			<li><a href="MySQL-Function-Between.php">Between</a></li>
			<li><a href="MySQL-Function-Count.php">Count</a></li>
			<li><a href="MySQL-Function-Max.php">Max</a></li>
			<li><a href="MySQL-Function-Min.php">Min</a></li>
			<li><a href="MySQL-Function-Average.php">Average</a></li>
			<li><a href="MySQL-Function-Sum.php">Sum</a></li>
			<li><a href="MySQL-Function-Concat.php">Concat</a></li>
		  </ul>
		</nav>
	</div>

	<div class = "display-content">
		<?php
		
		$dbhost = 'localhost';
		$dbuser = 'Josh';
					
		$conn = mysql_connect($dbhost, $dbuser);
					
		mysql_select_db('company_db');
					
					
		$sqldisplay = "SELECT * FROM `company_tb`";
						
		$retval = mysql_query ($sqldisplay, $conn);
			
		if (!$retval)
		{
			die ('<div style="background-color: #FF9994; color: black; border: 1px solid black; padding: 10px; text-align: center;">
					<b> Error: ' . mysql_error() . ' </b>
					<span style="float: right; cursor: pointer;" onclick="this.parentElement.style.display=\'none\';"><i class="fa-solid fa-xmark"></i></span>
			      </div>');
						
		}
		if(mysql_num_rows($retval) > 0) {
			
			echo ('<div style="background-color: #FFB028; color: black; border: 1px solid black; padding: 10px; text-align: center;">
					<b> Table Name: company_tb </b>
					<span style="float: right; cursor: pointer;" onclick="this.parentElement.style.display=\'none\';"><i class="fa-solid fa-xmark"></i></span>
			      </div>');
			
			echo "<table class = 'display'><tr>";
			
			if(strpos($sqldisplay, 'Company_id')==true){
				echo "<th>Company ID</th>";
			}
			if(strpos($sqldisplay, 'Company_name')==true){
				echo "<th>Company Name</th>";
			}
			if(strpos($sqldisplay, 'Founding_date')==true){
				echo "<th>Founding Date</th>";
			}
			if(strpos($sqldisplay, 'Revenue')==true){
				echo "<th>Revenue</th>";
			}
			else{
				echo "<th>Company ID</th>";
				echo "<th>Company Name</th>";
				echo "<th>Founding Date</th>";
				echo "<th>Revenue</th>";
			}
			echo "</tr>";
			
								 
			while($row = mysql_fetch_assoc($retval)){
				
				
				echo "<tr>";
				if(strpos($sqldisplay, 'Company_id')==true){
					echo "<td>" . $row["Company_id"] . "</td>";
				}
				if(strpos($sqldisplay, 'Company_name')==true){
					echo "<td>" . $row["Company_name"] . "</td>";
				}
				if(strpos($sqldisplay, 'Founding_date')==true){
					echo "<td>" . $row["Founding_date"] . "</td>";
				}
				if(strpos($sqldisplay, 'Revenue')==true){
					echo "</td><td>" . $row["Revenue"] . "</td>";
				}
				else{
					echo "<td>" . $row["Company_id"] . "</td>";
					echo "<td>" . $row["Company_name"] . "</td>";
					echo "<td>" . $row["Founding_date"] . "</td>";
					echo "<td>" . $row["Revenue"] . "</td>";
				}
				echo "</tr>";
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
		mysql_close($conn);
		?>
	</div>
	</body>
</html>
