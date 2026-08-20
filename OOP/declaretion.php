<?php
class student
{
    private $stu_name;
    function getData($sname)
    {
$this->stu_name=$sname;
    }
    function showData(){
      echo $this->stu_name;

    }
}
$purvik =new Student(); 
$purvik->getData("Purvik");
$purvik->showData();

$ramesh =new Student();
$ramesh ->getData("Ramesh");
$ramesh->showData();

?>