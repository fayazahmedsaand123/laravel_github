<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculator Input</title>
    <style>
        .n1 {
            text-align: center;
        }
        .n2 {
            text-align: center;
        }
    </style>
</head>
<body>
    <center>
    <h1>Calculator</h1>
    <form action="{{ url('') }}/calinput" method="get">
    <input type="text" name="n1" class='n1' placeholder="Enter a N1">
    <br><br>
    <input type="text" name="n2" class='n2' placeholder="Enter a N2">
    <br><br>
    <input type="submit" name="calculator" value="Calculator">
    </form>
    </center>
</body>
</html>