<?php

error_reporting(E_ALL);

ini_set('display_errors', 1);

session_start();


include "php/config.php";

$message = "";

if(isset($_POST["login"])) {

    $username = $_POST["username"];
    $password = $_POST["password"];

    $stmt = $conn->prepare(
        "SELECT * FROM users WHERE username=?"
    );

    $stmt->bind_param("s", $username);

    $stmt->execute();

    $result = $stmt->get_result();

    $user = $result->fetch_assoc();

    if(
        $user &&
        password_verify($password, $user["password"])
    ) {

        $_SESSION["user"] = $username;

        header("Location: index.php");

        exit();

    } else {

        $message = "Hibás felhasználónév vagy jelszó!";
    }
}
?>

<!DOCTYPE html>
<html lang="hu">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Belépés</title>

    <link rel="stylesheet" href="style.css">

    <style>

        .container {

            max-width: 400px;

            margin: 80px auto;

            background: white;

            padding: 30px;

            border-radius: 15px;

            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        input {

            width: 100%;

            padding: 12px;

            margin-bottom: 15px;

            border-radius: 8px;

            border: 1px solid #ccc;
        }

        button {

            width: 100%;

            padding: 12px;

            border: none;

            border-radius: 8px;

            background: #2563eb;

            color: white;

            cursor: pointer;
        }

        .message {

            margin-bottom: 15px;

            color: red;

            text-align: center;
        }

    </style>

</head>
<body>

<header>
    <h1>Belépés</h1>
</header>

<div style="padding: 15px;">

    <a
        href="index.php"
        style="
            background: #2563eb;
            color: white;
            padding: 10px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
        "
    >
        ← Vissza a főoldalra
    </a>

</div>

<div class="container">

    <?php if($message != ""): ?>

        <div class="message">

            <?php echo $message; ?>

        </div>

    <?php endif; ?>

    <form method="POST">

        <input
            type="text"
            name="username"
            placeholder="Felhasználónév"
            required
        >

        <input
            type="password"
            name="password"
            placeholder="Jelszó"
            required
        >

        <button type="submit" name="login">

            Belépés

        </button>

    </form>

    <p style="text-align:center; margin-top:15px;">

        <a href="register.php">

            Regisztráció

        </a>

    </p>

</div>

</body>
</html>