<?php
/**
 * Nasugbu Aquatica - Process Theme Change
 * Endpoint for updating theme preference via AJAX or form POST/GET.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../includes/theme.php';

$requestedTheme = $_POST['theme'] ?? $_GET['theme'] ?? '';
$activeTheme = setTheme($requestedTheme);

$isAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') 
          || (isset($_SERVER['CONTENT_TYPE']) && strpos($_SERVER['CONTENT_TYPE'], 'application/json') !== false)
          || isset($_POST['ajax']) 
          || isset($_GET['ajax']);

if ($isAjax) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'success' => true,
        'theme'   => $activeTheme
    ]);
    exit;
}

$referer = $_SERVER['HTTP_REFERER'] ?? '../index.php';
header('Location: ' . $referer);
exit;
