<?php

$base = dirname(__DIR__);
$sqlitePath = $base . DIRECTORY_SEPARATOR . 'database' . DIRECTORY_SEPARATOR . 'database.sqlite';

if (! file_exists($sqlitePath)) {
    fwrite(STDERR, "SQLite database tidak ditemukan.\n");
    exit(1);
}

$sqlite = new PDO('sqlite:' . $sqlitePath);
$mysql = new PDO('mysql:host=127.0.0.1;port=3306;dbname=c19;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);

$tables = ['anggota', 'kehadiran', 'pembayaran'];

foreach ($tables as $table) {
    $rows = $sqlite->query("select * from {$table}")->fetchAll(PDO::FETCH_ASSOC);

    if (! $rows) {
        echo "{$table}: 0 data\n";
        continue;
    }

    $mysql->beginTransaction();
    $mysql->exec('SET FOREIGN_KEY_CHECKS=0');
    $mysql->exec("DELETE FROM {$table}");

    $columns = array_keys($rows[0]);
    $columnSql = implode(', ', array_map(fn ($column) => "`{$column}`", $columns));
    $placeholderSql = implode(', ', array_map(fn ($column) => ":{$column}", $columns));
    $statement = $mysql->prepare("INSERT INTO {$table} ({$columnSql}) VALUES ({$placeholderSql})");

    foreach ($rows as $row) {
        $statement->execute($row);
    }

    $mysql->exec('SET FOREIGN_KEY_CHECKS=1');
    $mysql->commit();

    echo "{$table}: " . count($rows) . " data dipindahkan\n";
}
