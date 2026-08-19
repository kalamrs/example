<?php  

	session_destroy();

	header("Location: " . "index.php?error=Successfull logout");
	exit;
?>