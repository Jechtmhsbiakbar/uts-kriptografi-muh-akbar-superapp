<?php
/**
 * XOR CIPHER PAGE
 * Enkripsi dan dekripsi XOR dengan konversi Hex dan Binary
 */

$result = '';
$error = '';
$method = '';

// Proses form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize input
    $plaintext = isset($_POST['plaintext']) ? trim($_POST['plaintext']) : '';
    $key = isset($_POST['key']) ? trim($_POST['key']) : '';
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    $format = isset($_POST['format']) ? $_POST['format'] : 'hex';
    
    // Validasi
    if (empty($plaintext)) {
        $error = 'Teks tidak boleh kosong';
    } elseif (empty($key)) {
        $error = 'Key tidak boleh kosong';
    } elseif (!in_array($action, ['encrypt', 'decrypt'])) {
        $error = 'Aksi tidak valid';
    } elseif (!in_array($format, ['hex', 'bin'])) {
        $error = 'Format tidak valid';
    } else {
        // Proses
        $method = $action === 'encrypt' ? 'Enkripsi' : 'Dekripsi';
        
        if ($action === 'encrypt') {
            $result = xorEncrypt($plaintext, $key, $format);
        } else {
            $result = xorDecrypt($plaintext, $key, $format);
        }
    }
}

// Function XOR Encrypt
function xorEncrypt($text, $key, $format = 'hex') {
    $encrypted = '';
    $keyLen = strlen($key);
    
    for ($i = 0; $i < strlen($text); $i++) {
        $char = ord($text[$i]);
        $keyChar = ord($key[$i % $keyLen]);
        $xored = $char ^ $keyChar;
        
        if ($format === 'hex') {
            $encrypted .= dechex($xored) . ' ';
        } else {
            $encrypted .= str_pad(decbin($xored), 8, '0', STR_PAD_LEFT) . ' ';
        }
    }
    
    return trim($encrypted);
}

// Function XOR Decrypt
function xorDecrypt($text, $key, $format = 'hex') {
    $decrypted = '';
    $keyLen = strlen($key);
    
    // Split text by space
    $parts = explode(' ', $text);
    
    foreach ($parts as $i => $part) {
        if (empty($part)) continue;
        
        // Convert from hex or bin to decimal
        if ($format === 'hex') {
            $char = hexdec($part);
        } else {
            $char = bindec($part);
        }
        
        $keyChar = ord($key[$i % $keyLen]);
        $decrypted .= chr($char ^ $keyChar);
    }
    
    return $decrypted;
}
?>

<div class="space-y-6">
    <!-- Page Header -->
    <div class="mb-8">
        <h2 class="text-3xl font-bold mb-2 glow-text">XOR Cipher</h2>
        <p class="text-gray-400">Enkripsi dan dekripsi menggunakan operasi XOR dengan konversi Hexadecimal atau Binary</p>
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
                                  rows="4" 
                                  placeholder="Masukkan teks untuk dienkripsi..."><?php echo htmlspecialchars($_POST['plaintext'] ?? ''); ?></textarea>
                    </div>
                    
                    <!-- Key -->
                    <div>
                        <label class="block text-sm font-semibold mb-2 text-primary">🔑 Key</label>
                        <input type="text" name="key" 
                               class="w-full px-4 py-3 rounded-lg bg-cardbg border border-gray-600 focus:border-primary focus:ring-1 focus:ring-primary" 
                               placeholder="Masukkan key untuk XOR (contoh: secret)"
                               value="<?php echo htmlspecialchars($_POST['key'] ?? ''); ?>">
                        <p class="text-xs text-gray-500 mt-2">Key akan diulang sesuai panjang teks</p>
                    </div>
                    
                    <!-- Output Format -->
                    <div>
                        <label class="block text-sm font-semibold mb-2 text-primary">📊 Format Output</label>
                        <div class="flex gap-4">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="format" value="hex" <?php echo (!isset($_POST['format']) || $_POST['format'] === 'hex') ? 'checked' : ''; ?> class="w-4 h-4">
                                <span class="text-sm">Hexadecimal</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="format" value="bin" <?php echo (isset($_POST['format']) && $_POST['format'] === 'bin') ? 'checked' : ''; ?> class="w-4 h-4">
                                <span class="text-sm">Binary</span>
                            </label>
                        </div>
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
                <h3 class="font-bold text-primary mb-3">ℹ️ Tentang XOR</h3>
                <p class="text-sm text-gray-400 mb-3">XOR (exclusive OR) adalah operasi bitwise yang menghasilkan 1 jika bit berbeda, dan 0 jika sama.</p>
                <div class="space-y-2 text-xs text-gray-500 font-mono">
                    <p><strong>Truth Table:</strong></p>
                    <p>0 XOR 0 = 0</p>
                    <p>0 XOR 1 = 1</p>
                    <p>1 XOR 0 = 1</p>
                    <p>1 XOR 1 = 0</p>
                </div>
            </div>
            
            <div class="glass rounded-lg p-6 border border-gray-700">
                <h3 class="font-bold text-neon mb-3">💡 Tips</h3>
                <ul class="text-xs text-gray-400 space-y-1 list-disc list-inside">
                    <li>Gunakan key yang panjang</li>
                    <li>Key diulang untuk match panjang</li>
                    <li>Hex cocok untuk transfer data</li>
                    <li>Binary untuk visualisasi bit</li>
                </ul>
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
                        <p id="result-text" class="break-all"><?php echo htmlspecialchars($result); ?></p>
                    </div>
                    <button onclick="copyToClipboard('result-text', '<?php echo htmlspecialchars($result); ?>')" 
                            class="px-4 py-2 bg-primary bg-opacity-20 border border-primary rounded-lg text-primary hover:bg-opacity-30 transition text-sm font-semibold">
                        📋 Copy Hasil
                    </button>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
    
    <!-- Conversion Tools -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="glass rounded-lg p-6 border border-gray-700">
            <h3 class="font-bold mb-3 text-primary">🔄 Text → Hex</h3>
            <input type="text" id="text-to-hex-input" placeholder="Masukkan teks..." 
                   class="w-full px-4 py-2 rounded-lg bg-cardbg border border-gray-600 mb-2">
            <div id="text-to-hex-output" class="code-block text-sm"></div>
        </div>
        
        <div class="glass rounded-lg p-6 border border-gray-700">
            <h3 class="font-bold mb-3 text-neon">🔄 Hex → Text</h3>
            <input type="text" id="hex-to-text-input" placeholder="Masukkan hex (spasi-separated)..." 
                   class="w-full px-4 py-2 rounded-lg bg-cardbg border border-gray-600 mb-2">
            <div id="hex-to-text-output" class="code-block text-sm"></div>
        </div>
    </div>
</div>

<script>
// Text to Hex converter
document.getElementById('text-to-hex-input').addEventListener('input', function() {
    let result = '';
    for (let i = 0; i < this.value.length; i++) {
        result += this.value.charCodeAt(i).toString(16).padStart(2, '0') + ' ';
    }
    document.getElementById('text-to-hex-output').textContent = result.trim() || '(hasil akan muncul di sini)';
});

// Hex to Text converter
document.getElementById('hex-to-text-input').addEventListener('input', function() {
    try {
        let parts = this.value.trim().split(/\s+/);
        let result = '';
        for (let hex of parts) {
            if (hex.length > 0) {
                result += String.fromCharCode(parseInt(hex, 16));
            }
        }
        document.getElementById('hex-to-text-output').textContent = result || '(hasil akan muncul di sini)';
    } catch (e) {
        document.getElementById('hex-to-text-output').textContent = 'Error: Format tidak valid';
    }
});
</script>
