<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <style>
        body{
            margin: 0;
            font-family: Arial;
        }

        header{
            background: #444;
            color: white;
            padding: 20px;
        }

        .login{
            margin-top: 10px;
        }

        main{
            text-align: center;
            margin-top: 120px;
        }

        input{
            padding: 5px;
        }
    </style>
</head>
<body>

<header>

    <h2>HEADER LOGIN</h2>

    <div class="login">
        <form action="login.php" method="post">

            E-mail:
            <input type="email" name="email">

            Senha:
            <input type="password" name="senha">

            <input type="submit" value="Entrar">

        </form>
    </div>

</header>

<main>

    <h1>ÁREA INICIAL</h1>

</main>

</body>
</html>