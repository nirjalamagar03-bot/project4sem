<?php
namespace College;

class Student
{
    public function display($name, $program, $semester)
    {
        echo "<h3>Student Details</h3>";
        echo "Name: $name <br>";
        echo "Program: $program <br>";
        echo "Semester: $semester <br>";
    }
}
?>