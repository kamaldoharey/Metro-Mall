<?php
// Stops the request unless an admin is logged in. Must run before any output.
require_once __DIR__.'/../db.php';
start_secure_session();
if (empty($_SESSION["ADMINID"])) {
	header('Location: index.php');
	exit;
}
