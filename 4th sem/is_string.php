<?php
$age = 25;
$name = "Alice";
$scores = [10, 12, 14, 20];
$is_student = true;

// Check if $age is an integer
if (is_int($age)) {
    echo "Age is: " . $age . "<br>";
}

// Check if $name is a string
if (is_string($name)) {
    echo "Name is a string: " . $name . "<br>";
}
?>

<?php
$input1 = "123";
$input2 = 456;
$input3 = "pk";

// Check if $input1 is numeric
if (is_numeric($input1)) {
    echo $input1 . " can be used for calculation.<br>";
}
?>

<?php
$empty_var = "";
$null_var = null;

// Check if variable is empty
if (empty($empty_var)) {
    echo "Value is empty.<br>";
}

// Check if variable is null
if (is_null($null_var)) {
    echo "Variable is null.";
}
?>