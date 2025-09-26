<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body class="GUI">
    <form action="" method="post">
    value 1: <input type="text" name="val1" size=10>
    value 2: <input type="text" name="val2" size=10>
        <hr />
    Calculation:<br />

    <input type="radio" name="calc" value="add" checked>Add
    <input type="radio" name="calc" value="sub" checked>Subtract
    <input type="radio" name="calc" value="multiply" checked>Multiply
    <input type="radio" name="calc" value="divide" checked>Divide
    <br />

    <input type="submit" value="Calculate">
    <input type="reset" value="Clear">
    </form>
</body>
</html>

<style>
    .GUI{
        background: #FF6600;
    }
</style>