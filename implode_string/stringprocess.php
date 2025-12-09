<?php
$str1 = $_POST['string1'];
$str2 = $_POST['string2'];
$char = $_POST['char'];
if (
    preg_match("/^[a-zA-Z]*$/", $str1)
    &&
    preg_match("/^[a-zA-Z]*$/", $str2)
    &&
    preg_match("/^[^a-zA-Z0-9]+$/", $char)
) {
    $arr1 = [$str1, $str2];
    $result = implode($char, $arr1);
    echo "<div id='result'> <p> {$result} </p> </div>";
} else {
    echo "ERROR";
}
