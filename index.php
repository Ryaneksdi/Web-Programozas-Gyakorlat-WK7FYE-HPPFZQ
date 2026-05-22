<?php

session_start();

$user =
    isset($_SESSION["user"])
    ? $_SESSION["user"]
    : null;

?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tankönyvrendelés</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h1>Web programozás-1 Gyakorlat Házi feladat</h1>

        <p class="subtitle">
            Tankönyvrendelés kezelő rendszer
        </p>
    </header>
    <nav>
<a href="kapcsolat.php">
    Kapcsolat
</a>

<?php if($user): ?>

    <a href="uzenetek.php">
        Üzenetek
    </a>

<?php endif; ?>

<?php if($user): ?>

    
<a href="javascript.php">
    JavaScript CRUD
</a>

<a href="fetchapi.php">
    Fetch API
</a>


<a href="oojs.php">
    OOJS
</a>


    <span
        style="
            color:white;
            font-weight:bold;
            margin-right:15px;
        "
    >
        Üdv,
        <?php echo htmlspecialchars($user); ?>!
    </span>

    <a href="logout.php">
        Kilépés
    </a>

<?php else: ?>

    <a href="login.php">
        Belépés
    </a>

    <a href="register.php">
        Regisztráció
    </a>

<?php endif; ?>

</nav>

    <main>
        <section class="card">
         <h2>Bemutatkozó videók</h2>
            <div style="display: flex; gap: 20px; flex-wrap: wrap; justify-content: center;">
                <video width="320" height="240" controls>
                    <source src="video/sajat_video.mp4" type="video/mp4">
                   A böngésződ nem támogatja a videót.
             </video>
             <iframe width="320" height="240" src="https://www.youtube.com/embed/dQw4w9WgXcQ" frameborder="0" allowfullscreen></iframe>
            </div>
        </section>

        <br>

     <section class="card">
            <h2>Hol találsz meg minket?</h2>
          <div style="width: 100%; overflow: hidden; border-radius: 8px;">
             <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2726.344498701047!2d19.666950315606!3d46.896371379143!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4743da10bb567991%3A0x400c4290c1e1160!2sKecskem%C3%A9t!5e0!3m2!1shu!2shu!4v1620000000000!5m2!1shu!2shu" 
                   width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </section>

    </main>

    <footer>
        <p>
            Készítők: Varga Dominik WK7FYE & Fodor István Sándor (HPPFZQ)
        </p>
    </footer>

    <script>

        async function logout() {
        
            await fetch(
                "http://tankonyvrendeles.infora.hu/logout.php"
            )
        
            localStorage.removeItem(
                "loggedInUser"
            )
        
            alert("Sikeres kijelentkezés!")
        
            window.location.href = "login.html"
        }
        
        </script>

</body>
</html>