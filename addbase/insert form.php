<!DOCTYPE html>

<html>
<head>
	<title>Food Supply Management Form</title>
</head>
	<body>
	<center><h1>Food Supply Management Database</h1></center>
    <form method="post" action="insert database.php">
            
		<b> <label for="supply">Suppliers</label> </b> <!-- Suppliers Form --> <br> <br>

            <label for="SupplyID">Supplier ID:</label>
            <input type="text" name="supplier_id" id="SupplyID" maxlength="5" size="5" oninput="supply_id_ref.value = SupplyID.value"> <br> <br>
			   
			<label for="CompName">Company Name:</label>
            <input type="text" name="company_name" id="CompName" maxlength="30" size="30"> <br> <br>
 
            <label for="RepFirst">Rep First Name:</label>
            <input type="text" name="rep_fname" id="RepFirst" maxlength="20" size="20"> <br> <br>
			   
			<label for="RepLast">Rep Last Name:</label>
            <input type="text" name="rep_lname" id="RepLast" maxlength="20" size="20"> <br> <br>
 
            <label for="ReferredBy">Referred By:</label>
            <input type="text" name="referred_by" id="ReferredBy" maxlength="5" size="5"> <br> <br>
			
		<hr>
			
		<b> <label for="ingredient">Ingredients</label> </b> <!-- Ingredients Form --> <br> <br>
			
            <label for="IngrID">Ingredient ID:</label>
            <input type="text" name="ingredient_id" id="IngrID" maxlength="5" size="5" oninput="ingredient_id_ref.value = IngrID.value"> <br> <br>
			   
			<label for="IngrName">Ingredient Name:</label>
            <input type="text" name="ingredient_name" id="IngrName" maxlength="30" size="30"> <br> <br>
			
            <label for="Unit">Unit:</label>
            <input type="text" name="unit" id="Unit" maxlength="10" size="10"> <br> <br>
			   
			<label for="UnitPrice">Unit Price:</label>
            <input type="text" name="unit_price" id="UnitPrice" maxlength="8" size="8"> <br> <br>
			   
			<label for="FoodGroup">Food Group:</label>
            <input type="text" name="food_group" id="FoodGroup" maxlength="15" size="15"> <br> <br>

            <label for="Inventory">Inventory:</label>
            <input type="text" name="inventory" id="Inventory" maxlength="10" size="10"> <br> <br>
			   
			<label for="SupplyID">Supplier ID:</label>
            <input type="text" name="supply_id_ref" id="supply_id_ref" maxlength="5" size="5"> <br> <br>

		<hr>
			
		<b> <label for="item">Items</label> </b> <!-- Items Form --> <br> <br>
			
            <label for="ItemID">Item ID:</label>
            <input type="text" name="item_id" id="ItemID" maxlength="5" size="5" oninput="item_id_ref1.value = ItemID.value; item_id_ref2.value = ItemID.value;"> <br> <br>
			   
			<label for="ItemName">Item Name:</label>
            <input type="text" name="item_name" id="ItemName" maxlength="30" size="30"> <br> <br>

            <label for="ItemPrice">Item Price:</label>
            <input type="text" name="item_price" id="ItemPrice" maxlength="8" size="8"> <br> <br>
			   
			<label for="DateAdded">Date Added:</label>
            <input type="date" name="date_added" id="DateAdded"> <br> <br>

		<hr>
			
		<b> <label for="made with">Made With</label> </b> <!-- Made With Form --> <br> <br>

            <label for="ItemID">Item ID:</label>
            <input type="text" name="item_id_ref1" id="item_id_ref1" maxlength="5" size="5"> <br> <br>
			   
			<label for="IngrID">Ingredient ID:</label>
            <input type="text" name="ingredient_id_ref" id="ingredient_id_ref" maxlength="5" size="5"> <br> <br>
			   
			<label for="Quantity">Quantity:</label>
            <input type="text" name="made_with_quantity" id="Quantity" maxlength="10" size="10"> <br> <br>
			
		<hr>
			
		<b> <label for="meal">Meals</label> </b> <!-- Meals Form --> <br> <br>
			
            <label for="MealID">Meal ID:</label>
            <input type="text" name="meal_id" id="MealID" maxlength="5" size="5" oninput="meal_id_ref.value = MealID.value"> <br> <br>
			   
			<label for="MealName">Meal Name:</label>
            <input type="text" name="meal_name" id="MealName" maxlength="10" size="10"> <br> <br>

            <label for="Description">Description:</label>
			<input type="text" name="description" id="Description" maxlength="30" size="30"> <br> <br>

		<hr>
			
		<b> <label for="part of">Part Of</label> </b> <!-- Part Of Form --> <br> <br>

            <label for="MealID">Meal ID:</label>
            <input type="text" id="meal_id_ref" maxlength="5" size="5"> <br> <br>
			   
			<label for="ItemID">Item ID:</label>
            <input type="text" id="item_id_ref2" maxlength="5" size="5"> <br> <br>
			   
			<label for="Quantity">Quantity:</label>
            <input type="text" name="part_of_quantity" id="Quantity" maxlength="10" size="10"> <br> <br>
			   
			<label for="Discount">Discount:</label>
            <input type="text" name="discount" id="Discount" maxlength="5" size="5"> <br> <br>

		<hr>
			
		<b> <label for="menuitems">Menu Items</label> </b> <!-- Menu Items Form --> <br> <br>

            <label for="MenuItemID">Menu Item ID:</label>
            <input type="text" name="menu_item_id" id="MenuItemID" maxlength="5" size="5"> <br> <br>
			   
			<label for="MenuItemName">Menu Item Name:</label>
            <input type="text" name="menu_item_name" id="MenuItemName" maxlength="30" size="30"> <br> <br>

            <label for="MenuItemPrice">Menu Item Price:</label>
            <input type="text" name="menu_item_price" id="MenuItemPrice" maxlength="8" size="8"> <br> <br>
			
		<hr>
		
		<input type="submit" name="submit_all" value="Submit All">
           
    </form>
	</body>
</html>