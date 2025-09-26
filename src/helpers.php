<?php
// src/helpers.php


// XSS-safe echo
function e($str) {
 return htmlspecialchars($str ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}


function is_post() {
  return $_SERVER['REQUEST_METHOD'] === 'POST';
}


// CSRF token
function csrf_token() {
  if (empty($_SESSION['csrf_token'])) {
  $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
  return $_SESSION['csrf_token'];
}


function verify_csrf($token) {
  return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], (string)$token);
}


// Redirect helper
function redirect($url) {
  header('Location: ' . $url);
  exit;
}