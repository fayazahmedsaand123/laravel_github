<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marksheet Ajax</title>
    <style>
        #java, #php, #py, #js {
            text-align: center;
            font-size: 20px;
        }
        #Mark {
            text-align: center;
            font-size: 50px;
            font-style: italic;
            color: blueviolet;
        }
        h1 {
            color: hotpink;
            font-family: cursive;
        }
        #MarkBtn {
            display: inline-block;
            border: none;
            background-color: #4caf50;
            color: white;
            font-size: 20px;
            border-radius: 8px;
            font-weight: bold;
            padding: 12px 24px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.2);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif
        }
        #MarkBtn:hover {
            background-color: #45a049;
            transform: scale(1.05);
        }
    </style>
</head>
<body>
    <center>
    <h1>Marksheet Ajax Laravel</h1>
    <input type="text" id="java" name="java" placeholder="Enter Java">
     <br><br>
    <input type="text" id="php" name="php" placeholder="Enter PHP">
    <br><br>
    <input type="text" id="py" name="py" placeholder="Enter Python">
    <br><br>
    <input type="text" id="js" name="js" placeholder="Enter JavaScript">
    <br><br> 
    <input type="submit" id="MarkBtn" value="Marksheet">
    </center>
    <p id="Mark"></p>
        
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script>
            $(document).ready(function(){
            //    alert("Successfully document");
                
                $("#MarkBtn").on("click",function(){
                    var java = $("#java").val();
                    var php = $("#php").val();
                    var py = $("#py").val();
                    var js = $("#js").val();  

                    $.ajax({
                        url:'/ajaxinputMark',
                        type:'get',
                        data:'java=java&java='+java+'&php='+php+'&py='+py+'&js='+js,
                        success: function(data) {
                            alert("Marksheet Successfully");
                            $("#Mark").html(
                                "<br>Java Marks: " + data.javamark +
                                "<br>PHP Marks: " + data.phpmark +
                                "<br>Python Marks: " + data.pymark +
                                "<br>JavaScript Marks: " + data.jsmark +
                                "<br>Total Marks: " + data.totalmark +
                                "<br>Obtain Marks: " + data.obtain +
                                "<br>Percentage: " + data.percentage +
                                "<br>Grade: " + data.grade
                            );
                        }
                    });
                });
            });
        </script>
</body>
</html>