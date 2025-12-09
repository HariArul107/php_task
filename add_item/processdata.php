<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "test";
$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
$book = $_POST['book'];
$details = $_POST['details'];

$sql = "INSERT INTO itemadd (book, details) VALUES ('$book', '$details')";
if (mysqli_query($conn, $sql)) {
    $status =  "Data stored successfully!";
}
$sql = "SELECT * FROM itemadd";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        if ($row['book'] == $book) {
            echo "<tr>";
            echo "<td>" . $row['book'] . "</td>";
            echo "<td>" . $row['details'] . "</td>";
            echo "</tr>";
        }
    }
} else {
    echo "No data found!";
}
