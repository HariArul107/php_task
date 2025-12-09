<?php
$fnameErr = $lnameErr = $emailErr = $phoneErr = $dobErr = $genderErr = $yopErr = $skillsErr = $addressErr = "";
$fname = $lname = $email = $phone = $dob = $gender = $yop = $skills = $address = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    function test_input($data)
    {
        if (is_array($data)) return $data;
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }
    // First Name
    if (!preg_match("/^[a-zA-Z-' ]*$/", $_POST['Fname'])) {
        $fnameErr = "Invalid characters";
    } else {
        $fnameErr = "";
        $fname = test_input($_POST['Fname']);
    }

    // Last Name
    if (!preg_match("/^[a-zA-Z-' ]*$/", $_POST['Lname'])) {
        $lnameErr = "Invalid characters";
    } else {
        $lnameErr = "";
        $lname = test_input($_POST['Lname']);
    }

    // Email
    if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        $emailErr = "Invalid email";
    } else {
        $emailErr = "";
        $email = test_input($_POST['email']);
    }

    // Phone
    if (!preg_match("/^[0-9]{10}$/", $_POST['phone'])) {
        $phoneErr = "Invalid phone";
    } else {
        $phoneErr = "";
        $phone = test_input($_POST['phone']);
    }

    // DOB
    if (empty($_POST['dob'])) {
        $dobErr = "Required";
    } else {
        $dobErr = "";
        $dob = test_input($_POST['dob']);
    }

    // Gender
    if (empty($_POST['gender'])) {
        $genderErr = "Required";
    } else {
        $genderErr = "";
        $gender = test_input($_POST['gender']);
    }

    // YOP
    if ($_POST['YOP'] == "disabled") {
        $yopErr = "Select year";
    } else {
        $yopErr = "";
        $yop = test_input($_POST['YOP']);
    }

    // Skills
    if (empty($_POST['skills'])) {
        $skillsErr = "Select at least one";
    } else {
        $skillsErr = "";
        $skills = $_POST['skills'];
    }

    // Address
    if (empty($_POST['address'])) {
        $addressErr = "Required";
    } else {
        $addressErr = "";
        $address = test_input($_POST['address']);
    }
    if (
        empty($fnameErr) &&
        empty($lnameErr) &&
        empty($emailErr) &&
        empty($phoneErr) &&
        empty($dobErr) &&
        empty($genderErr) &&
        empty($yopErr) &&
        empty($skillsErr) &&
        empty($addressErr)
    ) {
        session_start();
        $_SESSION['fname'] = $fname;
        $_SESSION['lname'] = $lname;
        $_SESSION['email'] = $email;
        $_SESSION['phone'] = $phone;
        $_SESSION['dob'] = $dob;
        $_SESSION['gender'] = $gender;
        $_SESSION['yop'] = $yop;
        $_SESSION['skills'] = $skills;
        $_SESSION['address'] = $address;
        header("Location: home.php");
        exit();
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <!-- <form method="post" action="index.php"> -->
    <div class="form-container">
        <form method="post" action="">
            <h2>Registration Form</h2>

            <label for="Fname">First Name:</label>
            <input type="text" id="Fname" name="Fname" value="<?php echo $fname; ?>" required>
            <span class="error"> <?php echo $fnameErr; ?></span>

            <label for="Lname">Last Name:</label>
            <input type="text" id="Lname" name="Lname" value="<?php echo $lname; ?>" required>
            <span class="error"><?php echo $lnameErr; ?></span>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?php echo $email; ?>" required>
            <span class="error"> <?php echo $emailErr; ?> </span>

            <label for="phone">Phone Number:</label>
            <input type="tel" id="phone" name="phone" maxlength="10" value="<?php echo $phone; ?>" required>
            <span class="error" id="phoneErr"> <?php echo $phoneErr; ?></span>
            <label for="dob">Date of Birth:</label>
            <input type="date" id="dob" name="dob" value="<?php echo $dob; ?>" required>
            <span class="error" id="dobErr"><?php echo $dobErr; ?></span>
            <label>Gender:</label>
            <div class="gender-box">
                <input type="radio" id="male" name="gender" value="male" <?php if ($gender == "male") echo "checked"; ?> required>
                Male
                <input type="radio" id="female" name="gender" value="female" <?php if ($gender == "female") echo "checked"; ?> required>
                Female
            </div>
            <label for="YOP">Year of Passing:</label>
            <select name="YOP" id="YOP">
                <option value="disabled">Select Year</option>
                <option value="2020" <?php if ($yop == "2020") echo "selected" ?>>2020</option>
                <option value="2021" <?php if ($yop == "2021") echo "selected" ?>>2021</option>
                <option value="2022" <?php if ($yop == "2022") echo "selected" ?>>2022</option>
                <option value="2023" <?php if ($yop == "2023") echo "selected" ?>>2023</option>
                <option value="2024" <?php if ($yop == "2024") echo "selected" ?>>2024</option>
            </select>
            <span class="error" id="yopErr"><?php echo $yopErr; ?></span>
            <label for="skills">Skills:</label>
            <div class="skills-box">
                <input type="checkbox" id="html" name="skills[]" value="HTML" <?php if (is_array($skills) && in_array("HTML", $skills)) echo "checked"; ?>> <!-- if skills is empty gives warning -->
                HTML
                <input type="checkbox" id="css" name="skills[]" value="CSS" <?php if (is_array($skills) && in_array("CSS", $skills)) echo "checked"; ?>>
                CSS
                <input type="checkbox" id="js" name="skills[]" value="JavaScript" <?php if (is_array($skills) && in_array("JavaScript", $skills)) echo "checked"; ?>>
                JavaScript
            </div>
            <span class="error" id="skillsErr"><?php echo $skillsErr; ?></span>

            <label for="address">Address:</label>
            <textarea id="address" name="address" required> <?php echo $address; ?> </textarea>

            <input type="submit" value="Submit">
        </form>
    </div>
</body>

</html>