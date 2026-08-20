<?php
 $animals=["cat","dog","rat"];
 print_r($animals);
 //it will be replace by dog
//$animals[1]="giraffe";
//it will be replace by rat
//$animals[2]="bear";
//it will be replace by rat
//$animals[]="kangarooo";
 //var_dump($animals);
 echo count($animals);
 ?>
 <?php
 //creating associative array make array uses name keys instead of numbers that makes us  our readable and helps us to remember what each value represent
 //a label box where each box has meaningful name
 $student =[
    "name"=>"jhon",
    "age"=>20,
    "grade"=>"A",
    "Department"=>"BCA"
     ];
     echo $student["name"] ."<br>";
          echo $student["age"] ."<br>";
          echo $student["Department"] ."<br>";
        echo $student["grade"] ."<br>";

?>

