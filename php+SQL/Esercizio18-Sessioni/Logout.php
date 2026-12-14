<?php
	/*Cisera Federico 5DIT 19/11/2025
	Pagina Logout*/
	
	session_start();
	session_destroy();
	header("Location: Login.php");
	die();
?>