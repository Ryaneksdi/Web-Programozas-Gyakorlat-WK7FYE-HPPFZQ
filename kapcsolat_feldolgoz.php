<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $uzenet = $_POST["uzenet"];

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($uzenet) < 10) {
        die("Hiba: Érvénytelen adatok!");
    }
    
    // Ha minden oké, mehet az adatbázisba (INSERT INTO...)
    echo "Üzenet sikeresen elküldve!";
}
?>