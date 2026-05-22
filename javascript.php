<?php
session_start();
$user = isset($_SESSION["user"]) ? $_SESSION["user"] : null;
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>JavaScript CRUD</title>

    <link rel="stylesheet" href="style.css">

    <style>

        .crud-container {
            max-width: 1100px;
            margin: auto;
            padding: 30px;
        }

        .form-group {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        input {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            flex: 1;
        }

        button {
            padding: 10px 18px;
            border: none;
            border-radius: 8px;
            background: #2563eb;
            color: white;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 14px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #0f172a;
            color: white;
        }

        .delete-btn {
            background: #dc2626;
        }

        .delete-btn:hover {
            background: #b91c1c;
        }

        .edit-btn {
            background: #16a34a;
        }

        .edit-btn:hover {
            background: #15803d;
        }

    </style>
</head>
<body>

<header>
    <h1>JavaScript CRUD</h1>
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

<div class="crud-container">

    <div class="form-group">

        <input type="text" id="cim" placeholder="Tankönyv címe">

        <input type="text" id="targy" placeholder="Tantárgy">

        <button onclick="addBook()">
            Hozzáadás
        </button>

    </div>

    <table>

        <thead>
            <tr>
                <th>Azonosító</th>
                <th>Cím</th>
                <th>Tantárgy</th>
                <th>Műveletek</th>
            </tr>
        </thead>

        <tbody id="tableBody"></tbody>

    </table>

</div>

<script>

    const API_URL =
        "http://tankonyvrendeles.infora.hu/php/api.php"
    
    let editId = null
    
    async function loadBooks() {
    
        const response = await fetch(API_URL)
    
        const books = await response.json()
    
        const tbody =
            document.getElementById("tableBody")
    
        tbody.innerHTML = ""
    
        books.forEach(book => {
    
            tbody.innerHTML += `
                <tr>
    
                    <td>${book.az}</td>
    
                    <td>${book.cim}</td>
    
                    <td>${book.targy}</td>
    
                    <td>
    
                        <button
                            class="edit-btn"
                            onclick="editBook(${book.az}, '${book.cim}', '${book.targy}')"
                        >
                            Szerkesztés
                        </button>
    
                        <button
                            class="delete-btn"
                            onclick="deleteBook(${book.az})"
                        >
                            Törlés
                        </button>
    
                    </td>
    
                </tr>
            `
        })
    }
    
    async function addBook() {
    
       const cim = document.getElementById("cim").value;
        const targy = document.getElementById("targy").value;

        if (cim === "" || targy === "") {
            alert("Minden mezőt tölts ki!");
            return;
        }

    
        const details = new URLSearchParams();
        details.append('cim', cim);
        details.append('targy', targy);

        let method = "POST";
    
        if (editId !== null) {
            method = "PUT";
            details.append('az', editId);
        }

        await fetch(API_URL, {
            method: method,
            body: details
        }
    );

        document.getElementById("cim").value = "";
        document.getElementById("targy").value = "";
        editId = null;
    
        document.querySelector("button[onclick='addBook()']").innerText = "Hozzáadás";

        loadBooks();
    }
    
    async function deleteBook(id) {
    
        await fetch(`${API_URL}?az=${id}`, {
            method: "DELETE"
        })
    
        loadBooks()
    }
    
    function editBook(id, cim, targy) {
    
        document.getElementById("cim").value = cim
        document.getElementById("targy").value = targy
    
        editId = id
    }
    
    loadBooks()
    
</script>

</body>
</html>