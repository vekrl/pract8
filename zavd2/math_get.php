<!DOCTYPE html>
<html lang="uk">
<head>
  <meta charset="UTF-8">
  <title>Математичні обчислення — GET</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 40px;
      background: #f5f5f5;
      font-size: 15px;
    }
    h1 {
      font-size: 20px;
      color: #1a1a2e;
      margin-bottom: 24px;
    }
    form {
      background: #fff;
      padding: 24px 28px;
      border-radius: 10px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.08);
      display: inline-block;
      margin-bottom: 30px;
    }
    label {
      display: block;
      margin-bottom: 6px;
      font-weight: bold;
      color: #1e3a8a;
    }
    input[type="number"] {
      padding: 8px 12px;
      border: 1px solid #bbb;
      border-radius: 6px;
      font-size: 15px;
      width: 180px;
      margin-bottom: 16px;
    }
    button {
      padding: 10px 28px;
      background: #1e3a8a;
      color: #fff;
      border: none;
      border-radius: 6px;
      font-size: 15px;
      cursor: pointer;
    }
    button:hover { background: #2563eb; }

    .results {
      background: #fff;
      padding: 24px 28px;
      border-radius: 10px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.08);
      display: inline-block;
      min-width: 320px;
    }
    .results h2 {
      font-size: 17px;
      color: #1e3a8a;
      margin-bottom: 16px;
      border-bottom: 2px solid #e0e7ff;
      padding-bottom: 8px;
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
      padding: 9px 14px;
    }
    tr:nth-child(even) { background: #f0f4ff; }
    .op { font-weight: bold; color: #1e3a8a; }
    .error {
      color: #dc2626;
      background: #fff0f0;
      border: 1px solid #fca5a5;
      padding: 12px 18px;
      border-radius: 8px;
      margin-top: 10px;
    }
  </style>
</head>
<body>

<h1>Математичні обчислення двох цілих чисел (метод GET)</h1>

<!-- Форма введення -->
<form method="GET" action="">
  <label for="a">Змінна $a (ціле число):</label>
  <input type="number" id="a" name="a"
    value="<?= isset($_GET['a']) ? (int)$_GET['a'] : '' ?>"
    placeholder="Введіть число" required>

  <label for="b">Змінна $b (ціле число):</label>
  <input type="number" id="b" name="b"
    value="<?= isset($_GET['b']) ? (int)$_GET['b'] : '' ?>"
    placeholder="Введіть число" required>

  <br>
  <button type="submit">Обчислити</button>
</form>

<?php
if (isset($_GET['a']) && isset($_GET['b'])) {

    $a = (int)$_GET['a'];
    $b = (int)$_GET['b'];

    $sum  = $a + $b;
    $mult = $a * $b;
    $diff = $a - $b;

    // Частка — перевірка ділення на нуль
    if ($b !== 0) {
        $div = $a / $b;
        $divStr = (is_int($div)) ? $div : round($div, 6);
    } else {
        $divStr = null;
    }
?>

<div class="results">
  <h2>Результати для $a = <?= $a ?>, $b = <?= $b ?></h2>
  <table>
    <tr>
      <th>Операція</th>
      <th>Вираз</th>
      <th>Результат</th>
    </tr>
    <tr>
      <td class="op">Сума</td>
      <td><?= $a ?> + <?= $b ?></td>
      <td><?= $sum ?></td>
    </tr>
    <tr>
      <td class="op">Добуток</td>
      <td><?= $a ?> × <?= $b ?></td>
      <td><?= $mult ?></td>
    </tr>
    <tr>
      <td class="op">Різниця</td>
      <td><?= $a ?> − <?= $b ?></td>
      <td><?= $diff ?></td>
    </tr>
    <tr>
      <td class="op">Частка</td>
      <td><?= $a ?> ÷ <?= $b ?></td>
      <td>
        <?php if ($divStr !== null): ?>
          <?= $divStr ?>
        <?php else: ?>
          <span style="color:#dc2626;">Ділення на нуль!</span>
        <?php endif; ?>
      </td>
    </tr>
  </table>
</div>

<?php } ?>

</body>
</html>
