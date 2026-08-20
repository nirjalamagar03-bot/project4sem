
<?php
$email = 'user@domain.com';
//strpos strpos() stands for string position.
//It is used to find the position of a character or substring inside a string.
if (strpos($email, '@') !== false && strpos($email, '.') !== false) {
    echo 'Email valid' . '<br>';
} else {
    echo 'Email invalid' . '<br>';
}
?>