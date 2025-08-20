<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marksheet Input</title>
    <style>
        .java {
            text-align: center;
        }
        .php {
            text-align: center;
        }
        .py {
            text-align: center;
        }
        .js {
            text-align: center;
        }
        .html {
            text-align: center;
        }
    </style>
</head>
<body>
    <center>
    <h1>Marksheet</h1>
    <form action="{{ url('') }}/markinput" method="get">
        <input type="text" name="java" class ='java' placeholder="Enter Java">
        <br><br>
        <input type="text" name="php" class='php' placeholder="Enter PHP">
        <br><br>
        <input type="text" name="py" class='py' placeholder="Enter Python">
        <br><br>
        <input type="text" name="js" class='js' placeholder="Enter JavaScript">
        <br><br>
        <input type="text" name="html" class="html" placeholder="Enter Html">
        <br><br>
        <input type="submit" value="Marksheet">
    </form>
    </center>
</body>
</html>