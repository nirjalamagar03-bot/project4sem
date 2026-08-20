<?php
/*
action attribute in form tag : location to process form data
method attribute in form tag
name attribute in form control tags : pass as an index of $_POST,$_GET array
array to access form data: $_REQUEST,$_POST,$_GET
*/

$err = [];
$message = "";

// Form validation tracking variables to persist states across reloads
$reg_no = $name = $college = $program = $part = $dob_bs = $dob_ad = "";
$gender = $ethnicity = $father_name = $province = $district = $local_body = $ward = $tole_name = "";

// Define standard datasets on the backend server
$provinceToDistricts = [
    "Koshi" => ["Morang", "Sunsari", "Jhapa"],
    "Madhesh" => ["Dhanusha", "Parsa", "Sarlahi"],
    "Bagmati" => ["Kathmandu", "Lalitpur", "Chitwan"],
    "Gandaki" => ["Syangja", "Kaski", "Tanahun"],
    "Lumbini" => ["Rupandehi", "Banke", "Palpa"],
    "Karnali" => ["Surkhet", "Salyan", "Jumla"],
    "Sudurpashchim" => ["Kailali", "Kanchanpur", "Doti"]
];

$districtToLocalBodies = [
    "Morang" => ["Biratnagar Mahanagarpalika", "Belbari Municipality"],
    "Sunsari" => ["Itahari Sub-Mahanagarpalika", "Dharan Sub-Mahanagarpalika"],
    "Jhapa" => ["Bhadrapur Municipality", "Birtamod Municipality"],
    "Dhanusha" => ["Janakpurdham Mahanagarpalika", "Ksbireshwarnath Municipality"],
    "Parsa" => ["Birgunj Mahanagarpalika", "Pokhariya Municipality"],
    "Sarlahi" => ["Malangwa Municipality", "Lalbandi Municipality"],
    "Kathmandu" => ["Kathmandu Mahanagarpalika", "Kirtipur Municipality"],
    "Lalitpur" => ["Lalitpur Mahanagarpalika", "Mahalaxmi Municipality"],
    "Chitwan" => ["Bharatpur Mahanagarpalika", "Ratnanagar Municipality"],
    "Syangja" => ["Waling Municipality", "Putalibazar Municipality", "Galyang Municipality"],
    "Kaski" => ["Pokhara Mahanagarpalika", "Annapurna Gaunpalika"],
    "Tanahun" => ["Vyas Municipality", "Shuklagandaki Municipality"],
    "Rupandehi" => ["Butwal Sub-Mahanagarpalika", "Siddharthanagar Municipality"],
    "Banke" => ["Nepalgunj Sub-Mahanagarpalika", "Kohalpur Municipality"],
    "Palpa" => ["Tansen Municipality", "Rampur Municipality"],
    "Surkhet" => ["Birendranagar Municipality", "Gurbhakot Municipality"],
    "Salyan" => ["Sharada Municipality", "Bagchaur Municipality"],
    "Jumla" => ["Chandannath Municipality", "Tatopani Gaunpalika"],
    "Kailali" => ["Dhangadhi Sub-Mahanagarpalika", "Tikapur Municipality"],
    "Kanchanpur" => ["Bhimdatta Municipality", "Bedkot Municipality"],
    "Doti" => ["Dipayal Silgadhi Municipality", "Purbichauki Gaunpalika"]
];

// Read input if form is interacting or submitting
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Retain inputs regardless of whether it's a structural reload or final save submit
    $reg_no = trim($_POST['reg_no'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $college = $_POST['college'] ?? '';
    $program = $_POST['program'] ?? '';
    $part = $_POST['part'] ?? '';
    $dob_bs = $_POST['dob_bs'] ?? '';
    $dob_ad = $_POST['dob_ad'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $ethnicity = $_POST['ethnicity'] ?? '';
    $father_name = trim($_POST['father_name'] ?? '');
    
    $province = $_POST['province'] ?? '';
    $district = $_POST['district'] ?? '';
    $local_body = $_POST['local_body'] ?? '';
    $ward = trim($_POST['ward'] ?? '');
    $tole_name = trim($_POST['tole_name'] ?? '');

    // Reset validation errors if user changes the high-level address structures mid-way
    if (isset($_POST['is_reloading']) && $_POST['is_reloading'] == '1') {
        // Clear children choices when parent elements change
        if (isset($_POST['reload_trigger']) && $_POST['reload_trigger'] == 'province') {
            $district = "";
            $local_body = "";
        }
        if (isset($_POST['reload_trigger']) && $_POST['reload_trigger'] == 'district') {
            $local_body = "";
        }
    } else {
        // --- PROCEED WITH FINAL ACADEMIC SAVE VALIDATION ---
        
        if (empty($name)) {
            $err['name'] = "Enter name";
        } elseif (!preg_match("/^[A-Z][a-z]+(\s[A-Z][a-z]+)*$/", $name)) {
            $err['name'] = "Enter valid capitalized name";
        }

        if (empty($reg_no)) { $err['reg_no'] = "Enter registration number"; }
        if (empty($college)) { $err['college'] = "Select your college"; }
        if (empty($program)) { $err['program'] = "Select your academic program"; }
        if (empty($part)) { $err['part'] = "Select your semester"; }
        if (empty($dob_bs)) { $err['dob_bs'] = "Enter date of birth (BS)"; }
        if (empty($dob_ad)) { $err['dob_ad'] = "Enter date of birth (AD)"; }
        if (empty($gender)) { $err['gender'] = "Select your gender"; }
        if (empty($ethnicity)) { $err['ethnicity'] = "Select your ethnicity group"; }
        if (empty($father_name)) { $err['father_name'] = "Enter father's name"; }
        if (empty($province)) { $err['province'] = "Select province"; }
        if (empty($district)) { $err['district'] = "Select district"; }
        if (empty($local_body)) { $err['local_body'] = "Select municipality / gaunpalika"; }
        if (empty($ward)) { $err['ward'] = "Enter ward number"; }
        if (empty($tole_name)) { $err['tole_name'] = "Enter village or tole name"; }

        // Process dynamic subjects fields safely passed via arrays
        $subjects_array = $_POST['subject'] ?? [];
        $filtered_subjects = array_filter($subjects_array);
        $subject_string = implode(", ", $filtered_subjects);
        if (empty($filtered_subjects)) {
            $err['subject'] = "Select at least one subject course";
        }

        // Save records only if completely free of errors
        if (count($err) == 0) {
            if (!is_dir('uploads')) {
                mkdir('uploads', 0777, true);
            }

            $photo = (!empty($_FILES['photo']['name'])) ? time() . '_' . basename($_FILES['photo']['name']) : "None";
            $voucher = (!empty($_FILES['voucher']['name'])) ? time() . '_' . basename($_FILES['voucher']['name']) : "None";

            if ($photo !== "None") move_uploaded_file($_FILES['photo']['tmp_name'], "uploads/" . $photo);
            if ($voucher !== "None") move_uploaded_file($_FILES['voucher']['tmp_name'], "uploads/" . $voucher);

            $exam_type = $_POST['exam_type'] ?? 'Regular';
            $timestamp = date("Y-m-d H:i:s");
            
            $log_entry = "--- Form Log [{$timestamp}] ---\n" .
                         "Reg No: {$reg_no} | Name: {$name}\n" .
                         "Address: {$tole_name}-{$ward}, {$local_body}, {$district}, {$province}\n" .
                         "Subjects: {$subject_string} | Exam: {$exam_type}\n" .
                         "------------------------------------------------\n\n";

            file_put_contents("submissions.txt", $log_entry, FILE_APPEND);
            $message = "<div class='success-banner'>Data Successfully Inserted into submissions.txt</div>";
            
            // Clear fields on success
            $reg_no = $name = $college = $program = $part = $dob_bs = $dob_ad = "";
            $gender = $ethnicity = $father_name = $province = $district = $local_body = $ward = $tole_name = "";
        }
    }
}

// Prepare subject arrays count to maintain table state across sequential reloads
$current_subjects = $_POST['subject'] ?? [""];
if (isset($_POST['action_add_subject'])) {
    $current_subjects[] = "";
}
?>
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
        .container{ max-width:1150px;
         background:#fff; 
         margin:auto; 
         padding:30px; 
         border-radius:8px;
          box-shadow:0 0 10px rgba(0,0,0,0.1);
           }
        h2{ margin: 25px 0 15px 0;
         color:#333;
          border-bottom: 2px solid #f4f4f4;
           padding-bottom: 5px; }
        h2:first-of-type { margin-top: 0; }
        .form-group{
         display:flex; 
        align-items:center; 
        margin-bottom:15px; 
        }
        .form-group label{ width:180px; 
        font-weight:bold; 
        font-size:14px;
         }
        .form-group input, .form-group select{ padding:8px; 
        border:1px solid #ccc; 
        border-radius:4px;
         }
        .form-group input[
        type="text"
        ], 
        .form-group select {
         flex:1;
          }
        .row{ 
        display:flex; 
        gap:20px;
         }
        .row .form-group{ 
        flex:1;
         }
        .address-inline-row { 
        display: flex; 
        gap: 12px;
         margin-bottom: 15px;
          align-items: flex-start;
           }
        .address-inline-row label { width: 130px;
         font-weight: bold; 
         font-size: 14px; 
         margin-top: 25px; 
         }
        .address-field { 
        display: flex;
         flex-direction: column; 
         flex: 1;
          }
        .address-field span { 
            font-size: 11px; 
            color: #555; 
            margin-bottom: 4px;
             font-weight: bold;
             }
        .upload-box{
             border:2px dashed #999;
         padding:10px; 
        text-align:center;
         background:#fafafa;
         flex: 1;
         }
        table{
             width:100%;
         border-collapse:collapse;
         margin-top:10px;
         }
        table th, table td{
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
        .buttons button { 
        margin-right:10px;
         }
        .err-msg { 
        color: #dc3545;
         font-size: 12px; 
         font-weight: bold; 
         margin-left: 10px;
          }
        .address-field .err-msg {
         margin-left: 0; 
        margin-top: 4px; 
        }
        .success-banner { 
        background: #d4edda; 
        color: #155724; 
        padding: 15px; 
        border-radius: 4px; 
        margin-bottom: 20px; 
        font-weight: bold; 
        }
    </style>
</head>
<body>

<div class="container">
    <?php echo $message; ?>

    <form id="regForm" action="" method="POST" enctype="multipart/form-data" novalidate>
        
        <input type="hidden" name="is_reloading" id="is_reloading" value="0">
        <input type="hidden" name="reload_trigger" id="reload_trigger" value="">

        <h2>Personal Information</h2>
        
        <div class="form-group">
            <label>Registration No *</label>
            <input type="text" name="reg_no" value="<?php echo htmlspecialchars($reg_no); ?>">
            <?php echo isset($err['reg_no']) ? "<span class='err-msg'>".$err['reg_no']."</span>" : ''; ?>
        </div>

        <div class="form-group">
            <label>Name </label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>">
            <?php echo isset($err['name']) ? "<span class='err-msg'>".$err['name']."</span>" : ''; ?>
        </div>

        <div class="form-group">
            <label>College/Campus </label>
            <select name="college">
                <option value="">Select College</option>
                <option value="ABC College" <?php if($college == "ABC College") echo "selected"; ?>>ABC College</option>
                <option value="XYZ Campus" <?php if($college == "XYZ Campus") echo "selected"; ?>>XYZ Campus</option>
            </select>
            <?php echo isset($err['college']) ? "<span class='err-msg'>".$err['college']."</span>" : ''; ?>
        </div>

        <div class="form-group">
            <label>Program </label>
            <select name="program">
                <option value="">Select Program</option>
                <option value="BCA" <?php if($program == "BCA") echo "selected"; ?>>BCA</option>
                <option value="BIM" <?php if($program == "BIM") echo "selected"; ?>>BIM</option>
                <option value="CSIT" <?php if($program == "CSIT") echo "selected"; ?>>CSIT</option>
            </select>
            <?php echo isset($err['program']) ? "<span class='err-msg'>".$err['program']."</span>" : ''; ?>
        </div>

        <div class="form-group">
            <label>Part </label>
            <select name="part">
                <option value="">Select Year/Semester</option>
                <option value="1st Semester" <?php if($part == "1st Semester") echo "selected"; ?>>1st Semester</option>
                <option value="2nd Semester" <?php if($part == "2nd Semester") echo "selected"; ?>>2nd Semester</option>
                <option value="3rd Semester" <?php if($part == "3rd Semester") echo "selected"; ?>>3rd Semester</option>
            </select>
            <?php echo isset($err['part']) ? "<span class='err-msg'>".$err['part']."</span>" : ''; ?>
        </div>

        <div class="row">
            <div class="form-group">
                <label>Date of Birth (BS)</label>
                <input type="date" name="dob_bs" value="<?php echo htmlspecialchars($dob_bs); ?>">
                <?php echo isset($err['dob_bs']) ? "<span class='err-msg'>".$err['dob_bs']."</span>" : ''; ?>
            </div>
            <div class="form-group">
                <label>Date of Birth (AD)</label>
                <input type="date" name="dob_ad" value="<?php echo htmlspecialchars($dob_ad); ?>">
                <?php echo isset($err['dob_ad']) ? "<span class='err-msg'>".$err['dob_ad']."</span>" : ''; ?>
            </div>
        </div>

        <div class="row">
            <div class="form-group">
                <label>Gender </label>
                <select name="gender">
                    <option value="">Select Gender</option>
                    <option value="Female" <?php if($gender == "Female") echo "selected"; ?>>Female</option>
                    <option value="Male" <?php if($gender == "Male") echo "selected"; ?>>Male</option>
                    <option value="Other" <?php if($gender == "Other") echo "selected"; ?>>Other</option>
                </select>
                <?php echo isset($err['gender']) ? "<span class='err-msg'>".$err['gender']."</span>" : ''; ?>
            </div>
            <div class="form-group">
                <label>Ethnicity </label>
                <select name="ethnicity">
                    <option value="">Select Ethnicity</option>
                    <option value="N/A" <?php if($ethnicity == "N/A") echo "selected"; ?>>N/A</option>
                    <option value="Brahmin" <?php if($ethnicity == "Brahmin") echo "selected"; ?>>Brahmin</option>
                    <option value="Chhetri" <?php if($ethnicity == "Chhetri") echo "selected"; ?>>Chhetri</option>
                    <option value="Janajati" <?php if($ethnicity == "Janajati") echo "selected"; ?>>Janajati</option>
                </select>
                <?php echo isset($err['ethnicity']) ? "<span class='err-msg'>".$err['ethnicity']."</span>" : ''; ?>
            </div>
        </div>

        <div class="form-group">
            <label>Father Name</label>
            <input type="text" name="father_name" value="<?php echo htmlspecialchars($father_name); ?>">
            <?php echo isset($err['father_name']) ? "<span class='err-msg'>".$err['father_name']."</span>" : ''; ?>
        </div>

        <h2>Address</h2>
        <div class="address-inline-row">
            <label>Address Details</label>
            
            <div class="address-field">
                <span>Province</span>
                <select name="province" onchange="document.getElementById('is_reloading').value='1'; document.getElementById('reload_trigger').value='province'; this.form.submit();">
                    <option value="">Select Province</option>
                    <?php foreach (array_keys($provinceToDistricts) as $p): ?>
                        <option value="<?php echo $p; ?>" <?php if($province == $p) echo "selected"; ?>><?php echo $p; ?> Province</option>
                    <?php endforeach; ?>
                </select>
                <?php echo isset($err['province']) ? "<span class='err-msg'>".$err['province']."</span>" : ''; ?>
            </div>

            <div class="address-field">
                <span>District</span>
                <select name="district" onchange="document.getElementById('is_reloading').value='1'; document.getElementById('reload_trigger').value='district'; this.form.submit();">
                    <option value="">Select District</option>
                    <?php 
                    if (!empty($province) && isset($provinceToDistricts[$province])) {
                        foreach ($provinceToDistricts[$province] as $d) {
                            $selected = ($district == $d) ? "selected" : "";
                            echo "<option value='$d' $selected>$d</option>";
                        }
                    }
                    ?>
                </select>
                <?php echo isset($err['district']) ? "<span class='err-msg'>".$err['district']."</span>" : ''; ?>
            </div>

            <div class="address-field">
                <span>Municipality / Gaunpalika</span>
                <select name="local_body">
                    <option value="">Select Local Body</option>
                    <?php 
                    if (!empty($district) && isset($districtToLocalBodies[$district])) {
                        foreach ($districtToLocalBodies[$district] as $lb) {
                            $selected = ($local_body == $lb) ? "selected" : "";
                            echo "<option value='$lb' $selected>$lb</option>";
                        }
                    }
                    ?>
                </select>
                <?php echo isset($err['local_body']) ? "<span class='err-msg'>".$err['local_body']."</span>" : ''; ?>
            </div>

            <div class="address-field" style="flex: 0 0 90px;">
                <span>Ward No.</span>
                <input type="number" name="ward" min="1" max="99" value="<?php echo htmlspecialchars($ward); ?>">
                <?php echo isset($err['ward']) ? "<span class='err-msg'>".$err['ward']."</span>" : ''; ?>
            </div>

            <div class="address-field">
                <span>Village / Tole / Place</span>
                <input type="text" name="tole_name" value="<?php echo htmlspecialchars($tole_name); ?>">
                <?php echo isset($err['tole_name']) ? "<span class='err-msg'>".$err['tole_name']."</span>" : ''; ?>
            </div>
        </div>

        <h2>Documents</h2>
        <div class="form-group">
            <label>Photo </label>
            <div class="upload-box"><input type="file" name="photo"></div>
        </div>
        <div class="form-group">
            <label>Bank Voucher</label>
            <div class="upload-box"><input type="file" name="voucher"></div>
        </div>

        <div class="subject-section">
            <h2>Subjects</h2>
            <table id="subjectTable">
                <thead>
                    <tr>
                        <th>S.No.</th>
                        <th>Subject</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($current_subjects as $index => $sub_val): ?>
                    <tr>
                        <td><?php echo ($index + 1); ?></td>
                        <td>
                            <select name="subject[]">
                                <option value="">Select Subject</option>
                                <option value="Mathematics" <?php if($sub_val == "Mathematics") echo "selected"; ?>>Mathematics</option>
                                <option value="Programming" <?php if($sub_val == "Programming") echo "selected"; ?>>Programming</option>
                                <option value="Database" <?php if($sub_val == "Database") echo "selected"; ?>>Database</option>
                            </select>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <div style="margin-top: 10px;">
                <button type="submit" name="action_add_subject" class="btn btn-primary" vformnovalidate>Add Subject Row</button>
            </div>
            <?php echo isset($err['subject']) ? "<p class='err-msg' style='margin-top:5px; margin-left:0;'>".$err['subject']."</p>" : ''; ?>
        </div>

        <div class="buttons">
            <button type="submit" class="btn btn-success">Save Changes</button>
            <button type="reset" class="btn btn-danger" onclick="window.location.href=window.location.href;">Cancel</button>
        </div>
    </form>
</div>

</body>
</html>
