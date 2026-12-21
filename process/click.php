<?php 

require __DIR__ . '/calculate.php';
require __DIR__ . '/session.php';
if($_SERVER['REQUEST_METHOD'] == 'POST')
{
    
    if(isset($_REQUEST['clear']))
    {
            $_SESSION['nilai'] = "";
            header('Location: ../index.php');
            exit;
    }
    else
    {
        $val = $_REQUEST['nilai'];
        $operator = '';
        for($i = 0;$i<strlen($val); $i++)
        {
            if($val[$i] == '+' || $val[$i] == '-' || $val[$i] == '/' || $val[$i] == 'X')
            {
                $operator = $val[$i];
                $val[$i] = ' ';
            }
                
        }
       
        $splitVal = explode(' ', $val);
         
        if($splitVal[0] == null || $splitVal[1] == null)
            {
                header('Location: ../index.php');
                exit;
            }
        $_SESSION['nilai'] = calculate($splitVal[0], $splitVal[1], $operator);
      
        header('Location: ../index.php');
    }
}


?>