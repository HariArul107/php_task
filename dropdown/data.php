<?php
// data.php

$countries = [
    1 => 'India',
    2 => 'USA'
];

$states = [
    1 => [1 => 'Maharashtra', 2 => 'Karnataka'],
    2 => [3 => 'California', 4 => 'Texas']
];

$cities = [
    1 => [1 => 'Mumbai', 2 => 'Pune'],
    2 => [3 => 'Bangalore', 4 => 'Mysore'],
    3 => [5 => 'Los Angeles', 6 => 'San Francisco'],
    4 => [7 => 'Houston', 8 => 'Dallas']
];

// Handle AJAX requests
if(isset($_GET['country_id'])) {
    $country_id = (int)$_GET['country_id'];
    $result = isset($states[$country_id]) ? $states[$country_id] : [];
    foreach($result as $id => $name) {
        echo "<option value='$id'>$name</option>";
    }
    exit;
}

if(isset($_GET['state_id'])) {
    $state_id = (int)$_GET['state_id'];
    $result = isset($cities[$state_id]) ? $cities[$state_id] : [];
    foreach($result as $id => $name) {
        echo "<option value='$id'>$name</option>";
    }
    exit;
}
?>

