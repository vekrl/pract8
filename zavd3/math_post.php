<!DOCTYPE html>
<html lang="uk">
<head>
  <meta charset="UTF-8">
  <title>Результати обчислень — POST</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 50px auto;
      max-width: 540px;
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
    }
    .box h2 {
      font-size: 16px;
      color: #1e3a8a;
      margin-bottom: 18px;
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
    .op   { font-weight: bold; color: #1e3a8a; }
    .back {
      display: inline-block;
      margin-top: 20px;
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

<h1>Результати математичних обчислень</h1>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['c']) && isset($_POST['d'])) {

    $c = (int)$_POST['c'];
    $d = (int)$_POST['d'];

    $sum  = $c + $d;
    $mult = $c * $d;
    $diff = $c - $d;

    if ($d !== 0) {
        $quot    = $c / $d;
        $quotStr = is_int($quot) ? $quot : round($quot, 6);
    } else {
        $quotStr = null;
    }
?>

<div class="box">
  <h2>$c = <?= $c ?>, $d = <?= $d ?> (метод POST)</h2>
  <table>
    <tr>
      <th>Операція</th>
      <th>Вираз</th>
      <th>Результат</th>
    </tr>
    <tr>
      <td class="op">Сума</td>
      <td><?= $c ?> + <?= $d ?></td>
      <td><?= $sum ?></td>
    </tr>
    <tr>
      <td class="op">Добуток</td>
      <td><?= $c ?> × <?= $d ?></td>
      <td><?= $mult ?></td>
    </tr>
    <tr>
      <td class="op">Різниця</td>
      <td><?= $c ?> − <?= $d ?></td>
      <td><?= $diff ?></td>
    </tr>
    <tr>
      <td class="op">Частка</td>
      <td><?= $c ?> ÷ <?= $d ?></td>
      <td>
        <?php if ($quotStr !== null): ?>
          <?= $quotStr ?>
        <?php else: ?>
          <span style="color:#dc2626;">Ділення на нуль!</span>
        <?php endif; ?>
      </td>
    </tr>
  </table>

  <a class="back" href="form_post.html">&#8592; Назад до форми</a>
</div>

<?php
} else {
?>
<div class="box">
  <p class="error">
    Помилка: дані не отримано методом POST.<br>
    Будь ласка, <a href="form_post.html">поверніться до форми</a>.
  </p>
</div>
<?php } ?>

</body>
</html>
