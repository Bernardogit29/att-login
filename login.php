<?php

session_start();

require_once __DIR__ . "/credenciais.php";

$email = $_POST["email"];
$senha = $_POST["senha"];

foreach ($usuarios as $u) {

    if ($u["email"] == $email && $u["senha"] == $senha) {

        $_SESSION["tipo"] = $u["tipo"];

        if ($u["tipo"] == "usuario") {
            header("Location: usuario.php");
        }

        if ($u["tipo"] == "moderador") {
            header("Location: moderador.php");
        }

        if ($u["tipo"] == "admin") {
            header("Location: admin.php");
        }

        exit();
    }
}

echo "Login inválido!";
