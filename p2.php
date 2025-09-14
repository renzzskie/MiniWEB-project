<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <h1 id="tes">Hello World!</h1>
    <button id="btn">Click Gweh</button>
    <button id="btn-mrh">Click mrh</button>
    <button id="btn-ijo">Click ijo</button>
    <button id="btn-bru">Click bru</button>



    <div id="bg" style="background-color:lightblue;">
        <p>Background</p>
    </div>
    <script>

        document.addEventListener("keyup", (e) => {
            console.log("Key Presed: ", e.key);
        });

        setInterval(() => {
        let name = "Rendyzzzzzzz";
        const tes = document.getElementById('tes')
        tes.textContent = "Heloo " + name + "!";
        tes.style.backgroundColor = "black";
        tes.style.color = "white";
        }, 3000);

        document.getElementById("btn").addEventListener("click", function() {
            alert("WHERE ARE YOU GOING?");
        });

        document.getElementById("btn-mrh").addEventListener("mouseover", function() {
            document.getElementById("bg").style.backgroundColor = "red";
        });
        document.getElementById("btn-mrh").addEventListener("mouseout", function() {
            document.getElementById("bg").style.backgroundColor = "lightblue";
        });
        document.getElementById("btn-ijo").addEventListener("mouseover", function() {
            document.getElementById("bg").style.backgroundColor = "green";
        });
        document.getElementById("btn-ijo").addEventListener("mouseout", function() {
            document.getElementById("bg").style.backgroundColor = "lightblue";
        });
        document.getElementById("btn-bru").addEventListener("mouseover", function() {
            document.getElementById("bg").style.backgroundColor = "blue";
        });
        document.getElementById("btn-bru").addEventListener("mouseout", function() {
            document.getElementById("bg").style.backgroundColor = "lightblue";
        });

    </script>

</body>
</html>