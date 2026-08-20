<?php
$var="Programming";
//echo $sr=($var, 0,7) output program
//If you mean substr() in PHP (sometimes written mistakenly as strsub),
//  it is used to extract a part of a string.
echo substr($var,-4);
//echo $sr;

?>
<?php
$password ='mypassword233';
if(strlen($password)>=8){
    echo"\nPassword is long";
}
else{
    echo"Password must be 8 char";
}
?>

<?php
$text='learning php programming';
$position=strpos($text,'php');
echo $position;
?>

<?php
if(strpos($text,'php')!==false){
    echo"Found the text".'<br>';
}
else{
    echo"Not found".'<br>';
}
?>

<?php
if(str_contains($text,'php')!==false){
    echo"Found the text".'<br>';
}
else{ 
    echo"Not found".'<br>';
}
?>
<?php 
$text='I like apple';
//str_replace() is used in PHP to replace one string with another string.
$newText=str_replace('apple','orange',$text);
echo $newText;
$word='hello world , goodbye word';
$search=['hello','goodbye'];
$replace=['hi','seeyou'];
$result=str_replace($search,$replace,$word);
echo $result;
