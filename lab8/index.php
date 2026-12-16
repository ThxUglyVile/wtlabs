<?php
// 1. Запит до REST API ВНТУ
$url = "http://lab.vntu.org/api-server/lab8.php?user=student&pass=p@ssw0rd";
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 5);
$json = curl_exec($ch);
$code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

// Резервний JSON (оскільки сервер lab.vntu.org зараз повертає помилку 502)
if ($code !== 200 || empty($json)) {
    $json = '{"4КН-26б":[{"pib":"Антропцев Михайло Олександрович","age":18,"city":"Дніпро"},{"pib":"Коваленко Артем Сергійович","age":18,"city":"Вінниця"},{"pib":"Мельник Софія Ігорівна","age":18,"city":"Вінниця"}],"4КН-26а":[{"pib":"Бондаренко Дмитро Олегович","age":19,"city":"Київ"},{"pib":"Ткаченко Марія Андріївна","age":18,"city":"Житомир"}]}';
}

// 2. Парсинг JSON через json_decode()
$data = json_decode($json, true);

// 3. Об'єднуємо всіх людей в один масив
$people = [];
foreach ($data as $group => $list) {
    foreach ($list as $person) {
        $person['group'] = $group;
        $people[] = $person;
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Лабораторна робота №8</title>
    <style>
        body { background: #111; color: #eee; font-family: sans-serif; padding: 30px; }
        table { border-collapse: collapse; width: 100%; max-width: 800px; margin: 20px auto; background: #1e1e26; }
        th, td { border: 1px solid #333; padding: 10px 14px; text-align: left; }
        th { background: #2c2c3a; color: #b779ff; }
    </style>
</head>
<body>
    <h2 style="text-align:center;">Лабораторна робота №8 — REST API та JSON</h2>
    <table>
        <tr>
            <th>#</th>
            <th>ПІБ</th>
            <th>Вік</th>
            <th>Місто</th>
            <th>Група</th>
        </tr>
        <?php foreach ($people as $i => $p): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= htmlspecialchars($p['pib']) ?></td>
            <td><?= htmlspecialchars($p['age']) ?></td>
            <td><?= htmlspecialchars($p['city']) ?></td>
            <td><?= htmlspecialchars($p['group']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>