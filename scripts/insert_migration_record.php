<?php
$db = __DIR__ . '/../database/database.sqlite';
$pdo = new PDO('sqlite:' . $db);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$stmt = $pdo->prepare('insert into migrations (migration, batch) values (:migration, :batch)');
$stmt->execute(['migration'=>'2025_10_10_033713_create_personal_access_tokens_table','batch'=>3]);
echo "Inserted migration record\n";
