
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration Form</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, sans-serif;
        }

        body{
            background:#f4f4f4;
            padding:30px;
        }

        .container{
            max-width:900px;
            background:#fff;
            margin:auto;
            padding:30px;
            border-radius:8px;
            box-shadow:0 0 10px rgba(0,0,0,0.1);
        }

        h2{
            margin-bottom:20px;
            color:#333;
        }

        .form-group{
            display:flex;
            align-items:center;
            margin-bottom:15px;
        }

        .form-group label{
            width:180px;
            font-weight:bold;
            font-size:14px;
        }

        .form-group input,
        .form-group select{
            flex:1;
            padding:8px;
            border:1px solid #ccc;
            border-radius:4px;
        }

        .row{
            display:flex;
            gap:20px;
        }

        .row .form-group{
            flex:1;
        }

        .upload-box{
            border:2px dashed #999;
            padding:20px;
            text-align:center;
            background:#fafafa;
            cursor:pointer;
        }

        .subject-section{
            margin-top:20px;
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:10px;
        }

        table th,
        table td{
            border:1px solid #ccc;
            padding:10px;
            text-align:left;
        }

        .btn{
            padding:10px 18px;
            border:none;
            border-radius:4px;
            cursor:pointer;
            font-weight:bold;
        }

        .btn-primary{
            background:#007bff;
            color:#fff;
        }

        .btn-success{
            background:#28a745;
            color:#fff;
        }

        .btn-danger{
            background:#dc3545;
            color:#fff;
        }

        .buttons{
            margin-top:20px;
        }

        .buttons button{
            margin-right:10px;
        }

    </style>
</head>
<body>

<div class="container">

    <h2>Personal Information</h2>

    <form action="" method="POST" enctype="multipart/form-data">

        <div class="form-group">
            <label>Registration No *</label>
            <input type="text" name="reg_no" required>
        </div>

        <div class="form-group">
            <label>Name </label>
            <input type="text" name="name" >
        </div>

        <div class="form-group">
            <label>College/Campus </label>
            <select name="college">
                <option>Select College</option>
                <option>ABC College</option>
                <option>XYZ Campus</option>
            </select>
        </div>

        <div class="form-group">
            <label>Program </label>
            <select name="program">
                <option>Select Program/Specialization</option>
                <option>BCA</option>
                <option>BIM</option>
                <option>CSIT</option>
            </select>
        </div>

        <div class="form-group">
            <label>Part </label>
            <select name="part">
                <option>Select Year/Semester</option>
                <option>1st Semester</option>
                <option>2nd Semester</option>
                <option>3rd Semester</option>
            </select>
        </div>

        <div class="row">
            <div class="form-group">
                <label>Date of Birth (BS)</label>
                <input type="date" name="dob_bs">
            </div>

            <div class="form-group">
                <label>Date of Birth (AD)</label>
                <input type="date" name="dob_ad">
            </div>
        </div>

        <div class="row">
            <div class="form-group">
                <label>Gender </label>
                <select name="gender">
                    <option>Female</option>
                    <option>Male</option>
                    <option>Other</option>
                </select>
            </div>

            <div class="form-group">
                <label>Ethnicity </label>
                <select name="ethnicity">
                    <option>N/A</option>
                    <option>Brahmin</option>
                    <option>Chhetri</option>
                    <option>Janajati</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label>Father Name</label>
            <input type="text" name="father_name">
        </div>

        <h2>Documents</h2>

        <div class="form-group">
            <label>Photo </label>

            <div class="upload-box">
                <input type="file" name="photo">
            </div>
        </div>

        <div class="form-group">
            <label>Bank Voucher</label>

            <div class="upload-box">
                <input type="file" name="voucher">
            </div>
        </div>

        <div class="subject-section">

            <h2>Subjects</h2>

            <div class="form-group">
                <label>Exam Type </label>

                <div>
                    <input type="radio" name="exam_type" value="Regular"> Regular
                    <input type="radio" name="exam_type" value="Partial"> Partial
                </div>
            </div>

            <table>
                <tr>
                    <th>S.No.</th>
                    <th>Subject</th>
                    <th>Action</th>
                </tr>

                <tr>
                    <td>1</td>
                    <td>
                        <select name="subject[]">
                            <option>Select Subject</option>
                            <option>Mathematics</option>
                            <option>Programming</option>
                            <option>Database</option>
                        </select>
                    </td>

                    <td>
                        <button type="button" class="btn btn-primary">
                            Add Subject
                        </button>
                    </td>
                </tr>
            </table>

        </div>

        <div class="buttons">
            <button type="submit" class="btn btn-success">
                Save Changes
            </button>

            <button type="reset" class="btn btn-danger">
                Cancel
            </button>
        </div>

    </form>

</div>

</body>
</html>

<?php
//$host = "localhost";
//$user = "root";
//$password = "";
//$database = "students";

//$conn = mysqli_connect($host, $user, $password, $database);
$conn = new mysqli("localhost", "root", "", "scripting");


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
//if(isset($_POST['submit']))
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $reg_no = $_POST['reg_no'];
    $name = trim($_POST['name']);
    $college = trim($_POST['college']);
    $program = $_POST['program'];
    $part = $_POST['part'];
    $dob_bs = $_POST['dob_bs'];
    $dob_ad = $_POST['dob_ad'];
    $gender = $_POST['gender'];
    $ethnicity = $_POST['ethnicity'];
    $father_name = $_POST['father_name'];
    $exam_type = $_POST['exam_type'];
    $subject = $_POST['subject'];


    $photo = $_FILES['photo']['name'];
    $photo_tmp = $_FILES['photo']['tmp_name'];

    move_uploaded_file($photo_tmp, "uploads/" . $photo);

   
    $voucher = $_FILES['voucher']['name'];
    $voucher_tmp = $_FILES['voucher']['tmp_name'];

    move_uploaded_file($voucher_tmp, "uploads/" . $voucher);

    
    $sql = "INSERT INTO students
    (reg_no, name, college, program, part_name, dob_bs, dob_ad,
    gender, ethnicity, father_name, photo, voucher, exam_type, subject_name)

    VALUES

    ('$reg_no','$name','$college','$program','$part','$dob_bs','$dob_ad',
    '$gender','$ethnicity','$father_name','$photo','$voucher','$exam_type','$subject')";

    $result = mysqli_query($conn, $sql);

    if($result){
        echo "Data Inserted Successfully";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
