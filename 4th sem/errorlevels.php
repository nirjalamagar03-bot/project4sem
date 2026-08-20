<?php
//controls which error that will show you to see all error during development we use this syntax
//
error_reporting(E,ALL);
//ini_set make sure error are display in screen 
ini_set('display_errors',1);
//create an error to see itin the action
//type of error
//fatal error-that stop the script completely which mean php cannot contiue running
//waring-that tell something wrong but let script continue running
//notice-provide notification
echo $undefined_variable;
?>