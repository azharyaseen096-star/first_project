<!DOCTYPE html>
<html>
<head>
    <title>Simple PHP Calculator</title>
    <style>
        body{
            font-family: Arial;
            text-align: center;
            margin-top: 50px;
        }

        .box{
            width: 300px;
            margin: auto;
            padding: 20px;
            border: 2px solid black;
            border-radius: 10px;
        }

        input, select, button{
            width: 90%;
            padding: 10px;
            margin: 10px 0;
        }

        h2{
            color: green;
        }
    </style>
</head>
<body>

<div class="box">
    <h1>PHP Calculator</h1>

    <form method="POST">
        <input type="number" name="num1" placeholder="Enter First Number" required>

        <input type="number" name="num2" placeholder="Enter Second Number" required>

        <select name="operator">
            <option value="+">Addition (+)</option>
            <option value="-">Subtraction (-)</option>
            <option value="*">Multiplication (*)</option>
            <option value="/">Division (/)</option>
        </select>

        <button type="submit" name="calculate">Calculate</button>
    </form>

    <?php
        if(isset($_POST['calculate'])){

            $num1 = $_POST['num1'];
            $num2 = $_POST['num2'];
            $operator = $_POST['operator'];

            switch($operator){

                case "+":
                    $result = $num1 + $num2;
                    break;

                case "-":
                    $result = $num1 - $num2;
                    break;

                case "*":
                    $result = $num1 * $num2;
                    break;

                case "/":
                    if($num2 != 0){
                        $result = $num1 / $num2;
                    } else {
                        $result = "Cannot divide by zero";
                    }
                    break;

                default:
                    $result = "Invalid Operation";
            }

            echo "<h2>Result: $result</h2>";
        }
    ?>

</div>

</body>
</html>

