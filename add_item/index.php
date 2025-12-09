<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form method="post" id="registrationForm">
        <input type="text" name="book">
        <input type="text" name="details">
        <input type="submit" value="add item">
    </form>
    <table>
        <tr>
            <td>book</td>
            <td>details</td>
        </tr>
    </table>
    <script>
        document.getElementById("registrationForm").addEventListener("submit", function(e) {
            e.preventDefault();
            const form = document.getElementById("registrationForm");
            let table = document.querySelector("table");
            let formData = new FormData(form);
            console.log(formData);
            fetch("processdata.php", {
                method: "POST",
                body: formData
            }).then(response => response.text()).
            then(data => {
                table.innerHTML += data;
            })
        });
    </script>
</body>

</html>