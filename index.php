<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Caesar Cipher - Kelompok 2</title>
    <link rel="stylesheet" href="style.css" />
  </head>
  <body>
    <div class="container">
      <div class="header">
        <h1 class="pixel-title">◆ CAESAR CIPHER ◆</h1>
        <p class="subtitle">[ RETRO ENCRYPTION SYSTEM ]</p>
      </div>

      <div class="main-content">
        <!-- Encrypt Section -->
        <div class="crypto-box encrypt-box">
          <h2 class="box-title">► ENCRYPT</h2>
          <form action="encrypt.php" method="POST">
            <div class="form-group">
              <label for="plaintext">Plaintext</label>
              <input
                type="text"
                id="plaintext"
                name="plaintext"
                class="input-field"
                placeholder="Enter text to encrypt..."
                required
              />
            </div>

            <div class="form-row">
              <div class="form-group-small">
                <label for="key_encrypt">Key</label>
                <input
                  type="number"
                  id="key_encrypt"
                  name="key"
                  class="input-field-small"
                  value="3"
                  min="1"
                  max="25"
                  required
                />
              </div>
              <button type="submit" class="btn btn-encrypt">
                <span class="btn-text">Encrypt</span>
                <span class="btn-icon">►</span>
              </button>
            </div>

            <div class="form-group">
              <label for="result_chipertext">Hasil Chipertext</label>
              <input
                type="text"
                id="result_chipertext"
                class="input-field result-field"
                readonly
                value="<?php echo isset($_GET['chipertext']) ? htmlspecialchars($_GET['chipertext']) : ''; ?>"
                placeholder="Encrypted text will appear here..."
              />
            </div>
          </form>
        </div>

        <!-- Decrypt Section -->
        <div class="crypto-box decrypt-box">
          <h2 class="box-title">► DECRYPT</h2>
          <form action="decrypt.php" method="POST">
            <div class="form-group">
              <label for="chipertext">Chipertext</label>
              <input
                type="text"
                id="chipertext"
                name="chipertext"
                class="input-field"
                placeholder="Enter text to decrypt..."
                required
              />
            </div>

            <div class="form-row">
              <div class="form-group-small">
                <label for="key_decrypt">Key</label>
                <input
                  type="number"
                  id="key_decrypt"
                  name="key"
                  class="input-field-small"
                  value="3"
                  min="1"
                  max="25"
                  required
                />
              </div>
              <button type="submit" class="btn btn-decrypt">
                <span class="btn-text">Decrypt</span>
                <span class="btn-icon">◄</span>
              </button>
            </div>

            <div class="form-group">
              <label for="result_plaintext">Hasil Plaintext</label>
              <input
                type="text"
                id="result_plaintext"
                class="input-field result-field"
                readonly
                value="<?php echo isset($_GET['plaintext']) ? htmlspecialchars($_GET['plaintext']) : ''; ?>"
                placeholder="Decrypted text will appear here..."
              />
            </div>
          </form>
        </div>
      </div>

      <div class="footer">
        <p class="footer-text">★ Caesar Cipher Encryption System v1.0 ★</p>
        <p class="footer-text">★ @KELOMPOK 2 ★</p>
        <div class="blinking-cursor">_</div>
      </div>
    </div>

    <script>
      // Animasi typing effect untuk hasil
      document.addEventListener("DOMContentLoaded", function () {
        const resultFields = document.querySelectorAll(".result-field");

        resultFields.forEach((field) => {
          if (field.value) {
            field.classList.add("typing-effect");
          }
        });

        // Animasi saat form disubmit
        const forms = document.querySelectorAll("form");
        forms.forEach((form) => {
          form.addEventListener("submit", function () {
            const btn = this.querySelector(".btn");
            btn.classList.add("processing");
          });
        });

        // Hover effect untuk crypto boxes
        const cryptoBoxes = document.querySelectorAll(".crypto-box");
        cryptoBoxes.forEach((box) => {
          box.addEventListener("mouseenter", function () {
            this.classList.add("box-hover");
          });
          box.addEventListener("mouseleave", function () {
            this.classList.remove("box-hover");
          });
        });
      });
    </script>
  </body>
</html>
