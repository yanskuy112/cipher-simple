<?php
/**
 * Caesar Cipher Decryption
 * File: decrypt.php
 */

function caesarDecrypt($chipertext, $key) {
    $plaintext = '';
    $key = $key % 26; // Normalize key to 0-25
    
    for ($i = 0; $i < strlen($chipertext); $i++) {
        $char = $chipertext[$i];
        
        // Decrypt uppercase letters
        if (ctype_upper($char)) {
            $charCode = ord($char) - 65; // Convert to 0-25
            $decryptedCode = ($charCode - $key + 26) % 26; // +26 to handle negative numbers
            $plaintext .= chr($decryptedCode + 65);
        }
        // Decrypt lowercase letters
        elseif (ctype_lower($char)) {
            $charCode = ord($char) - 97; // Convert to 0-25
            $decryptedCode = ($charCode - $key + 26) % 26; // +26 to handle negative numbers
            $plaintext .= chr($decryptedCode + 97);
        }
        // Keep non-alphabetic characters unchanged
        else {
            $plaintext .= $char;
        }
    }
    
    return $plaintext;
}

// Process POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $chipertext = $_POST['chipertext'] ?? '';
    $key = intval($_POST['key'] ?? 3);
    
    // Validate key
    if ($key < 1 || $key > 25) {
        $key = 3;
    }
    
    // Decrypt the chipertext
    $plaintext = caesarDecrypt($chipertext, $key);
    
    // Redirect back to index with result
    header('Location: index.php?plaintext=' . urlencode($plaintext));
    exit();
} else {
    // If accessed directly, redirect to index
    header('Location: index.php');
    exit();
}
?>