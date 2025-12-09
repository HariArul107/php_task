<?php
session_start();

$fname = $_SESSION['fname'];
$lname = $_SESSION['lname'];
$email = $_SESSION['email'];
$phone = $_SESSION['phone'];
$dob = $_SESSION['dob'];
$gender = $_SESSION['gender'];
$yop = $_SESSION['yop'];
$skills = $_SESSION['skills'];
$address = $_SESSION['address'];

$output = "<h2>Your Input:</h2>";
$output .= "<p><strong>Name:</strong> $fname $lname</p>";
$output .= "<p><strong>Email:</strong> $email</p>";
$output .= "<p><strong>Phone:</strong> $phone</p>";
$output .= "<p><strong>DOB:</strong> $dob</p>";
$output .= "<p><strong>Gender:</strong> $gender</p>";
$output .= "<p><strong>Year of Passing:</strong> $yop</p>";
$output .= "<p><strong>Skills:</strong></p><ul>";

foreach ($skills as $skill) {
    $output .= "<li>$skill</li>";
}
$output .= "</ul>";
$output .= "<p><strong>Address:</strong> $address</p>";

?>
<!DOCTYPE html>
<html>

<head>
    <title>User Details</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f6ff;
            padding: 40px;
        }

        .result {
            width: 60%;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #2b4eff;
            margin-bottom: 20px;
        }

        p {
            font-size: 18px;
            margin: 10px 0;
            color: #333;
        }

        strong {
            color: #444;
        }

        ul {
            margin-top: 5px;
            padding-left: 25px;
        }

        ul li {
            font-size: 17px;
            margin-bottom: 5px;
            color: #555;
        }
    </style>
</head>

<body>
    <div class="result">
        <?php echo $output; ?>
    </div>
</body>

</html>