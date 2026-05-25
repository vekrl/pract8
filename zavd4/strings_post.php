<!DOCTYPE html>
<html lang="uk">
<head>
  <meta charset="UTF-8">
  <title>Результати — рядкові операції</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 50px auto;
      max-width: 560px;
      background: #f5f5f5;
    }
    h1 {
      font-size: 20px;
      color: #1a1a2e;
      margin-bottom: 24px;
      text-align: center;
    }
    .box {
      background: #fff;
      padding: 28px 32px;
      border-radius: 12px;
      box-shadow: 0 2px 12px rgba(0,0,0,0.09);
      margin-bottom: 20px;
    }
    .box h2 {
      font-size: 16px;
      color: #1e3a8a;
      margin-bottom: 16px;
      border-bottom: 2px solid #e0e7ff;
      padding-bottom: 8px;
    }
    .received {
      font-size: 13px;
      color: #555;
      margin-bottom: 20px;
    }
    .received span {
      font-family: monospace;
      background: #f0f4ff;
      padding: 2px 8px;
      border-radius: 4px;
      color: #1e3a8a;
      font-weight: bold;
    }
    table {
      width: 100%;
      border-collapse: collapse;
    }
    th {
      background: #1e3a8a;
      color: #fff;
      padding: 9px 14px;
      text-align: left;
    }
    td {
      border: 1px solid #dde;
      padding: 10px 14px;
    }
    tr:nth-child(even) { background: #f0f4ff; }
    .task-label { font-weight: bold; color: #1e3a8a; }
    .result-val {
      font-family: monospace;
      font-size: 15px;
      color: #1a1a2e;
    }
    .back {
      display: inline-block;
      margin-top: 6px;
      padding: 9px 22px;
      background: #1e3a8a;
      color: #fff;
      border-radius: 7px;
      font-size: 14px;
      text-decoration: none;
      transition: background .2s;
    }
    .back:hover { background: #2563eb; }
    .error {
      color: #dc2626;
      background: #fff0f0;
      border: 1px solid #fca5a5;
      padding: 14px 18px;
      border-radius: 8px;
    }
  </style>
</head>
<body>

<h1>Результати рядкових операцій</h1>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['e']) && isset($_POST['f'])) {

    $e = (string)$_POST['e'];
    $f = (string)$_POST['f'];
?>

<div class="box">
  <h2>Отримані дані (метод POST)</h2>
  <p class="received">
    $e = <span><?= htmlspecialchars($e) ?></span> &nbsp;|&nbsp;
    $f = <span><?= htmlspecialchars($f) ?></span>
  </p>

  <table>
    <tr>
      <th>Пункт</th>
      <th>Опис</th>
      <th>Результат</th>
    </tr>
    <tr>
      <td class="task-label">а)</td>
      <td>Перший рядок, потім другий</td>
      <td class="result-val">
        <?= htmlspecialchars($e) ?><br>
        <?= htmlspecialchars($f) ?>
      </td>
    </tr>
    <tr>
      <td class="task-label">б)</td>
      <td>Другий рядок, потім перший</td>
      <td class="result-val">
        <?= htmlspecialchars($f) ?><br>
        <?= htmlspecialchars($e) ?>
      </td>
    </tr>
  </table>
</div>

<a class="back" href="form_strings.html">&#8592; Назад до форми</a>

<?php
} else {
?>
<div class="box">
  <p class="error">
    Помилка: дані не отримано методом POST.<br>
    Будь ласка, <a href="form_strings.html">поверніться до форми</a>.
  </p>
</div>
<?php } ?>

</body>
</html>
