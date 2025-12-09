<?php
$str1 = $_POST['string'];
$char = $_POST['char'];
if (
    preg_match("/^[a-zA-Z!@#$%^&*(),.?\":{}|<>_\-\/\\\[\];'`~+= ]*$/", $str1)
    &&
    preg_match("/^[^a-zA-Z0-9]+$/", $char)
) {
    $finalarr = explode($char, $str1);
    echo "<table>
                <tr>
                    <td>index</td>
                    <td> value </td>
                </tr>";
    for ($i = 0; $i < count($finalarr); $i++) {
        echo "<tr>
                <td> {$i} </td>
                <td> {$finalarr[$i]} </td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "ERROR";
}
