<?php
require_once __DIR__ . '/Database.php';

class Auth {
  public static function ensureSchema(PDO $pdo): void {
    $pdo->exec('CREATE TABLE IF NOT EXISTS users (id INTEGER PRIMARY KEY AUTOINCREMENT, username TEXT UNIQUE NOT NULL, password_hash TEXT NOT NULL)');
  }
}

