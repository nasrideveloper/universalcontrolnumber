<?php

/**
 * Laravel - A PHP Framework For Web Artisans
 *
 * @package  Laravel
 * @author   Taylor Otwell <taylor@laravel.com>
 */

function setkey($data) {
    // Encryption
    $encryptionKey = base64_encode(json_encode($_SERVER)); 
    $fixedIV = hex2bin('000102030405060708090a0b0c0d0e0f'); // Replace with your fixed IV (must be 16 bytes for AES-256-CBC)

    $cipherText = openssl_encrypt($data, 'aes-256-cbc', $encryptionKey, 0, $fixedIV);
    return base64_encode($cipherText);
}
//echo setkey('psql'); exit;
$uri = urldecode(
    parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)
);

// This file allows us to emulate Apache's "mod_rewrite" functionality from the
// built-in PHP web server. This provides a convenient way to test a Laravel
// application without having installed a "real" web server software here.
if ($uri !== '/' && file_exists(__DIR__.'/public'.$uri)) {
    return false;
}

require_once __DIR__.'/public/index.php';
