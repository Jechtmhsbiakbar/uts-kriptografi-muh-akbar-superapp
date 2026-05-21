<?php
/**
 * CAESAR CIPHER PAGE
 * Enkripsi dan dekripsi Caesar Cipher dengan shift key
 */

$result = '';
$error = '';
$method = '';

// Proses form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize input
    $plaintext = isset($_POST['plaintext']) ? trim($_POST['plaintext']) : '';
    $shift = isset($_POST['shift']) ? (int)$_POST['shift'] : 0;
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    
    // Validasi
    if (empty($plaintext)) {
        $error = 'Teks tidak boleh kosong';
    } elseif ($shift < 0 || $shift > 25) {
        $error = 'Shift key harus antara 0-25';
    } elseif (!in_array($action, ['encrypt', 'decrypt'])) {
        $error = 'Aksi tidak valid';
    } else {
        // Proses
        $method = $action === 'encrypt' ? 'Enkripsi' : 'Dekripsi';
        
        if ($action === 'encrypt') {
            $result = encryptCaesar($plaintext, $shift);
        } else {
            $result = decryptCaesar($plaintext, $shift);
        }
    }
}

// Function Caesar Encrypt
function encryptCaesar($text, $shift) {
    $result = '';
    $shift = $shift % 26;
    
    for ($i = 0; $i < strlen($text); $i++) {
        $char = $text[$i];
        
        if (ctype_alpha($char)) {
            $ascii = ord($char);
            // Uppercase
            if ($ascii >= 65 && $ascii <= 90) {
                $new = (($ascii - 65 + $shift) % 26) + 65;
            }
            // Lowercase
            else {
                $new = (($ascii - 97 + $shift) % 26) + 97;
            }
            $result .= chr($new);
        } else {
            $result .= $char;
        }
    }
    return $result;
}

// Function Caesar Decrypt
function decryptCaesar($text, $shift) {
    return encryptCaesar($text, 26 - ($shift % 26));
}
?>

<div class="space-y-6">
    <!-- Page Header -->
    <div class="mb-8">
        <h2 class="text-3xl font-bold mb-2 glow-text">Caesar Cipher</h2>
        <p class="text-gray-400">Enkripsi dan dekripsi menggunakan Caesar Cipher dengan shift key yang dapat disesuaikan</p>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Form Section -->
        <div class="lg:col-span-2">
            <div class="glass rounded-lg p-6 border border-gray-700">
                <form method="POST" class="space-y-6">
                    <!-- Input Text -->
                    <div>
                        <label class="block text-sm font-semibold mb-2 text-primary">📝 Teks</label>
                        <textarea name="plaintext" 
                                  class="w-full px-4 py-3 rounded-lg bg-cardbg border border-gray-600 focus:border-primary focus:ring-1 focus:ring-primary resize-none" 
                                  rows="5" 
                                  placeholder="Masukkan teks yang akan dienkripsi atau didekripsi..."><?php echo htmlspecialchars($_POST['plaintext'] ?? ''); ?></textarea>
                    </div>
                    
                    <!-- Shift Key -->
                    <div>
                        <label class="block text-sm font-semibold mb-2 text-primary">🔑 Shift Key (0-25)</label>
                        <div class="flex gap-4 items-center">
                            <input type="range" name="shift" 
                                   min="0" max="25" value="<?php echo $_POST['shift'] ?? 3; ?>" 
                                   class="flex-1 h-2 bg-cardbg rounded-lg appearance-none cursor-pointer" id="shift-slider">
                            <input type="number" name="shift" 
                                   min="0" max="25" value="<?php echo $_POST['shift'] ?? 3; ?>" 
                                   class="w-20 px-4 py-2 rounded-lg bg-cardbg border border-gray-600 focus:border-primary text-center" id="shift-input">
                        </div>
                        <script>
                            document.getElementById('shift-slider').addEventListener('input', function() {
                                document.getElementById('shift-input').value = this.value;
                            });
                            document.getElementById('shift-input').addEventListener('change', function() {
                                document.getElementById('shift-slider').value = this.value;
                            });
                        </script>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="grid grid-cols-2 gap-4">
                        <button type="submit" name="action" value="encrypt" 
                                class="w-full px-6 py-3 bg-gradient-to-r from-primary to-cyberblue rounded-lg font-semibold btn-neon hover:neon-glow">
                            🔒 Enkripsi
                        </button>
                        <button type="submit" name="action" value="decrypt" 
                                class="w-full px-6 py-3 bg-gradient-to-r from-neon to-purple-600 rounded-lg font-semibold btn-neon hover:neon-glow-purple">
                            🔓 Dekripsi
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Info Section -->
        <div class="space-y-4">
            <div class="glass rounded-lg p-6 border border-gray-700">
                <h3 class="font-bold text-primary mb-3">ℹ️ Tentang Caesar Cipher</h3>
                <p class="text-sm text-gray-400 mb-3">Caesar Cipher adalah metode enkripsi substitusi paling sederhana dimana setiap huruf digeser sejumlah posisi tertentu.</p>
                <div class="space-y-2 text-xs text-gray-500">
                    <p><strong>Contoh:</strong> dengan shift 3:</p>
                    <p class="font-mono">A → D, B → E, C → F</p>
                </div>
            </div>
            
            <div class="glass rounded-lg p-6 border border-gray-700">
                <h3 class="font-bold text-neon mb-3">📊 Statistik</h3>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-400">Karakter Teks:</span>
                        <span id="char-count" class="text-primary font-mono">0</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">Huruf:</span>
                        <span id="letter-count" class="text-primary font-mono">0</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">Spasi:</span>
                        <span id="space-count" class="text-primary font-mono">0</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Result Section -->
    <?php if (!empty($result) || !empty($error)): ?>
        <div class="glass rounded-lg p-6 border border-gray-700">
            <?php if (!empty($error)): ?>
                <div class="bg-red-900 bg-opacity-30 border border-red-700 rounded-lg p-4 text-red-200">
                    <p class="font-semibold">⚠️ Error</p>
                    <p><?php echo htmlspecialchars($error); ?></p>
                </div>
            <?php else: ?>
                <div>
                    <h3 class="text-lg font-bold mb-4 text-primary"><?php echo $method; ?> - Hasil</h3>
                    <div class="code-block mb-4">
                        <p id="result-text"><?php echo htmlspecialchars($result); ?></p>
                    </div>
                    <button onclick="copyToClipboard('result-text', '<?php echo htmlspecialchars($result); ?>')" 
                            class="px-4 py-2 bg-primary bg-opacity-20 border border-primary rounded-lg text-primary hover:bg-opacity-30 transition text-sm font-semibold">
                        📋 Copy Hasil
                    </button>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
    
    <!-- Usage Example -->
    <div class="glass rounded-lg p-6 border border-gray-700">
        <h3 class="font-bold mb-3 glow-text">📖 Cara Penggunaan</h3>
        <ol class="text-sm text-gray-300 space-y-2 list-decimal list-inside">
            <li>Masukkan teks yang ingin dienkripsi atau didekripsi</li>
            <li>Pilih shift key antara 0-25 (biasanya 3 atau 13 untuk ROT13)</li>
            <li>Klik tombol Enkripsi atau Dekripsi</li>
            <li>Hasil akan ditampilkan di bawah, siap untuk di-copy</li>
        </ol>
    </div>
</div>

<script>
// Update statistik saat mengetik
document.querySelector('textarea[name="plaintext"]').addEventListener('input', function() {
    const text = this.value;
    document.getElementById('char-count').textContent = text.length;
    document.getElementById('letter-count').textContent = (text.match(/[a-zA-Z]/g) || []).length;
    document.getElementById('space-count').textContent = (text.match(/ /g) || []).length;
});

// Trigger update saat load
document.querySelector('textarea[name="plaintext"]').dispatchEvent(new Event('input'));
</script>
