<?php
session_start();

if($_SESSION["tipo"] != "admin"){
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Administrador</title>

    <style>
        body {
            margin: 0;
            font-family: Arial;
        }

        header {
            background-color: red;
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

<header>header admin</header>

<aside>menu admin</aside>

<main>AREA DO ADMIN</main>

</body>
</html>