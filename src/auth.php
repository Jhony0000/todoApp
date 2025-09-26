<?php
// src/auth.php
require_once __DIR__ . '/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}



function register_user($name, $email, $password) {
  $pdo = getPDO();
  $hash = password_hash($password, PASSWORD_DEFAULT);
  $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (:name, :email, :password)");
  $stmt->execute([':name'=>$name, ':email'=>$email, ':password'=>$hash]);
  return $pdo->lastInsertId();
}


function find_user_by_email($email) {
  $pdo = getPDO();
  $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
  $stmt->execute([':email'=>$email]);
  return $stmt->fetch();
}


function find_user_by_id($id) {
  $pdo = getPDO();
  $stmt = $pdo->prepare("SELECT id, name, email FROM users WHERE id = :id LIMIT 1");
  $stmt->execute([':id'=>$id]);
  return $stmt->fetch();
}


function login_user($userId) {
  session_regenerate_id(true);
  $_SESSION['user_id'] = (int)$userId;
}


function logout_user() {
 $_SESSION = [];
  if (ini_get("session.use_cookies")) {
      $params = session_get_cookie_params();
       setcookie(session_name(), '', time() - 42000,
       $params['path'], $params['domain'], $params['secure'], $params['httponly']
     );
  }
  session_destroy();
}


function current_user() {
  if (!empty($_SESSION['user_id'])) {
  return find_user_by_id((int)$_SESSION['user_id']);
}
  return null;
}


function require_login() {
 if (empty($_SESSION['user_id'])) { 
 redirect('login.php');
}
}