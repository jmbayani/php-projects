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
		  background-color: #B48559;
		}
		
		ul li a.return:hover{
		  background-color: #B46059;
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
		
		.display-text{
		  background-color: #FCDD89;
		  position: absolute;
		  border: 5px inset #988554;
		  padding: 20px 20px 20px 20px;
		  top: 300px;
		  left: 80px;
		  width: 700px;
		  height: 470px;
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
			  <a style = "background-color: orange; color: black; cursor: default;">Date Functions</a>
			  <ul>
				<li><a href="MySQL-Function-Date-AddDate.php">ADDDATE()</a></li>
				<li><a href="MySQL-Function-Date-AddTime.php">ADDTIME()</a></li>
				<li><a href="MySQL-Function-Date-CurTime.php">CURTIME()</a></li>
				<li><a href="MySQL-Function-Date-Date.php">DATE()</a></li>
				<li><a href="MySQL-Function-Date-DateDiff.php">DATEDIFF()</a></li>
				<li><a style = "background-color: orange; color: black; cursor: default;">DATE_FORMAT()</a></li>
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
			<li><a class = "return" href="MySQL-Function-Menu.php">Return to Menu</a></li>
		  </ul>
		</nav>
	</div>
	
	<div class = "display-text">
		<h3>MySQL DATE_FORMAT() Function</h3>
		<p>
			Formats the date value according to the format string.
		</p>
		<p>
			The following specifiers was used in the format string. The .%. character is required before format specifier characters.
		</p>
		
		<table class  = "display">
			<tr>
				<th><b>Specifier</b></th>
				<th><b>Description</b></th>
			</tr>
			<tr>
				<td>%M</td>
				<td>Month name (January..December)</td>
			</tr>
			<tr>
				<td>%W</td>
				<td>Weekday name (Sunday..Saturday)</td>
			</tr>
			<tr>
				<td>%Y</td>
				<td>Year, numeric, four digits</td>
			</tr>
		</table>
	</div>

	<div class = "display-content">
		<?php
		
		$dbhost = 'localhost';
		$dbuser = 'Josh';
					
		$conn = mysql_connect($dbhost, $dbuser);
					
		mysql_select_db('company_db');
					
					
		$sqlDateFormat = "SELECT DATE_FORMAT('2000-02-14 06:30:00', '%W %M %Y');";
						
		$retval = mysql_query ($sqlDateFormat, $conn);
		
		echo ('<div style="background-color: #FFB028; color: black; border: 1px solid black; padding: 10px; text-align: center;">
				<b> '.$sqlDateFormat.' </b>
				<span style="float: right; cursor: pointer;" onclick="this.parentElement.style.display=\'none\';"><i class="fa-solid fa-xmark"></i></span>
			   </div>');
		
		if (!$retval)
		{
			die ('<div style="background-color: #FF9994; color: black; border: 1px solid black; padding: 10px; text-align: center;">
					<b> Error: ' . mysql_error() . ' </b>
					<span style="float: right; cursor: pointer;" onclick="this.parentElement.style.display=\'none\';"><i class="fa-solid fa-xmark"></i></span>
			      </div>');
						
		}
		if(mysql_num_rows($retval) > 0) {
			
			echo "<table class = 'display'><tr>";
			
			if(strpos($sqlDateFormat, 'DATE_FORMAT')){
				echo "<th>DATE_FORMAT('2000-02-14 06:30:00', '%W %M %Y')</th>";
			}
			echo "</tr>";
			
								 
			while($row = mysql_fetch_assoc($retval)){
				
				echo "<tr>";
				if(strpos($sqlDateFormat, 'DATE_FORMAT')){
					echo "<td>" . $row["DATE_FORMAT('2000-02-14 06:30:00', '%W %M %Y')"] . "</td>";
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
