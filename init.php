<?php

session_start();

require_once 'data.php';

if(!isset($_SESSION['produtos'])) {
    $_SESSION['produtos'] = $produtos_bases;
}

if(!isset($_SESSION['login'])) {
    $_SESSION['login'] = $login;
}

session_destroy();