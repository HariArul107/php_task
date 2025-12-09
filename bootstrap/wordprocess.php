<?php
$str1 = $_POST['allchar'];
$low = strtolower($str1);
$up = strtoupper($str1);

if (!empty($_POST['replace'])) {
    if (!empty($_POST['newstr'])) {
        $replace = $_POST['replace'];
        $newval = $_POST['newstr'];
        $newString = str_replace($replace, $newval, $str1);
    } else {
        $replace = "invaid";
        $newval = "invalid";
        $newString = "invalid";
    }
} else {
    $replace = "invaid";
    $newval = "invalid";
    $newString = "invalid";
}
if (strlen($str1) > $_POST['idx'] && 0 <=  $_POST['idx']) {
    $idx = $_POST['idx'];
    $idxval = $str1[$idx];
} else {
    $idxval = "INVALID INDEX";
}

$letter1 = "";
$letter2 = "";
$number = "";
$special = "";
$reversed = strrev($str1);
$reversedlen = strlen($reversed);
for ($i = 0; $i < strlen($str1); $i++) {
    $ch = $str1[$i];
    if ($ch >= 'A' && $ch <= 'Z') {   // use in - build function or check $ch >= 'A' && $ch <= 'Z') || ($ch >= 'a' && $ch <= 'z')
        $letter1 = $letter1 . $ch;
    } elseif ($ch >= 'a' && $ch <= 'z') {
        $letter2 = $letter2 . $ch;
    } else if (ctype_digit($ch)) { // '0' <= $ch && '9' >= $ch
        $number = $number . $ch;
    } else {
        $special = $special . $ch;
    }
}
$letterlen1 = strlen($letter1);
$letterlen2 = strlen($letter2);
$numberlen = strlen($number);
$speciallen = strlen($special);
// echo "{$letter} => {$letterlen} <br>";
// echo "{$number} => {$numberlen} <br>";
// echo "{$special} => {$speciallen} <br>";
echo   "<table>
        <tr>
            <td>Categories</td>
            <td>Value</td>
            <td>Length</td>
        </tr>
        <tr>
            <td>CAPITAL LETTER</td>
            <td>{$letter1}</td>
            <td>{$letterlen1}</td>
        </tr>
        <tr>
            <td>SMALL LETTER</td>
            <td>{$letter2}</td>
            <td>{$letterlen2}</td>
        </tr>
        <tr>
            <td>NUMBER</td>
            <td>{$number}</td>
            <td>{$numberlen}</td>
        </tr>
        <tr>
            <td>SPECIALCHARACTER</td>
            <td>{$special}</td>
            <td>{$speciallen}</td>
        </tr>
        <tr>
            <td>REVERSED</td>
            <td>{$reversed}</td>
            <td>{$reversedlen}</td>
        </tr>
        <tr>
            <td>REPLACE</td>
            <td>{$newString}</td>
            <td>{$reversedlen}</td>
        </tr>
        <tr>
            <td>TOUPPER</td>
            <td>{$up}</td>
            <td>{$reversedlen}</td>
        </tr>
        <tr>
            <td>TOLOWER</td>
            <td>{$low}</td>
            <td>{$reversedlen}</td>
        </tr>
        <tr>
            <td>INDEX</td>
            <td>{$idxval}</td>
            <td>1</td>
        </tr>

    </table> "
?>