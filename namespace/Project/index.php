<?php

// Include reusable files
include "header.php";
include "Student.php";

// Import namespace
use College\Student;

// Create object
$student = new Student();

// Display student information
$student->display(
    "Ram Sharma",
    "BCA",
    "5th Semester"
);

// Include footer
include "footer.php";

?>