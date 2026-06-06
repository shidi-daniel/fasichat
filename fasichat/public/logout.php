<?php
require_once __DIR__ . '/../includes/bootstrap.php';
Session::logout();
header('Location: login.php');
