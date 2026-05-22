<?php

error_reporting(E_ALL);

ini_set('display_errors', 1);

session_start();


include "php/config.php";

$message = "";

if(isset($_POST["register"])) {

    $username = trim($_POST["username"]);

    $password = trim($_POST["password"]);

    if($username == "" || $password == "") {

        $message = "Minden mezőt tölts ki!";

    } else {

        $check = $conn->prepare(
            "SELECT * FROM users WHERE username=?"
        );

        $check->bind_param("s", $username);

        $check->execute();

        $result = $check->get_result();

        if($result->num_rows > 0) {

            $message =
                "Ez a felhasználónév már létezik!";

        } else {

            $hashedPassword =
                password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

            $stmt = $conn->prepare(
                "INSERT INTO users(username, password)
                 VALUES (?, ?)"
            );

            $stmt->bind_param(
                "ss",
                $username,
                $hashedPassword
            );

            if($stmt->execute()) {

                $message =
                    "Sikeres regisztráció!";

            } else {

                $message =
                    "Hiba történt regisztrációkor!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="hu">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Regisztráció</title>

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

            background: #16a34a;

            color: white;

            cursor: pointer;
        }

        .message {

            margin-bottom: 15px;

            color: green;

            text-align: center;
        }

    </style>

</head>
<body>

<header>
    <h1>Regisztráció</h1>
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

        <button type="submit" name="register">

            Regisztráció

        </button>

    </form>

    <p style="text-align:center; margin-top:15px;">

        <a href="login.php">

            Belépés

        </a>

    </p>

</div>

</body>
</html>