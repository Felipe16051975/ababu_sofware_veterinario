<?php
<?php
try {
    $dsn = "pgsql:host=127.0.0.1;port=5433;dbname=ababu_db";
    $user = "ababu_user";
    $pass = "secret";
    $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $res = $pdo->query("SELECT version()")->fetch(PDO::FETCH_NUM);
    echo "OK - connected, PG version: " . $res[0] . PHP_EOL;
} catch (PDOException $e) {
    echo "ERROR: " . $e->getMessage() . PHP_EOL;
}