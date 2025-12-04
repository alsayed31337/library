<?php

$in_production = false;

if (!$in_production) {
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
    error_reporting(E_ALL);
}
declare(strict_types=1);

$database_hostname = "";
$database_username = "";
$database_password = "";
$database_name = "";
$database_path = "";
$database_port = 3306;

$jwt_key = "";

