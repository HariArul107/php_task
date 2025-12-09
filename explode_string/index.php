<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        /* Reset */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f0f2f5;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 50px 0;
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }

        form {
            background-color: #fff;
            padding: 30px 20px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
            gap: 15px;
            width: 100%;
            max-width: 400px;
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

        #result {
            margin-top: 30px;
            width: 100%;
            max-width: 400px;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
            overflow-x: auto;
        }

        /* Table Styling */
        #result table {
            width: 100%;
            border-collapse: collapse;
        }

        #result th,
        #result td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }

        #result th {
            background-color: #007bff;
            color: #fff;
            font-weight: bold;
        }

        #result tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        #result tr:hover {
            background-color: #f1f1f1;
        }

        @media (max-width: 500px) {

            form,
            #result {
                width: 90%;
            }
        }
    </style>
</head>
<body>
    <h1>word Splitter</h1>
    <form id="Form">
        <input type="text" name="string">
        <input type="text" name="char">
        <input type="submit" value="split">
    </form>
    <div id="result"></div>
    <script>
        document.getElementById("Form").addEventListener("submit", function(e) {
            e.preventDefault();
            const form = document.getElementById("Form");
            let formData = new FormData(form);
            fetch("stringprocess.php", {
                method: "POST",
                body: formData
            }).then(response => response.text()).
            then(data => {
                document.getElementById("result").innerHTML = data; // the data is in table form
            }).
            catch(error => {
                console.error("Error:", error);
            });
        });
    </script>
</body>
</html>