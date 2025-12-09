 <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $dob = $_POST['dob'];
        $birthDate = new DateTime($dob);
        $today = new DateTime();
        $age = $today->diff($birthDate);

        if ($birthDate > $today) {
            echo "<div class='error'><h1>{$dob}</h1> Error: Date of birth cannot be in the future!</div>";
        } else {
            $age = $today->diff($birthDate);
            echo "<div class='result'><h1>{$dob}</h1> Your Age is: {$age->y} Years, {$age->m} Months, {$age->d} Days.</div>";
        }
    }
    ?>