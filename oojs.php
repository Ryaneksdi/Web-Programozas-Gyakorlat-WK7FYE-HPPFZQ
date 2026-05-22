<?php
    session_start();
    $user = isset($_SESSION["user"]) ? $_SESSION["user"] : null;
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>OOJS</title>

    <link rel="stylesheet" href="style.css">

    <style>

        .container {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            padding: 30px;
            justify-content: center;
        }

        .book-card {
            width: 250px;
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        .book-card h2 {
            margin-bottom: 10px;
            color: #2563eb;
        }

        .book-card p {
            margin: 8px 0;
        }

    </style>
</head>
<body>

<header>
    <h1>OOJS Tankönyv alkalmazás</h1>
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

<div class="container" id="container"></div>

<script>

    class Book {

        constructor(cim, targy) {

            this.cim = cim
            this.targy = targy
        }

        info() {

            return `
                Cím: ${this.cim}
                Tantárgy: ${this.targy}
            `
        }
    }

    class SchoolBook extends Book {

        constructor(cim, targy, evfolyam) {

            super(cim, targy)

            this.evfolyam = evfolyam
        }

        render() {

            const card = document.createElement("div")

            card.classList.add("book-card")

            card.innerHTML = `
                <h2>${this.cim}</h2>

                <p><strong>Tantárgy:</strong> ${this.targy}</p>

                <p><strong>Évfolyam:</strong> ${this.evfolyam}</p>
            `

            document
                .getElementById("container")
                .appendChild(card)
        }
    }

    class Book {

constructor(cim, targy, evfolyam) {

    this.cim = cim
    this.targy = targy
    this.evfolyam = evfolyam
}

render() {

    const card = document.createElement("div")

    card.classList.add("book-card")

    card.innerHTML = `
        <h2>${this.cim}</h2>

        <p><strong>Tantárgy:</strong> ${this.targy}</p>

        <p><strong>Évfolyam:</strong> ${this.evfolyam}</p>
    `

    document
        .getElementById("container")
        .appendChild(card)
}
}

async function loadBooks() {

const response = await fetch(
    "http://tankonyvrendeles.infora.hu/php/api.php"
)

const books = await response.json()

books.forEach(book => {

    const schoolBook = new Book(
        book.cim,
        book.targy,
        Math.floor(Math.random() * 4) + 9
    )

    schoolBook.render()
})
}

loadBooks()

</script>

</body>
</html>