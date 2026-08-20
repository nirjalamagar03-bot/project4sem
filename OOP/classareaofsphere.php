<?php
define("PI", 3.14159);
class Sphere{
function setRadius($r){
    $this->radius=$r;
}
function area(){
    return 4*PI*($this->radius)^2;
}
function volume(){
    return 4/3*PI*($this->radius)^3;
}
}
//creating the object of the class
$sp=new Sphere();
//calling the setRadius method
$sp->setRadius(7);
//displaing the function
echo "Area of sphere:".$sp->area()."<br>";
echo "volume of sphere".$sp->volume();
?>