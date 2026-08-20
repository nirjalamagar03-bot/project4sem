<?php
//is when one class uses properties and methods from another class like child. it traits from a parent.
//this lets the new class reuse code and add its own special features.
//in  the given example, a gen eral class classed shap which has color an d method to descrbe the shape 
//a rectangle class can inherit from session_cache_expire//it gets the color and description automatically
//and it has its own properties fpr width and height. plus a method to calculate area.
class Shape{
    protected $color;
    private $type='Shape';
    public function __construct($color='red'){
        $this->color=$color;
    }
    public function describe(){
        return "This".$this->type."is".$this->color;
    }

}
class Rectangle extends Shape{
    public $width;
    public $height;
   
    public function __construct($width,$height) 
}
?>