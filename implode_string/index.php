<?php
$str1 = $str2 = $char = "";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        label {
            font-size: 14px;
            font-weight: 600;
            color: #333;
            margin-bottom: -5px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
            padding: 50px 20px;
            gap: 50px;
        }

        #fulldiv {
            display: flex;
            gap: 40px;
            /* space between both forms */
            flex-wrap: wrap;
            /* responsive on small screens */
            justify-content: center;
        }

        .section-box {
            background-color: #fff;
            width: 380px;
            padding: 30px 25px;
            border-radius: 14px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .section-box h1 {
            text-align: center;
            color: #333;
            margin-bottom: 10px;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        input[type="text"] {
            padding: 12px 15px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 16px;
            transition: 0.3s;
        }

        input[type="text"]:focus {
            border-color: #007bff;
            outline: none;
        }

        input[type="submit"] {
            padding: 12px;
            background-color: #007bff;
            border: none;
            color: #fff;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }

        input[type="submit"]:hover {
            background-color: #0056b3;
        }

        /* --- Result / Table Styling --- */
        #result,
        table {
            margin-top: 20px;
            width: 100%;
            border-collapse: collapse;
        }

        table {
            background: #fff;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            overflow: hidden;
        }

        table tr:first-child {
            background: #007bff;
            color: #fff;
            font-weight: bold;
        }

        table td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
        }
    </style>
</head>

<body>
    <div id="section1" class="section-box">
        <h1>Word Join</h1>

        <form method="post" action="">
            <label>First Word</label>
            <input type="text" name="join_string1"
                value="<?php echo isset($_POST['join_string1']) ? $_POST['join_string1'] : ''; ?>"
                placeholder="Enter first word">

            <label>Second Word</label>
            <input type="text" name="join_string2"
                value="<?php echo isset($_POST['join_string2']) ? $_POST['join_string2'] : ''; ?>"
                placeholder="Enter second word">

            <label>Join Symbol</label>
            <input type="text" name="join_char"
                value="<?php echo isset($_POST['join_char']) ? $_POST['join_char'] : ''; ?>"
                placeholder="Enter symbol to join">

            <input type="submit" name="join_submit" value="Join Words">
        </form>

        <?php
        if (!empty($_POST["join_submit"])) {

            $word1 = $_POST['join_string1'];
            $word2 = $_POST['join_string2'];
            $symbol = $_POST['join_char'];

            $arr = [$word1, $word2];
            $joinedResult = implode($symbol, $arr);

            echo "<div id='result'><p>$joinedResult</p></div>";
        }
        ?>
    </div>
    <div id="section2" class="section-box">
        <h1>Word Splitter</h1>

        <form method="post" action="">

            <label>Enter String</label>
            <input type="text" name="split_string"
                value="<?php echo isset($_POST['split_string']) ? $_POST['split_string'] : ''; ?>"
                placeholder="Enter the text to split">

            <label>Split Symbol</label>
            <input type="text" name="split_char"
                value="<?php echo isset($_POST['split_char']) ? $_POST['split_char'] : ''; ?>"
                placeholder="Symbol to split">

            <input type="submit" name="split_submit" value="Split Word">
        </form>

        <?php
        if (!empty($_POST["split_submit"])) {

            $string = $_POST['split_string'];
            $char = $_POST['split_char'];

            if (
                preg_match("/^[a-zA-Z!@#$%^&*(),.?\":{}|<>_\-\/\\\[\];'`~+= ]*$/", $string)
                &&
                preg_match("/^[^a-zA-Z0-9]+$/", $char)
            ) {

                $splitArray = explode($char, $string);

                echo "<table>
                    <tr>
                        <td><b>Index</b></td>
                        <td><b>Value</b></td>
                    </tr>";

                foreach ($splitArray as $i => $value) {
                    echo "<tr>
                        <td>$i</td>
                        <td>$value</td>
                      </tr>";
                }

                echo "</table>";
            } else {
                echo "<p style='color:red; text-align:center;'>Invalid Input</p>";
            }
        }
        ?>
    </div>


</body>

</html>