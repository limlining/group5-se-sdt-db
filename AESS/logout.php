<?php
require __DIR__ . '/config/bootstrap.php';
session_unset(); session_destroy();
session_start(); flash('ok', 'You have been logged out.');
redirect('dev_login.php');
