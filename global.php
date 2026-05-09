<?php

//Global and Local variable in PHP

//Global:
//Global variable in php is declared outside of the any function and can be accessed anywhere in the script but directly not inside functions unless specified.


//example:
// $y=20;

// function globalVariable()
// {
//     global $y; //using global keyword inside the function we can access the global variable
//     echo $y; 
    // echo $GLOBALS['y']; //$GLOBALS : is a super global associativearray that stores all global variable.
// }

// globalVariable();
// echo $y;

//Local:
//A local variable in php is declared inside a function and can be used inside only the function.

//Example:
function localVariable()
{
    $x=10;
    echo $x;
}

localVariable();
//echo $x; // error :undefined variable
?>