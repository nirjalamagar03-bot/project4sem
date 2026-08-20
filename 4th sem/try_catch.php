<?php
try{
    //this will cause an error 
    $result=20/2;
    echo"Result is:".$result;

}//the try catch allow you to handle error gracefully instead of letting your program crash when an errors occurs
// in try lock,execution jump to the catch block when you can handle the problem
catch (DivisionByZeroErro $e){
    echo"caught division by zero";
}
?>
<?php
function safeDivide($num1,$num2){
    if($num2===0){
        throw new Exception("can't divide by zero");
    }
    return $num1/$num2;
}
try{
    $value1=20;
    $value2=0;
    $output=safeDivide($value1,$value2);
    echo"division Result=".$output."<br>";

}
catch(Exception $e){
    echo "An error:".$e->getMessage();
}
?>
<?php
try{
    throw new Exception("something wrong");

}
catch(Exception $e){
    echo"message".$e->getMessage()."<br>";
        echo"line".$e->getLine()."<br>";
    echo"file".$e->getFile()."<br>";

}
?>