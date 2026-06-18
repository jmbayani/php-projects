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
			<li><a style = "background-color: orange; color: black; cursor: default;">Count</a></li>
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
		<h3>MySQL COUNT Function</h3>
		<p>
			The MySQL COUNT aggregate function is used to count the number of rows in a database table.
		</p>
		<p>
			MySQL COUNT function is the simplest function and very useful in counting the number of records, which are expected to be returned by a SELECT statement.
		</p>
		<p>
			To understand COUNT function, consider an company_tb table, which is seen in the main menu page.
		</p>
		<p>
			Now, suppose based on the table in the menu you want to count total number of records for Glassware Inc. in this table, then you can do it as follows:
		</p>
		
	</div>

	<div class = "display-content">
		<?php
		
		$dbhost = 'localhost';
		$dbuser = 'Josh';
					
		$conn = mysql_connect($dbhost, $dbuser);
					
		mysql_select_db('company_db');
					
					
		$sqlcount = "SELECT COUNT(*) FROM company_tb WHERE Company_name ='Glassware Inc.'";
						
		$retval = mysql_query ($sqlcount, $conn);
		
		echo ('<div style="background-color: #FFB028; color: black; border: 1px solid black; padding: 10px; text-align: center;">
				<b> '.$sqlcount.' </b>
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
			
			if(strpos($sqlcount, 'Company_id') && !strpos($sqlcount, 'COUNT(Company_id)') && !strpos($sqlcount, 'WHERE Company_id')==true){
				echo "<th>Company ID</th>";
			}
			if(strpos($sqlcount, 'Company_name') && !strpos($sqlcount, 'COUNT(Company_name)') && !strpos($sqlcount, 'WHERE Company_name')==true){
				echo "<th>Company Name</th>";
			}
			if(strpos($sqlcount, 'Founding_date') && !strpos($sqlcount, 'COUNT(Founding_date)') && !strpos($sqlcount, 'WHERE Founding_date')==true){
				echo "<th>Founding Date</th>";
			}
			if(strpos($sqlcount, 'Revenue') && !strpos($sqlcount, 'COUNT(Revenue)') && !strpos($sqlcount, 'WHERE Revenue')==true){
				echo "<th>Revenue</th>";
			}
			if(strpos($sqlcount, 'COUNT(Company_id)')){
				$query_extract = substr($sqlcount,  strpos($sqlcount, 'COUNT(Company_id)'), strlen('COUNT(Company_id)'));
				echo "<th>".$query_extract."</th>";
			}
			if(strpos($sqlcount, 'COUNT(Company_name)')){
				$query_extract = substr($sqlcount,  strpos($sqlcount, 'COUNT(Company_name)'), strlen('COUNT(Company_name)'));
				echo "<th>".$query_extract."</th>";
			}
			if(strpos($sqlcount, 'COUNT(Founding_date)')){
				$query_extract = substr($sqlcount,  strpos($sqlcount, 'COUNT(Founding_date)'), strlen('COUNT(Founding_date)'));
				echo "<th>".$query_extract."</th>";
			}
			if(strpos($sqlcount, 'COUNT(Revenue)')){
				$query_extract = substr($sqlcount,  strpos($sqlcount, 'COUNT(Revenue)'), strlen('COUNT(Revenue)'));
				echo "<th>".$query_extract."</th>";
			}
			if(strpos($sqlcount, 'COUNT(*)')){
				$query_extract = substr($sqlcount,  strpos($sqlcount, 'COUNT(*)'), strlen('COUNT(*)'));
				echo "<th>".$query_extract."</th>";
			}
			echo "</tr>";
			
								 
			while($row = mysql_fetch_assoc($retval)){
				
				echo "<tr>";
				if(strpos($sqlcount, 'Company_id') && !strpos($sqlcount, 'COUNT(Company_id)') && !strpos($sqlcount, 'WHERE Company_id')==true){
					echo "<td>" . $row["Company_id"] . "</td>";
				}
				if(strpos($sqlcount, 'Company_name') && !strpos($sqlcount, 'COUNT(Company_name)') && !strpos($sqlcount, 'WHERE Company_name')==true){
					echo "<td>" . $row["Company_name"] . "</td>";
				}
				if(strpos($sqlcount, 'Founding_date') && !strpos($sqlcount, 'COUNT(Founding_date)') && !strpos($sqlcount, 'WHERE Founding_date')==true){
					echo "<td>" . $row["Founding_date"] . "</td>";
				}
				if(strpos($sqlcount, 'Revenue') && !strpos($sqlcount, 'COUNT(Revenue)') && !strpos($sqlcount, 'WHERE Revenue')==true){
					echo "<td>" . $row["Revenue"] . "</td>";
				}
				if(strpos($sqlcount, 'COUNT(Company_id)')){
					$query_extract = substr($sqlcount,  strpos($sqlcount, 'COUNT(Company_id)'), strlen('COUNT(Company_id)'));
					echo "<td>".$row[$query_extract]."</th\d>";
				}
				if(strpos($sqlcount, 'COUNT(Company_name)')){
					$query_extract = substr($sqlcount,  strpos($sqlcount, 'COUNT(Company_name)'), strlen('COUNT(Company_name)'));
					echo "<td>".$row[$query_extract]."</th\d>";
				}
				if(strpos($sqlcount, 'COUNT(Founding_date)')){
					$query_extract = substr($sqlcount,  strpos($sqlcount, 'COUNT(Founding_date)'), strlen('COUNT(Founding_date)'));
					echo "<td>".$row[$query_extract]."</th\d>";
				}
				if(strpos($sqlcount, 'COUNT(Revenue)')){
					$query_extract = substr($sqlcount,  strpos($sqlcount, 'COUNT(Revenue)'), strlen('COUNT(Revenue)'));
					echo "<td>".$row[$query_extract]."</th\d>";
				}
				if(strpos($sqlcount, 'COUNT(*)')){
					$query_extract = substr($sqlcount,  strpos($sqlcount, 'COUNT(*)'), strlen('COUNT(*)'));
					echo "<td>".$row[$query_extract]."</th\d>";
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
