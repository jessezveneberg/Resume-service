<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Створення резюме</title>
    <link rel="stylesheet" href="style.css"> <!-- Підключення стилю -->
</head>
<body>

    <div class="container">
        <h1>Створення резюме</h1>

        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Підключення до бази даних
            $conn = new mysqli('localhost', 'root', '', 'resume_service');

            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            // Отримуємо дані з форми
            $first_name = $_POST['first_name'];
            $last_name = $_POST['last_name'];
            $email = $_POST['email'];
            $phone = $_POST['phone'];
            $address = $_POST['address'];
            $education = $_POST['education'];
            $experience = $_POST['experience'];
            $skills = $_POST['skills'];

            // Вставка даних в базу
            $sql = "INSERT INTO resumes (first_name, last_name, email, phone, address, education, experience, skills)
                    VALUES ('$first_name', '$last_name', '$email', '$phone', '$address', '$education', '$experience', '$skills')";

            if ($conn->query($sql) === TRUE) {
                echo "<p>Резюме успішно збережено!</p>";
            } else {
                echo "Помилка: " . $conn->error;
            }

            $conn->close();
        }
        ?>

        <form action="" method="POST">
            <label for="first_name">Ім'я:</label>
            <input type="text" id="first_name" name="first_name" required><br>

            <label for="last_name">Прізвище:</label>
            <input type="text" id="last_name" name="last_name" required><br>

            <label for="email">Електронна пошта:</label>
            <input type="email" id="email" name="email" required><br>

            <label for="phone">Телефон:</label>
            <input type="text" id="phone" name="phone" required><br>

            <label for="address">Адреса:</label>
            <textarea id="address" name="address" rows="4" required></textarea><br>

            <label for="education">Освіта:</label>
            <textarea id="education" name="education" rows="4" required></textarea><br>

            <label for="experience">Досвід роботи:</label>
            <textarea id="experience" name="experience" rows="4" required></textarea><br>

            <label for="skills">Навички:</label>
            <textarea id="skills" name="skills" rows="4" required></textarea><br>

            <button type="submit">Зберегти резюме</button>
        </form>

        <a href="view_resumes.php">Переглянути всі збережені резюме</a>
    </div>

</body>
</html>
