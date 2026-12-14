<?php
	session_start();
	session_destroy();
	header("location: CiseraLogin.php");
	die();
?>	