<?php 

require __DIR__ . '/process/session.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Caclulator</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="javascript/script.js"></script>
</head>
<body>
    <form action="process/click.php" method="post">
    <h4>Kalkulator</h4>
   
    <input type="text" name='nilai' id="calc" <?php echo 'value='. $_SESSION['nilai'] ?>>
    <div>
        <input type='button' value="1" onclick="addToNum('1')">
        <input type='button' value="2" onclick="addToNum('2')">
        <input type='button' value="3" onclick="addToNum('3')">
        <input type='button' value="+" onclick="addToNum('+')">
    </div>
    <div>
        <input type='button' value="4" onclick="addToNum('4')">
        <input type='button' value="5" onclick="addToNum('5')">
        <input type='button' value="6" onclick="addToNum('6')">
        <input type='button' value="-" onclick="addToNum('-')">
    </div>
    <div>
        <input type='button' value="7" onclick="addToNum('7')">
        <input type='button' value="8" onclick="addToNum('8')">
        <input type='button' value="9" onclick="addToNum('9')">
        <input type='button' value="x" onclick="addToNum('X')">
    </div>
    <div>
        <input type='button' value="0" onclick="addToNum('0')">
        <input type='button' value="/" onclick="addToNum('/')">
        <button name="clear">C</button>
        <button name="=">=</button>
    </div>
   </form>
</body>
</html>