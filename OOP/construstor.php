<?php

//is a special function name _construct() inside the class 
//it runs automatically when a new object is created ffrom the class
//the constructor can have argument to initialize the object properties
//it can also have a no arguments if you dont need to pass to any data when creating the object
class Rect{
    public $width;
    public $height;
    public function __construct($w,$h)
    {
        this->width=$w;
        this->height=$h;
        echo "width:".$rect->width."<br>";
echo "width:".$rect->height."<br>";
    }
    

}
$rect=new Rect(10,8);
?>