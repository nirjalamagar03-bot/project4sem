<?php
class Areaoffourwalls{
function fourwalls($w,$h,$l){
    $this->width=$w;
    $this->height=$h;
    $this->length=$l;
}
function area(){
    return 2*$this->height*($this->length*$this->width);
}
function perimeter(){
    return 2*($this->length+$this->width);
}
function volume(){
    return $this->length*$this->width*$this->height;
}
}
//creating the object
$walls=new Areaoffourwalls();
//calling the fourwalls method
$walls->fourwalls(10,9,7);
//displaing the method(function)
echo "Area of fourwalls:".$walls->area()."<br>";
echo " perimeter:".$walls->perimeter()."<br>";;
echo "volume:".$walls->volume();
?>