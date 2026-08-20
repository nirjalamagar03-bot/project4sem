<?php

require 'CollegeStudent.php';
require 'SchoolStudent.php';

$college = new College\Student();
$school = new School\Student();

$college->info();
$school->info();

?>