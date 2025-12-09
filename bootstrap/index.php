<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style>
        body {
            background-color: #0cb9abff;
        }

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

        #result tr:nth-child(even) {
            background: #f7f7f7;
        }

        h1 {
            text-align: center;
            font-size: 32px;
            font-weight: 700;
            color: #000000ff;
            margin-top: 20px;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
    </style>
</head>
<body>
    <h1>word splitter </h1>
    <form class="row g-3 m-2" id="Form">
        <div class="col-md-3">
            <label for="allchar" class="form-label">Enter your text</label>
            <input type="text" name="allchar" class="form-control" id="allchar">
        </div>
        <div class="col-1 d-flex align-items-end justify-content-center">
            <button type="submit" class="btn btn-primary text-center">Split</button>
        </div>
        <div class="col-md-2">
            <label for="index" class="form-label">index position</label>
            <input type="number" name="idx" class="form-control" id="index">
        </div>
        <div class="col-1 d-flex align-items-end justify-content-center">
            <button class="btn btn-primary text-center">get</button>
        </div>
        <div class="row g-3">
            <div class="col-md-3">
                <label for="replace" class="form-label">String to replace</label>
                <input type="text" name="replace" class="form-control" id="replace">
            </div>
            <div class="col-md-3">
                <label for="newstr" class="form-label">new String</label>
                <input type="text" name="newstr" class="form-control" id="newstr">
            </div>
            <div class="col-1 d-flex align-items-end justify-content-center mt-4">
                <button id="btn1" class="my-btn btn btn-primary text-center">Replace</button>
            </div>
        </div>
        <div id="result"></div>
    </form>
    <script>
    //    function getchar() {
    //         let orignal = document.getElementById("allchar").value;
    //         let index = document.getElementById("index").value;
    //         let val = orignal[index];
    //         document.getElementById("res3").innerHTML = `<p> index char Value: ${val} </p>`
    //     }

    //     function replace() {
    //         let orignal = document.getElementById("allchar").value;
    //         let replace = document.getElementById("replace").value;
    //         let newr = document.getElementById("newstr").value;
    //         let res = orignal.split(replace).join(newr);
    //         document.getElementById("res2").innerHTML = `<p> Replaced Value: ${res} </p>`;
    //     }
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