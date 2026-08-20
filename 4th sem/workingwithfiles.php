<?php
//basic function of files
//$readfile=fopen("filename","r");
//$writefile=fopen("filename","w");
//appendfile=fopen("filename","a");
//if($readfile)
    //fclose($readfile);
?>
<?php
$fruits=["Apple","banana"];
//content array to string format 
$content=implode("\n",$fruits);//implode function is used to join the array element 
// with a new line character and creating  reabale list format in the file
//write 
file_put_contents("fruits.txt",$content);
echo "file is created";
?>
<?php
//checking file existance
$fileName="fruits.txt";
if(file_exists($fileName)){
    echo"the file name is exist";
    $content=file_get_contents($fileName);
    echo $content;

} else{
    echo"file not found ",$fileName;
}
?>
<?php
$path="../4th sem/fruits.txt";
if(is_file($path)){
    echo"file is\n";

}if(is_dir($path)){
    echo"it's diretory\n";
}
if(file_exists($path)){
    echo"path not found";
}
if(file_exists($path)){
    $size=filesize($path);
    echo"the size M".$size."bytes";
    $modified=filemtime($path);
    echo"the modified",date("Y-m-d H:i:s", $modified)."<br>";
}
    if($size==0)
{
    echo"file is empty";
}
?>