<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Перегляд резюме</title>
    <style>
        /* Загальні стилі */
body {
    font-family: Arial, sans-serif;
    background-color: #f4f7fa;
    color: #333;
    margin: 0;
    padding: 0;
}

/* Контейнер для всіх елементів */
.container {
    width: 80%;
    margin: 0 auto;
    padding: 20px;
}

/* Заголовки */
h1 {
    text-align: center;
    color: #2c3e50;
}

/* Стилізація для кожного резюме */
div {
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    padding: 20px;
    margin-bottom: 20px;
}

h2 {
    color: #2980b9;
    font-size: 1.5em;
}

p {
    font-size: 1.1em;
    margin: 5px 0;
}

hr {
    border: 0;
    height: 1px;
    background: #ddd;
    margin: 20px 0;
}

/* Кнопка перегляду */
a {
    display: block;
    text-align: center;
    margin-top: 20px;
    font-size: 1.2em;
    color: #3498db;
    text-decoration: none;
}

a:hover {
    text-decoration: underline;
}

/* Адаптивність для мобільних пристроїв */
@media (max-width: 768px) {
    .container {
        width: 90%;
    }

    h2 {
        font-size: 1.2em;
    }

    p {
        font-size: 1em;
    }
}

        </style>
</head>
<body>

    <div class="container">
        <h1>Перегляд резюме</h1>

        <?php
        // Підключення до бази даних
        $conn = new mysqli('localhost', 'root', '', 'resume_service');

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        $sql = "SELECT * FROM resumes";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<div>";
                echo "<h2>" . $row["first_name"] . " " . $row["last_name"] . "</h2>";
                echo "<p>Email: " . $row["email"] . "</p>";
                echo "<p>Телефон: " . $row["phone"] . "</p>";
                echo "<p>Адреса: " . $row["address"] . "</p>";
                echo "<p>Освіта: " . $row["education"] . "</p>";
                echo "<p>Досвід роботи: " . $row["experience"] . "</p>";
                echo "<p>Навички: " . $row["skills"] . "</p>";
                echo "</div><hr>";
            }
        } else {
            echo "<p>Немає збережених резюме.</p>";
        }

        $conn->close();
        ?>

        <a href="index.php">Повернутися на головну</a>
    </div>

</body>
</html>
