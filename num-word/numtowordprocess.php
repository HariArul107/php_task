<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    function helper($num, $ones, $tens)
    {
        $word = '';

        if ($num >= 100) {
            $word .= $ones[(int)($num / 100)] . ' hundred ';
            $num = $num % 100;
        }

        if ($num >= 20) {
            $word .= $tens[(int)($num / 10)] . ' ';
            $num = $num % 10;
        }

        if ($num > 0) {
            $word .= $ones[$num] . ' ';
        }

        return $word;
    }

    function numberToWords($num)
    {
        $ones = [
            '',
            'one',
            'two',
            'three',
            'four',
            'five',
            'six',
            'seven',
            'eight',
            'nine',
            'ten',
            'eleven',
            'twelve',
            'thirteen',
            'fourteen',
            'fifteen',
            'sixteen',
            'seventeen',
            'eighteen',
            'nineteen'
        ];

        $tens = ['', '', 'twenty', 'thirty', 'forty', 'fifty', 'sixty', 'seventy', 'eighty', 'ninety'];

        if ($num == 0) return "zero";

        $result = '';

        // billions
        if ($num >= 1000000000) {
            $result .= helper(intval($num / 1000000000), $ones, $tens) . "billion ";
            $num %= 1000000000;
        }

        // crore
        if ($num >= 10000000) {
            $result .= helper(intval($num / 10000000), $ones, $tens) . "crore ";
            $num %= 10000000;
        }

        // million
        if ($num >= 1000000) {
            $result .= helper(intval($num / 1000000), $ones, $tens) . "million ";
            $num %= 1000000;
        }

        // lakh
        if ($num >= 100000) {
            $result .= helper(intval($num / 100000), $ones, $tens) . "lakh ";
            $num %= 100000;
        }

        // thousand
        if ($num >= 1000) {
            $result .= helper(intval($num / 1000), $ones, $tens) . "thousand ";
            $num %= 1000;
        }

        // last part (below 1000)
        if ($num > 0) {
            $result .= helper($num, $ones, $tens);
        }

        $result = trim($result);

        // check last two digits
        $lastTwo = $num % 100;
        if ($lastTwo % 10 == 0 && $lastTwo != 0) {
            $result .= " only";
        }

        return $result;
    }

    $number = intval($_POST['number']);
    echo "<p>" . numberToWords($number) . "</p>";
}
