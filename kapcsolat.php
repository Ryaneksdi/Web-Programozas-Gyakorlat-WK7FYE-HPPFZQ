<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Kapcsolat</title>
    <link rel="stylesheet" href="style.css">
    <script>
        function validateClient() {
            const uzenet = document.getElementById("uzenet").value;
            if(uzenet.length < 10) {
                alert("Az üzenetnek legalább 10 karakternek kell lennie!");
                return false;
            }
            return true;
        }
    </script>
</head>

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
<body>
    <main>
        <section class="card">
            <h2>Írj nekünk!</h2>
            <form action="kapcsolat_feldolgoz.php" method="POST" onsubmit="return validateClient()">
                <input type="email" name="email" placeholder="Email címed" required style="width:100%; margin-bottom:10px; padding:10px;">
                <textarea id="uzenet" name="uzenet" placeholder="Üzenet..." style="width:100%; height:150px; padding:10px;"></textarea>
                <button type="submit" style="margin-top:10px;">Küldés</button>
            </form>
        </section>
    </main>
</body>
</html>