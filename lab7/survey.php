<?php
date_default_timezone_set('Europe/Kyiv');

// Обработка AJAX-запроса
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $q1 = htmlspecialchars($_POST['q1']);
    $q2 = htmlspecialchars($_POST['q2']);
    $q3 = htmlspecialchars($_POST['q3']);

    $time = date("d.m.Y H:i:s");
    $file = date("Y-m-d_H-i-s") . ".txt";

    if (!is_dir('survey')) {
        mkdir('survey');
    }

    $text = "Час: $time\nІм'я: $name\nEmail: $email\n1. Жанр: $q1\n2. Платформа: $q2\n3. Улюблена гра/трек: $q3\n";
    file_put_contents("survey/$file", $text);

    // Отдаем только текст ответа для AJAX и завершаем скрипт
    echo "Збережено! Час: $time";
    exit;
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Анкета (AJAX)</title>
    <style>
        body {
            background-color: #0d0d12;
            color: #e4e4e7;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
            box-sizing: border-box;
        }
        .card {
            background: #16161e;
            border: 1px solid #2e2e3e;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.7);
            border-radius: 12px;
            padding: 35px;
            max-width: 440px;
            width: 100%;
        }
        h2 {
            margin-top: 0;
            color: #a855f7;
            letter-spacing: 1px;
            text-transform: uppercase;
            font-size: 20px;
            text-align: center;
        }
        .field {
            margin-bottom: 18px;
        }
        label.title {
            display: block;
            margin-bottom: 6px;
            font-size: 14px;
            color: #a1a1aa;
        }
        input[type="text"],
        input[type="email"],
        select {
            width: 100%;
            padding: 10px 12px;
            background: #1f1f2b;
            border: 1px solid #3f3f46;
            border-radius: 6px;
            color: #fff;
            font-size: 15px;
            box-sizing: border-box;
            outline: none;
        }
        input[type="text"]:focus,
        input[type="email"]:focus,
        select:focus {
            border-color: #a855f7;
        }
        .radio-group {
            display: flex;
            gap: 15px;
            padding-top: 4px;
        }
        .radio-group label {
            cursor: pointer;
            font-size: 15px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        input[type="radio"] {
            accent-color: #a855f7;
        }
        button {
            width: 100%;
            background: linear-gradient(135deg, #7e22ce, #9333ea);
            color: #fff;
            border: none;
            padding: 12px;
            font-size: 15px;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.2s;
            margin-top: 10px;
        }
        button:hover {
            background: linear-gradient(135deg, #9333ea, #a855f7);
            box-shadow: 0 0 15px rgba(168, 85, 247, 0.4);
        }
        #response-box {
            display: none;
            margin-bottom: 20px;
            padding: 12px 15px;
            background: rgba(34, 197, 94, 0.15);
            border-left: 4px solid #22c55e;
            border-radius: 6px;
            color: #4ade80;
            font-weight: bold;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="card">
        <h2>Опитування: Ігри та музика</h2>

        <div id="response-box"></div>

        <form id="surveyForm">
            <div class="field">
                <label class="title">Ім'я:</label>
                <input type="text" name="name" required>
            </div>

            <div class="field">
                <label class="title">Email:</label>
                <input type="email" name="email" required>
            </div>

            <div class="field">
                <label class="title">1. Улюблений жанр ігор:</label>
                <select name="q1">
                    <option>Екшн / Шутери</option>
                    <option>RPG</option>
                    <option>Гонки</option>
                </select>
            </div>

            <div class="field">
                <label class="title">2. Платформа:</label>
                <div class="radio-group">
                    <label><input type="radio" name="q2" value="ПК" checked> ПК</label>
                    <label><input type="radio" name="q2" value="Консоль"> Консоль</label>
                    <label><input type="radio" name="q2" value="Телефон"> Телефон</label>
                </div>
            </div>

            <div class="field">
                <label class="title">3. Улюблена гра або трек:</label>
                <input type="text" name="q3" required>
            </div>

            <button type="submit">Надіслати</button>
        </form>
    </div>

    <script>
        document.getElementById("surveyForm").addEventListener("submit", function(e) {
            e.preventDefault(); // Зупиняємо стандартне перезавантаження сторінки

            var formData = new FormData(this);
            var xhttp = new XMLHttpRequest();

            xhttp.onreadystatechange = function() {
                if (this.readyState == 4 && this.status == 200) {
                    var box = document.getElementById("response-box");
                    box.style.display = "block";
                    box.innerText = this.responseText;
                    document.getElementById("surveyForm").reset(); // Очищаємо поля форми
                }
            };

            xhttp.open("POST", "survey.php", true);
            xhttp.send(formData);
        });
    </script>
</body>
</html>