<?php

session_start();

include __DIR__ . "/php/config.php";

if(!isset($_SESSION["user"])) {

    header("Location: login.php");

    exit();
}

$sql = "
    SELECT *
    FROM messages
    ORDER BY datum DESC
";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="hu">
<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Üzenetek</title>

<link rel="stylesheet" href="style.css">

<style>

.container {

    max-width: 1100px;

    margin: 40px auto;

    background: white;

    padding: 30px;

    border-radius: 12px;
}

table {

    width: 100%;

    border-collapse: collapse;
}

th,
td {

    border: 1px solid #ccc;

    padding: 12px;

    text-align: left;
}

th {

    background: #2563eb;

    color: white;
}

</style>

</head>
<body>

<header>

    <h1>Üzenetek</h1>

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

    <table>

        <thead>

            <tr>

                <th>Név</th>

                <th>Email</th>

                <th>Üzenet</th>

                <th>Dátum</th>

            </tr>

        </thead>

        <tbody>

            <?php while($row = $result->fetch_assoc()): ?>

                <tr>

                    <td>

                        <?php

                        echo htmlspecialchars(
                            $row["nev"]
                            ?: "Vendég"
                        );

                        ?>

                    </td>

                    <td>

                        <?php
                        echo htmlspecialchars(
                            $row["email"]
                        );
                        ?>

                    </td>

                    <td>

                        <?php
                        echo nl2br(
                            htmlspecialchars(
                                $row["uzenet"]
                            )
                        );
                        ?>

                    </td>

                    <td>

                        <?php
                        echo $row["datum"];
                        ?>

                    </td>

                </tr>

            <?php endwhile; ?>

        </tbody>

    </table>

</div>

</body>
</html>