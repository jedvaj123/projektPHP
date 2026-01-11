<?php
require_once __DIR__ . '/db.php';

function findUserByLogin($login) {
  $login = trim($login);
  $pdo = db();
  $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1");
  $stmt->execute([$login, $login]);
  return $stmt->fetch() ?: null;
}

function loginUser($user) {
  $_SESSION['user'] = [
    'id' => $user['id'] ?? null,
    'username' => $user['username'] ?? '',
    'email' => $user['email'] ?? '',
    'role' => $user['role'] ?? 'user'
  ];
}

function logoutUser() {
  unset($_SESSION['user']);
}

function currentUser() {
  return $_SESSION['user'] ?? null;
}

function isLoggedIn() {
  return currentUser() !== null;
}

function isAdmin() {
  $u = currentUser();
  return $u && (($u['role'] ?? '') === 'admin');
}
