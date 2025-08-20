<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;

class CalMarkController extends Controller
{

            // Calculator Input
    public function calinput(Request $request) {
        $n1 = request() -> input('n1');
        $n2 = request() -> input('n2');

        $addition = $n1 + $n2;
        $subtract = $n1 - $n2;
        $multiply = $n1 * $n2;
        $division = $n1 / $n2;

        echo "<center><h1><b>";
        echo "<br>Addtition is: ".$addition;
        echo "<br>Subtract is: ".$subtract;
        echo "<br>Mulitply is: ".$multiply;
        echo "<br>Division is: ".$division;
    }

            // Marksheet Input

    public function markinput(Request $request) {
        $java = request() -> input('java');
        $php = request() -> input('php');
        $py = request() -> input('py');
        $js = request() -> input('js');
        $html = request() -> input('html');

        $total = 500;
        $obtain = $java + $php + $py + $js + $html;
        $percentage = ($obtain/$total)*100;

        echo "<center><h1><b>";
        echo "<br>Java Marks: ".$java;
        echo "<br>PHP Marks: ".$php;
        echo "<br>Python Marks: ".$py;
        echo "<br>JavaScript Marks: ".$js;
        echo "<br>Html Marks: ".$html;
        echo "<br>Obtain Marks: ".$obtain;
        echo "<br>Total Marks: ".$total;
        echo "<br>Percentage: ".$percentage."%";

        if($percentage >= 90) {
            $grade = "A+";
        } 
        elseif($percentage >= 80) {
            $grade = "A";
        }
        elseif($percentage >= 70) {
            $grade = "B";
        }
        elseif($percentage >= 69) {
            $grade = "C";
        }
        elseif($percentage >= 50) {
            $grade = "D";
        }
        else {
            $grade = "Fail";
        }
        echo "<br>Grade: ".$grade;
    }

            // Calculator Ajax

    public function ajaxinputCal(Request $request) {
        $n1 = $request -> input('n1');
        $n2 = $request -> input('n2');

        $data = [
            'addition' => $n1 + $n2,
            'subtract' => $n1 - $n2,
            'multiply' => $n1 * $n2,
            'division' => $n1 / $n2
        ];

        return response()->json($data);
     }


            // Marksheet Ajax

     public function ajaxinputMark(Request $request) {
        $java = $request->input('java');
        $php = $request->input('php');
        $py = $request->input('py');
        $js = $request->input('js');

        $totalmark = 400;
        $obtain = $java + $php + $py + $js;
        $percentage = ($obtain / $totalmark)*100;
        $grade = "";

        if($percentage >= 90) {
            $grade = "A+";
        }
        else if($percentage >= 80) {
            $grade = "A";
        }
        else if($percentage >= 70) {
            $grade = "B+";
            }
        else if($percentage >= 60) {
            $grade = "B";
        }
        else if($percentage >= 50) {
            $grade = "C";
        }
        else if($percentage >= 40) {
            $grade = "D";
        }
        else {
            $grade = "Fail";
        }
    
        $data = [
            'javamark' => $java,
            'phpmark' => $php,
            'pymark' => $py,
            'jsmark' => $js,
            'obtain' => $obtain,
            'totalmark' => $totalmark,
            'percentage' => number_format($percentage, 2) . '%', 
            'grade' => $grade
        ];

        return response()->json($data);
     }
}
