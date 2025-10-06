<?php

//$key should have been previously generated in a cryptographically safe way, like openssl_random_pseudo_bytes

$key = openssl_random_pseudo_bytes(256, $cstrong); // cstrong is an output param
//$key   = bin2hex($key); // not needed for encrypt and decrypt

$plaintext = "063d47b7e14f6caf4592e25876ef8c6d";
$cipher = "aes-128-gcm";

if (in_array($cipher, openssl_get_cipher_methods()))
{
    $ivlen = openssl_cipher_iv_length($cipher);
    $iv = openssl_random_pseudo_bytes($ivlen);
    $ciphertext = openssl_encrypt($plaintext, $cipher, $key, $options=0, $iv, $tag);
    echo $ciphertext . PHP_EOL;

    //store $cipher, $iv, and $tag for decryption later
    $original_plaintext = openssl_decrypt($ciphertext, $cipher, $key, $options=0, $iv, $tag);
    echo $original_plaintext."\n";
}


?>
