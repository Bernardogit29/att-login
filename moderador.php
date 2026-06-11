<?php
session_start();

if($_SESSION["tipo"] != "moderador"){
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Moderador</title>

    <style>
        body {
            margin: 0;
            font-family: Arial;
        }

        header {
            background-color: blue;
            color: white;
            padding: 20px;
            text-align: center;
            font-size: 25px;
        }

        aside {
            background-color: #eee;
            width: 200px;
            height: 100vh;
            padding: 20px;
            position: fixed;
            left: 0;
            top: 70px;
            font-size: 22px;
        }

        main {
            margin-left: 240px;
            margin-top: 100px;
            text-align: center;
            font-size: 35px;
        }
    </style>
</head>
<body>

<header>header moderador</header>

<aside>menu moderador</aside>

<main>AREA DO MODERADOR</main>

</body>
</html>