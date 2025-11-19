<?php
/**
 * Caesar Cipher Encryption
 * File: encrypt.php
 */

function caesarEncrypt($plaintext, $key) {
    $chipertext = '';
    $key = $key % 26; // Normalize key to 0-25
    
    for ($i = 0; $i < strlen($plaintext); $i++) {
        $char = $plaintext[$i];
        
        // Encrypt uppercase letters
        if (ctype_upper($char)) {
            $charCode = ord($char) - 65; // Convert to 0-25
            $encryptedCode = ($charCode + $key) % 26;
            $chipertext .= chr($encryptedCode + 65);
        }
        // Encrypt lowercase letters
        elseif (ctype_lower($char)) {
            $charCode = ord($char) - 97; // Convert to 0-25
            $encryptedCode = ($charCode + $key) % 26;
            $chipertext .= chr($encryptedCode + 97);
        }
        // Keep non-alphabetic characters unchanged
        else {
            $chipertext .= $char;
        }
    }
    
    return $chipertext;
}

// Process POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $plaintext = $_POST['plaintext'] ?? '';
    $key = intval($_POST['key'] ?? 3);
    
    // Validate key
    if ($key < 1 || $key > 25) {
        $key = 3;
    }
    
    // Encrypt the plaintext
    $chipertext = caesarEncrypt($plaintext, $key);
    
    // Redirect back to index with result
    header('Location: index.php?chipertext=' . urlencode($chipertext));
    exit();
} else {
    // If accessed directly, redirect to index
    header('Location: index.php');
    exit();
}
?>