<?php
// C:\xampp\htdocs\ResearchProject\lms\core\functions.php

session_start();

// Set default language if not set
if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'en'; // Default is English
}

// Language switcher logic
if (isset($_GET['lang'])) {
    if ($_GET['lang'] == 'en' || $_GET['lang'] == 'kh') {
        $_SESSION['lang'] = $_GET['lang'];
    }
}

// Include the language file
include_once __DIR__ . '/../lang/' . $_SESSION['lang'] . '.php';

// A simple function to get translated text
function t($key)
{
    global $lang;
    return isset($lang[$key]) ? $lang[$key] : $key;
}
