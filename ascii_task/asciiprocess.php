<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $response = [];
    if (!empty($_POST['name']) && preg_match("/^[a-zA-Z-' ]*$/", $_POST['name'])) {
        $response['status'] = "success";
        $name = $_POST['name'];
        $ascii_values = [];
        $response['ascii'] = "<table border='1'><tr><th>Character</th><th>ASCII Value</th><th>HexaDecimal value </th></tr>";
        for ($i = 0; $i < strlen($name); $i++) {
            $ascii_values[] = ord($name[$i]);
            $response['ascii'] .= "<tr><td>" . $name[$i] . "</td><td>" . ord($name[$i]) . " </td><td>" . dechex(ord($name[$i])) . "</td></tr>";
        }
        $response['ascii'] .= "</table>";
        $response['ascii'] .= "<p>";
        for ($i = 0; $i < count($ascii_values); $i++) {
            $response['ascii'] .= $ascii_values[$i];
        }
        $response['ascii'] .= "</p>";
    } else {
        $response['status'] = "error";
        $response['error'] = "Please enter a valid name containing only letters and spaces.";
    }
    header('Content-Type: application/json');
    echo json_encode($response); // Send the response as JSON
}
