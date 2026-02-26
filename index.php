<?php
include_once('include/route.php');

    $request_url = '';
    $url = isset($_GET['url']) ? $_GET['url'] : '';
    $parts = explode('/', $url);
    if (!empty($parts[0])) {
        $request_url = $parts[0];
    }
    if (!empty($parts[1])) {
        $action = $parts[1];
    }
    foreach ($routes as $route => $file) {
        if ($request_url === $route) {
            $bodyClass = $route;
            $pagename = $route;
            include_once('public/'.$file);
            exit;
        }
    }
    http_response_code(404);
    include_once('public/404.php');