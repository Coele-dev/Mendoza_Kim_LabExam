<?php
require_once 'auth_helper.php';

$_SESSION = [];
session_destroy();

session_start();
setFlash('success', 'You have been signed out.');

header('Location: login.php');
exit;