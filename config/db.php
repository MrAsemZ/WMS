<?php

$host = "localhost";
$user = "username";
$pass = "password";
$db   = "databasename";

$connection = new mysqli($host, $user, $pass, $db);

if ($connection->connect_error) {
    die("Database connection failed: " . $connection->connect_error);
}

###########################################################
##Warehouse Managment System Developed By A'sem Al-Zaghal##
##########مشروع إدارة المخازن برمجة عاصم الزغل#############
###########################################################