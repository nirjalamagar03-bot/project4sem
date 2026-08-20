<?php
class Rectangle{
function setDimen($w,$h){
    $this->width=$w;
    $this->height=$h;
}
function area(){
    return $this->width*$this->height;
}
}
//creating the object
$rect=new Rectangle();
//calling the setDimen method
$rect->setDimen(10,9);
//displaing the method
echo "Area of rectangle:".$rect->area();
?>