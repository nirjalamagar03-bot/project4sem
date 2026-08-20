<?php

// Declare a class named Student
class Student {

  // Properties (variables) of the class
  var $first_name;
  var $last_name;
  var $country = 'None';

  // Method (function) of the class
  function say_hello() {
    return 'Hello world!';
  }

}

// Create the first object of the Student class
$student1 = new Student;

// Assign values to the properties of student1
$student1->first_name = 'Lucy';
$student1->last_name = 'Ricardo';

// Create the second object of the Student class
$student2 = new Student;

// Assign values to the properties of student2
$student2->first_name = 'Ethel';
$student2->last_name = 'Mertz';

// Display the first and last name of student1
echo $student1->first_name . " " . $student1->last_name . "<br />";

// Display the first and last name of student2
echo $student2->first_name . " " . $student2->last_name . "<br />";

// Call the say_hello() method using student1 object
echo $student1->say_hello() . "<br />";

// Call the say_hello() method using student2 object
echo $student2->say_hello() . "<br />";

// -----------------------------
// Class Method Functions
// -----------------------------

// Get all methods of the Student class
$class_methods = get_class_methods('Student');

// Convert the array of methods into a string using implode()
echo "Class methods: " . implode(', ', $class_methods) . "<br />";

// Check whether the method "say_hello" exists in the Student class
if(method_exists('Student', 'say_hello')) {
  echo "Method say_hello() exists in Student class.<br />";
} else {
  echo "Method say_hello() does not exist in Student class.<br />";
}

?>