<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset = "UTF-8">
        <meta name = "viewport" content = "width=device-width, initial-scale=1.0">
    </head>
    <body>
        <form method = "post" action='index.php'>
        <label for="num1">Num 1:</label><br>
        <input type="text" id="num1" name="num1"><br>
        <label for="num2">Num 2:</label><br>
        <input type="text" id="num2" name="num2"><br><br>
        <label for="quantity">Quantity:</label><br>
        <input type = "quantity" id="quantity" name="quantity"><br><br>
        <select name="option" id="basic-dropdown">
            <option value="">Select an option</option>
            <option value="option1">Option 1 (price 100)</option>
            <option value="option2">Option 2 (price 200)</option>
            <option value="option3">Option 3 (price 300)</option>
        </select><br><br>
        <input type = "Submit" name="submit" value="Enter">
        </form>

        <?php
        if (isset($_POST['submit'])) {
            $num1 = $_POST['num1'];
            $num2 = $_POST['num2'];
            $quantity = $_POST['quantity'];
            $option = $_POST['option'];

            
            $sum = $num1 + $num2;
            $difference = $num1 - $num2;
            $product = $num1 * $num2;
            if ($num2 != 0) {
                $quotient = $num1 / $num2;
            } else {
                $quotient = "Cannot divide by zero.";
            }

            if ($option == "option1") {
                $price = 100;
                $optiontext = "Option 1";

            } else if ($option == "option2") {
                $price = 200;
                $optiontext = "Option 2";

            } else if ($option == "option3") {
                $price = 300;
                $optiontext = "Option 3";
            } 

           

            
            $totalCost = $price * $quantity;

            
            echo "<h3>The sum is: $sum  </h3>";
            echo "<h3>The difference is: $difference</h3>";
            echo "<h3>The product is: $product</h3>";
            echo "<h3>The quotient is: $quotient</h3>";
            echo "<h3>You selected $optiontext</h3>";
            echo "<h3>Total cost: $totalCost</h3>";

            
        }
        ?>
    </body>
</html>