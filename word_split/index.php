<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Character Splitter</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #eef1f7;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        h1 {
            margin-top: 40px;
            color: #222;
            font-size: 28px;
        }

        /* Form */
        form#Form {
            margin-top: 20px;
            background: #fff;
            padding: 25px 35px;
            width: 30%;
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        label {
            font-weight: 600;
            color: #333;
            font-size: 14px;
        }

        input[type="text"],
        input[type="tel"] {
            padding: 10px 14px;
            border-radius: 6px;
            border: 1px solid #bbb;
            font-size: 15px;
            transition: 0.3s;
        }

        input[type="text"]:focus,
        input[type="tel"]:focus {
            border-color: #007bff;
            outline: none;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.4);
        }

        /* Button */
        input[type="submit"] {
            padding: 12px;
            border-radius: 6px;
            border: none;
            background: #007bff;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        input[type="submit"]:hover {
            background: #005fcc;
        }

        #result,
        table {
            margin-top: 20px;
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

        #result tr:nth-child(even) {
            background: #f7f7f7;
        }
    </style>
</head>

<body>

    <h1>Character Splitter</h1>

    <form id="Form">

        <div class="field">
            <label for="allchar">Enter your text</label>
            <input type="text" name="allchar" id="allchar" placeholder="Type your sentence">
        </div>

        <div class="field">
            <label for="replace">String to Replace</label>
            <input type="text" name="replace" id="replace" placeholder="string to replace">
        </div>

        <div class="field">
            <label for="newstr">New String</label>
            <input type="text" name="newstr" id="newstr" placeholder="new string">
        </div>

        <div class="field">
            <label for="idx">Index Position</label>
            <input type="tel" name="idx" id="idx" maxlength="2" placeholder="index (e.g., 3)">
        </div>

        <input type="submit" value="Split">

    </form>

    <div id="result"></div>

    <script>
        document.getElementById("Form").addEventListener("submit", function(e) {
            e.preventDefault();

            let formData = new FormData(this);

            fetch("wordprocess.php", {
                    method: "POST",
                    body: formData
                })
                .then(res => res.text())
                .then(output => {
                    document.getElementById("result").innerHTML = output;
                })
                .catch(err => console.error("Error:", err));
        });
    </script>

</body>

</html>