<?php
session_start();

// Демонстраційні дані для сесії та куків
$_SESSION['demo_user'] = 'Veronika';
$_SESSION['demo_role'] = 'student';
?>
<!DOCTYPE html>
<html lang="uk">
<head>
  <meta charset="UTF-8">
  <title>Суперглобальні змінні PHP</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 30px;
      font-size: 14px;
      background: #f5f5f5;
    }
    h1 {
      text-align: center;
      font-size: 22px;
      margin-bottom: 30px;
      color: #1a1a2e;
    }
    h2 {
      font-size: 16px;
      margin: 28px 0 8px;
      color: #1e3a8a;
      border-left: 4px solid #2563eb;
      padding-left: 10px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
      margin-bottom: 10px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.07);
    }
    th {
      background: #1e3a8a;
      color: #fff;
      padding: 10px 14px;
      text-align: left;
      font-size: 13px;
    }
    td {
      border: 1px solid #dde;
      padding: 8px 14px;
      vertical-align: top;
      word-break: break-all;
    }
    tr:nth-child(even) { background: #f0f4ff; }
    .var-name {
      font-family: monospace;
      font-weight: bold;
      color: #1e3a8a;
      white-space: nowrap;
    }
    .val { font-family: monospace; color: #333; }
    .empty { color: #999; font-style: italic; }
  </style>
</head>
<body>

<h1>Суперглобальні змінні PHP</h1>

<?php

// Описи змінних суперглобального масиву
$descriptions = [
  // $GLOBALS — частина
  'GLOBALS' => [
    '_SERVER'   => 'Містить інформацію про середовище сервера та виконання скриптів',
    '_GET'      => 'Містить змінні, передані через URL (метод GET)',
    '_POST'     => 'Містить змінні, передані через форму (метод POST)',
    '_FILES'    => 'Містить інформацію про завантажені файли',
    '_COOKIE'   => 'Містить змінні, передані через HTTP cookies',
    '_SESSION'  => 'Містить змінні поточної сесії',
    '_REQUEST'  => 'Містить дані з GET, POST та COOKIE',
    '_ENV'      => 'Містить змінні середовища операційної системи',
  ]
];

// --- Функція виведення таблиці ---
function printTable(string $title, array $data, array $hints = []): void {
  echo "<h2>\$$title</h2>";
  echo '<table>';
  echo '<tr><th>Позначення змінної</th><th>Характеристика</th><th>Отримане значення</th></tr>';

  if (empty($data)) {
    echo '<tr><td colspan="3" class="empty">Масив порожній</td></tr>';
  } else {
    foreach ($data as $key => $value) {
      $desc = $hints[$key] ?? '—';
      if (is_array($value)) {
        $val = print_r($value, true);
      } else {
        $val = htmlspecialchars((string)$value);
      }
      echo '<tr>';
      echo '<td class="var-name">' . htmlspecialchars($key) . '</td>';
      echo '<td>' . htmlspecialchars($desc) . '</td>';
      echo '<td class="val">' . htmlspecialchars($key) . ' = ' . $val . '</td>';
      echo '</tr>';
    }
  }
  echo '</table>';
}

// ---- Описи для $_SERVER ----
$serverDescriptions = [
  'SERVER_NAME'      => 'Ім\'я хосту сервера',
  'SERVER_ADDR'      => 'IP-адреса сервера',
  'SERVER_PORT'      => 'Порт сервера',
  'SERVER_PROTOCOL'  => 'Містить ім\'я і версію інформаційного протоколу, який був використаний для запиту',
  'SERVER_SOFTWARE'  => 'Рядок ідентифікації серверного програмного забезпечення',
  'REQUEST_METHOD'   => 'Метод запиту (GET, POST тощо)',
  'REQUEST_URI'      => 'URI, який був наданий для доступу до цієї сторінки',
  'QUERY_STRING'     => 'Рядок запиту (після ?)',
  'HTTP_HOST'        => 'Заголовок хоста з поточного запиту',
  'HTTP_USER_AGENT'  => 'Рядок User-Agent браузера',
  'HTTP_ACCEPT'      => 'Вміст заголовку Accept поточного запиту',
  'REMOTE_ADDR'      => 'IP-адреса клієнта (відвідувача)',
  'REMOTE_PORT'      => 'Порт, який використовує клієнт',
  'SCRIPT_FILENAME'  => 'Абсолютний шлях до поточного скрипта',
  'SCRIPT_NAME'      => 'Ім\'я поточного скрипта',
  'DOCUMENT_ROOT'    => 'Кореневий каталог документів сервера',
  'PHP_SELF'         => 'Ім\'я файлу скрипта, що виконується',
  'GATEWAY_INTERFACE'=> 'Версія CGI-специфікації сервера',
];

// -------- $GLOBALS (показуємо ключі верхнього рівня) --------
echo '<h2>$GLOBALS</h2>';
echo '<table>';
echo '<tr><th>Позначення змінної</th><th>Характеристика</th><th>Отримане значення</th></tr>';
$globalsKeys = array_keys($GLOBALS);
foreach ($globalsKeys as $key) {
  if (in_array($key, ['GLOBALS'])) continue;
  $desc = $descriptions['GLOBALS'][$key] ?? 'Глобальна змінна скрипту';
  $val  = is_array($GLOBALS[$key]) ? '[масив]' : htmlspecialchars((string)$GLOBALS[$key]);
  echo '<tr>';
  echo '<td class="var-name">' . htmlspecialchars($key) . '</td>';
  echo '<td>' . htmlspecialchars($desc) . '</td>';
  echo '<td class="val">' . htmlspecialchars($key) . ' = ' . $val . '</td>';
  echo '</tr>';
}
echo '</table>';

// -------- $_SERVER --------
printTable('_SERVER', $_SERVER, $serverDescriptions);

// -------- $_GET --------
echo '<h2>$_GET</h2>';
echo '<table>';
echo '<tr><th>Позначення змінної</th><th>Характеристика</th><th>Отримане значення</th></tr>';
if (empty($_GET)) {
  echo '<tr><td colspan="3" class="empty">Масив порожній (немає GET-параметрів). ';
  echo 'Спробуйте додати до URL: <code>?name=Veronika&group=КН-21</code></td></tr>';
} else {
  foreach ($_GET as $k => $v) {
    echo '<tr><td class="var-name">'.htmlspecialchars($k).'</td>';
    echo '<td>Змінна, передана через URL (GET)</td>';
    echo '<td class="val">'.htmlspecialchars($k).' = '.htmlspecialchars($v).'</td></tr>';
  }
}
echo '</table>';

// -------- $_POST --------
echo '<h2>$_POST</h2>';
echo '<table>';
echo '<tr><th>Позначення змінної</th><th>Характеристика</th><th>Отримане значення</th></tr>';
if (empty($_POST)) {
  echo '<tr><td colspan="3" class="empty">Масив порожній (немає POST-даних)</td></tr>';
} else {
  foreach ($_POST as $k => $v) {
    echo '<tr><td class="var-name">'.htmlspecialchars($k).'</td>';
    echo '<td>Змінна, передана через форму (POST)</td>';
    echo '<td class="val">'.htmlspecialchars($k).' = '.htmlspecialchars($v).'</td></tr>';
  }
}
echo '</table>';

// -------- $_FILES --------
echo '<h2>$_FILES</h2>';
echo '<table>';
echo '<tr><th>Позначення змінної</th><th>Характеристика</th><th>Отримане значення</th></tr>';
if (empty($_FILES)) {
  echo '<tr><td colspan="3" class="empty">Масив порожній (файли не завантажувались)</td></tr>';
} else {
  foreach ($_FILES as $k => $v) {
    echo '<tr><td class="var-name">'.htmlspecialchars($k).'</td>';
    echo '<td>Інформація про завантажений файл</td>';
    echo '<td class="val">'.htmlspecialchars(print_r($v,true)).'</td></tr>';
  }
}
echo '</table>';

// -------- $_COOKIE --------
echo '<h2>$_COOKIE</h2>';
echo '<table>';
echo '<tr><th>Позначення змінної</th><th>Характеристика</th><th>Отримане значення</th></tr>';
if (empty($_COOKIE)) {
  echo '<tr><td colspan="3" class="empty">Масив порожній (cookies не встановлені)</td></tr>';
} else {
  foreach ($_COOKIE as $k => $v) {
    echo '<tr><td class="var-name">'.htmlspecialchars($k).'</td>';
    echo '<td>Змінна, отримана з HTTP cookie</td>';
    echo '<td class="val">'.htmlspecialchars($k).' = '.htmlspecialchars($v).'</td></tr>';
  }
}
echo '</table>';

// -------- $_SESSION --------
$sessionDescriptions = [
  'demo_user' => 'Ім\'я користувача, збережене у сесії',
  'demo_role' => 'Роль користувача, збережена у сесії',
];
printTable('_SESSION', $_SESSION, $sessionDescriptions);

// -------- $_REQUEST --------
echo '<h2>$_REQUEST</h2>';
echo '<table>';
echo '<tr><th>Позначення змінної</th><th>Характеристика</th><th>Отримане значення</th></tr>';
if (empty($_REQUEST)) {
  echo '<tr><td colspan="3" class="empty">Масив порожній (об\'єднує GET + POST + COOKIE)</td></tr>';
} else {
  foreach ($_REQUEST as $k => $v) {
    echo '<tr><td class="var-name">'.htmlspecialchars($k).'</td>';
    echo '<td>Змінна з GET, POST або COOKIE</td>';
    echo '<td class="val">'.htmlspecialchars($k).' = '.htmlspecialchars($v).'</td></tr>';
  }
}
echo '</table>';

// -------- $_ENV --------
echo '<h2>$_ENV</h2>';
echo '<table>';
echo '<tr><th>Позначення змінної</th><th>Характеристика</th><th>Отримане значення</th></tr>';
$env = $_ENV ?: getenv();
if (empty($env)) {
  echo '<tr><td colspan="3" class="empty">Масив порожній або недоступний (залежить від конфігурації сервера)</td></tr>';
} else {
  foreach ($env as $k => $v) {
    echo '<tr><td class="var-name">'.htmlspecialchars($k).'</td>';
    echo '<td>Змінна середовища операційної системи</td>';
    echo '<td class="val">'.htmlspecialchars($k).' = '.htmlspecialchars($v).'</td></tr>';
  }
}
echo '</table>';
?>

</body>
</html>
