<?php
// Logout Page
session_start();

session_destroy();

header('Location: ' . (isset($_GET['redirect']) ? htmlspecialchars($_GET['redirect']) : 'http://localhost/civicconnect/'));
exit();
