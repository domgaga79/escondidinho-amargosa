<?php
if (session_status() === PHP_SESSION_NONE) {
  session_name('ESCONDIDINHO_PDVSESSID');
  session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/pontodevenda',
    'secure'   => !empty($_SERVER['HTTPS']),
    'httponly' => true,
    'samesite' => 'Lax',
  ]);
  session_start();
}