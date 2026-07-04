<?php
require_once __DIR__ . '/config.php';
initSession();

session_unset();
session_destroy();

header('Location: login.php');
exit;
