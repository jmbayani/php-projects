<?php
	include("connect.php");
	
	// SQL FOR --SUPPLIERS--
	$sql_suppliers = "INSERT INTO suppliers (supplierid, company_name, rep_fname, rep_lname, referred_by)
					  VALUES ('$supplier_id', '$company_name', '$rep_fname', '$rep_lname', '$referred_by')";
					  
	// SQL FOR --INGREDIENTS--
	$sql_ingredients = "INSERT INTO ingredients (ingredientid, name, unit, unitprice, foodgroup, inventory, supplierid)
					    VALUES ('$ingredient_id', '$ingredient_name', '$unit', '$unit_price', '$food_group', '$inventory', '$supplier_id_ref')";
						
	// SQL FOR --ITEMS--
	$sql_items = "INSERT INTO items (itemid, name, price, dateadded)
				  VALUES ('$item_id', '$item_name', '$item_price', '$date_added')";
				  
	// SQL FOR --MADE WITH--
	$sql_madewith = "INSERT INTO madewith (itemid, ingredientid, quantity)
					 VALUES ('$item_id_ref1', '$ingredient_id_ref', '$made_with_quantity')";
					 
	// SQL FOR --MEALS--
	$sql_meals = "INSERT INTO meals (mealid, name, description)
				  VALUES ('$meal_id', '$meal_name', '$description')";
				  
	// SQL FOR --PART OF--
	$sql_partof = "INSERT INTO partof (mealid, itemid, quantity, discount)
				   VALUES ('$meal_id_ref', '$item_id_ref2', '$part_of_quantity', '$discount')";
				
	// SQL FOR --MENU ITEMS--
	$sql_menuitems = "INSERT INTO menuitems (menuitemid, name, price)
					  VALUES ('$menu_item_id', '$menu_item_name', '$menu_item_price')";
	
	if(isset($_POST['submit_all'])){
		
		// --SUPPLIERS--
		$supplier_id = $_POST['supplier_id'];
		$company_name = $_POST['company_name'];
		$rep_fname = $_POST['rep_fname'];
		$rep_lname = $_POST['rep_lname'];
		$referred_by = $_POST['referred_by'];
		// --INGREDIENTS--
		$ingredient_id = $_POST['ingredient_id'];
		$ingredient_name = $_POST['ingredient_name'];
		$unit = $_POST['unit'];
		$unit_price = $_POST['unit_price'];
		$food_group = $_POST['food_group'];
		$inventory = $_POST['inventory'];
		$supplier_id_ref = $_POST['supply_id_ref'];
		// --ITEMS--
		$item_id = $_POST['item_id'];
		$item_name = $_POST['item_name'];
		$item_price = $_POST['item_price'];
		$date_added = $_POST['date_added'];
		// --MADE WITH--
		$item_id_ref1 = $_POST['item_id_ref1'];
		$ingredient_id_ref = $_POST['ingredient_id_ref'];
		$made_with_quantity = $_POST['made_with_quantity'];
		// --MEALS--
		$meal_id = $_POST['meal_id'];
		$meal_name = $_POST['meal_name'];
		$description = $_POST['description'];
		// --PART OF--
		$meal_id_ref = $_POST['meal_id_ref'];
		$item_id_ref2 = $_POST['item_id_ref2'];
		$part_of_quantity = $_POST['part_of_quantity'];
		$discount = $_POST['discount'];
		// --MENU ITEMS--
		$menu_item_id = $_POST['menu_item_id'];
		$menu_item_name = $_POST['menu_item_name'];
		$menu_item_price = $_POST['menu_item_price'];
		
		echo '<script type="text/javascript">';
		if (mysqli_query($conn, $sql_suppliers)) {
			echo ' alert("Table \'suppliers\' added to database.");';  
			echo ' window.location.href = "insert form.php";';
			
			if (mysqli_query($conn, $sql_ingredients)) {
				echo ' alert("Table \'ingredients\' added to database.");';  
				echo ' window.location.href = "insert form.php";';  
				
				if (mysqli_query($conn, $sql_items)) {
					echo ' alert("Table \'items\' added to database.");';  
					echo ' window.location.href = "insert form.php";';  
					
					if (mysqli_query($conn, $sql_madewith)) {
						echo ' alert("Table \'madewith\' added to database.");';  
						echo ' window.location.href = "insert form.php";';  
						
						if (mysqli_query($conn, $sql_partof)) {
							echo ' alert("Table \'partof\' added to database.");';  
							echo ' window.location.href = "insert form.php";';  
							
							if (mysqli_query($conn, $sql_menuitems)) {
								echo ' alert("Table \'menuitems\' added to database.");';  
								echo ' window.location.href = "insert form.php";';  
							}
							else 
							{
								echo ' alert("Error: " '. $sql_menuitems . '"<br>" . '$conn->error'");';  
								echo ' window.location.href = "insert form.php";';  
							}
						}
						else 
						{
							echo ' alert("Error: " '. $sql_partof . '"<br>" . '$conn->error'");';  
							echo ' window.location.href = "insert form.php";';  
						}
					}
					else 
					{
						echo ' alert("Error: " '. $sql_madewith . '"<br>" . '$conn->error'");';  
						echo ' window.location.href = "insert form.php";';  
					}
				}
				else 
				{
					echo ' alert("Error: " '. $sql_items . '"<br>" . '$conn->error'");';  
					echo ' window.location.href = "insert form.php";';  
				}
			}
			else 
			{
				echo ' alert("Error: " '. $sql_ingredients . '"<br>" . '$conn->error'");';  
				echo ' window.location.href = "insert form.php";';  
			}
		}
		else 
		{
			echo ' alert("Error: " '. $sql_suppliers . '"<br>" . '$conn->error'");';  
			echo ' window.location.href = "insert form.php";';  
		}
		echo '</script>';
	}
?>