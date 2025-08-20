<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculator Ajax</title>
    <style>
        #n1 {
            text-align: center;
            font-size: 20px;
        }
        #n2 {
            text-align: center;
            font-size: 20px;
        }
        #Cal {
            text-align: center;
            font-size: 50px;
            font-style: italic;
            color: blueviolet;
        }
        h1 {
            color: hotpink;
            font-family: cursive;
        }
        #calculatorbtn {
            display: inline-block;
            background-color: #4caf50;
            color: white;
            font-weight: bold;
            padding: 12px 24px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.2);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            border: none;
            font-size: 20px;
        }
        #calculatorbtn:hover {
            background-color: #45a049;
            transform: scale(1.05);
        }
    </style>
</head>
<body>
    <center>
    <h1>Calculator Ajax Laravel</h1>
    <input type="text" id='n1' name="n1" placeholder="Enter N1">
    <br><br>
    <input type="text" id='n2' name="n2" placeholder="Enter N2">
    <br><br>
    <input type="submit" id="calculatorbtn" value="Calculator">
    </center>

    <p id="Cal"></p>


    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script>
            $(document).ready(function(){
            //    alert("Docuement Successfully");
            //    reload();

                $("#calculatorbtn").on("click",function(){
                    var n1 = $("#n1").val();
                    var n2 = $("#n2").val();

                    $.ajax({
                        url:'/ajaxinputCal',
                        type:'get',
                        data:'&n1='+n1+'&n2='+n2,
                        success:function(data) {
                            alert("Successfully Calculator");
                            $("#Cal").html(
                                "<br>Additionis: " + data.addition +
                                "<br>Subtract is: " + data.subtract +
                                "<br>Multiply is: " +data.multiply +
                                "<br>Division is: " + data.division
                            );
                        }
                    });
                });
            });

        </script>
</body>
</html>