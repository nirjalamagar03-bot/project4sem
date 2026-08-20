<?php
//define the function section
function printHeader(){
    echo "<h1>MY WEBSITE</h1>";
}
function printFooter(){
    echo "<p> Copy right</p>";
}
function displaypage(){
    printHeader();
    echo "<p> page containts </p>";
    printFooter();
}
//calling the main function 
displaypage();
?>