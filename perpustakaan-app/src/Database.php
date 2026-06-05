<?php
class Database {
  public static function pdo(): PDO {
    $dbPath = __DIR__ . '/../data/library.sqlite';
    if (!is_dir(dirname($dbPath))) {
      mkdir(dirname($dbPath), 0777, true);
    }
    $pdo = new PDO('sqlite:' . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $pdo;
  }
}

