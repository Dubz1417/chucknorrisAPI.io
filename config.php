<?php

session_start();


define('VALID_USERNAME', 'dingdong');
define('VALID_PASSWORD', 'happy123');


define('CHUCK_NORRIS_API', 'https://api.chucknorris.io/jokes');


function isLoggedIn() {
    return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
}


function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit();
    }
}


function getChuckNorrisJoke($category = null) {
    $url = CHUCK_NORRIS_API . '/random';
    if ($category) {
        $url .= '?category=' . urlencode($category);
    }
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode === 200 && $response) {
        $data = json_decode($response, true);
        return $data['value'] ?? 'Could not fetch joke. Try again!';
    }
    
    return 'Could not fetch joke. Try again!';
}


function getJokeCategories() {
    $url = CHUCK_NORRIS_API . '/categories';
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    
    $response = curl_exec($ch);
    curl_close($ch);
    
    if ($response) {
        return json_decode($response, true);
    }
    
    return [];
}
?>
