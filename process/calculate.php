<?php

function calculate(int $num1, int $num2, $operator) : String
{
    switch($operator)
    {
        case '+':
        {
            return strval($num1 + $num2);
        }
        case '-':
        {
            return strval($num1 - $num2);
        }
        case 'X':
        {
            return strval($num1 * $num2);
        }
        case '/':
        {
            return strval($num1 / $num2);
        }
        case '%':
        {
            return strval($num1 % $num2);
        }
        default:
        {
            return "";
        }
    }
}

?>