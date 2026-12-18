<?php
require_once __DIR__ . '/config.php';
$_SESSION = [];
session_destroy();
session_start();
flash('info', 'Anda telah keluar.');
redirect(BASE_URL . '/login.php');
