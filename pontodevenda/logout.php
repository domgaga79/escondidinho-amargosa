<?php
    require('conexao.php');

	require_once __DIR__ . '/inc/session.php';
	
	$usuario = $_SESSION['usuario_brabopv'];
	$status = $_SESSION['status_brabopv'];
	$ip = $_SERVER['REMOTE_ADDR'];
	
	$sql_insert0 = mysqli_query($con, "INSERT INTO logs(`usuario`, `status`, `ip`, `acao`) VALUES('$usuario', '$status', '$ip', 'logout')");
			 
	//unset($_SESSION['usuario_brabopv']);
	//unset($_SESSION['status_brabopv']);
	//unset($_SESSION['site_brabopv']);
	
	$_SESSION = [];
    session_destroy();
    setcookie(session_name(), '', time() - 3600, '/pontodevenda'); // ou /pontodevenda
	
	header('location:login.php');
	die();
?>