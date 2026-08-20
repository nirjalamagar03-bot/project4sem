<?php

class Student {

}

$student1 = new Student;
$student2 = new Student;


echo get_class($student2) . "<br />";

$class_names = ['Product', 'Student', 'student'];
foreach($class_names as $class_name) {
  if(is_a($student2, $class_name)) {
    echo "student2 is a {$class_name}.<br />";
  } else {
    echo "student2 is not a {$class_name}.<br />";
  }
}

?>
