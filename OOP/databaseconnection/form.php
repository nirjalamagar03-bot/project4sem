
<!DOCTYPE html>
<html>
<head>
    <title>Registration Form</title>
</head>
<body>
    <?php

$name = $address = $gender = $country = $msg = "";
$nameErr = $addressErr = $genderErr = $countryErr = $msgErr = $acceptErr = "";

if (isset($_POST['submit'])) {

    // Name Validation
    if (empty($_POST['name'])) {
        $nameErr = "Name is required";
    } else {
        $name = trim($_POST['name']);
        if (!preg_match("/^[a-zA-Z ]+$/", $name)) {
            $nameErr = "Only letters and spaces are allowed";
        }
    }

    // Address Validation
    if (empty($_POST['address'])) {
        $addressErr = "Address is required";
    } else {
        $address = trim($_POST['address']);
    }

    // Gender Validation
    if (!isset($_POST['gender'])) {
        $genderErr = "Select your gender";
    } else {
        $gender = $_POST['gender'];
    }

    // Country Validation
    if (empty($_POST['country'])) {
        $countryErr = "Select your country";
    } else {
        $country = $_POST['country'];
    }

    // Message Validation
    if (empty($_POST['msg'])) {
        $msgErr = "Message is required";
    } else {
        $msg = trim($_POST['msg']);
    }

    // Checkbox Validation
    
    if (isset($_POST['acceptance'])) {
    $acceptance = 1;
} else {
    $acceptance = 0;
    $acceptErr = "Accept terms and conditions";
}

    // Success
    if ($nameErr == "" && $addressErr == "" && $genderErr == "" &&
        $countryErr == "" && $msgErr == "" && $acceptErr == "") {

        echo "<h3> Successful!</h3>";
    }
}
//$name=$_POST['name'];
//$address=$_POST['address'];
//$gender=$_POST['gender'];
//$country=$_POST['country'];
//$msg=$_POST['msg'];
//$acceptance=$_POST['acceptance'];
$con=mysqli_connect('localhost','root','','form');
$query="INSERT INTO registration(name,address,gender,country,message,accept_terms)VALUES('$name','$address','$gender','$country','$msg','$acceptance')";
$conn = mysqli_query($con,$query);
if ($conn) {
    echo "Data inserted successfully";
} else {
    echo "Error: " . mysqli_error($con);
}


?>

<form action="#" method="post">

    <label for="name">Name:</label>
    <input type="text" id="name" name="name" placeholder="Enter your name">
    <br><br>

    <label for="address">Address:</label>
    <input type="text" id="address" name="address">
    <br><br>

    <label>Gender:</label>
    <input type="radio" name="gender" value="Female"> Female
    <input type="radio" name="gender" value="Male"> Male
    <input type="radio" name="gender" value="Other"> Other
    <br><br>

    <label for="country">Country:</label>
    <select id="country" name="country">
        <option value="nepal">Nepal</option>
        <option value="us">USA</option>
    </select>
    <br><br>

    <label for="msg">Message:</label><br>
    <textarea id="msg" name="msg" rows="3" cols="50"></textarea>
    <br><br>

<input type="checkbox" id="acceptance" name="acceptance" value="1">
    <label for="acceptance">I accept the terms and conditions</label>
    <br><br>

    <button type="submit" name="submit" value="Register">Register</button>
    <button type="reset" >Clear</button>

</form>

</body>
</html>