<?php
/**
 * VIGENERE CIPHER PAGE
 * Polyalphabetic cipher dengan keyword
 */

$result = '';
$error = '';
$method = '';

// Sanitize string
function sanitizeText($text) {
    return preg_replace('/[^a-zA-Z]/', '', $text);
}

// Vigenere Encrypt
function vigenereEncrypt($plaintext, $key) {
    $plaintext = strtoupper(sanitizeText($plaintext));
    $key = strtoupper(sanitizeText($key));
    $result = '';
    $keyLen = strlen($key);
    $keyIndex = 0;
    
    for ($i = 0; $i < strlen($plaintext); $i++) {
        $char = $plaintext[$i];
        
        if (ctype_alpha($char)) {
            $charPos = ord($char) - 65;
            $keyChar = ord($key[$keyIndex % $keyLen]) - 65;
            $encrypted = chr(((($charPos + $keyChar) % 26) + 65));
            $result .= $encrypted;
            $keyIndex++;
        }
    }
    
    return $result;
}

// Vigenere Decrypt
function vigenereDecrypt($ciphertext, $key) {
    $ciphertext = strtoupper(sanitizeText($ciphertext));
    $key = strtoupper(sanitizeText($key));
    $result = '';
    $keyLen = strlen($key);
    $keyIndex = 0;
    
    for ($i = 0; $i < strlen($ciphertext); $i++) {
        $char = $ciphertext[$i];
        
        if (ctype_alpha($char)) {
            $charPos = ord($char) - 65;
            $keyChar = ord($key[$keyIndex % $keyLen]) - 65;
            $decrypted = chr(((($charPos - $keyChar + 26) % 26) + 65));
            $result .= $decrypted;
            $keyIndex++;
        }
    }
    
    return $result;
}

// Proses form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $text = isset($_POST['text']) ? trim($_POST['text']) : '';
    $key = isset($_POST['key']) ? trim($_POST['key']) : '';
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    
    if (empty($text)) {
        $error = 'Teks tidak boleh kosong';
    } elseif (empty($key)) {
        $error = 'Key tidak boleh kosong';
    } elseif (!in_array($action, ['encrypt', 'decrypt'])) {
        $error = 'Aksi tidak valid';
    } else {
        // Validasi key hanya huruf
        if (!preg_match('/^[a-zA-Z]+$/', $key)) {
            $error = 'Key hanya boleh mengandung huruf (A-Z)';
        } else {
            $method = $action === 'encrypt' ? 'Enkripsi' : 'Dekripsi';
            
            if ($action === 'encrypt') {
                $result = vigenereEncrypt($text, $key);
            } else {
                $result = vigenereDecrypt($text, $key);
            }
        }
    }
}
?>

<div class="space-y-6">
    <!-- Page Header -->
    <div class="mb-8">
        <h2 class="text-3xl font-bold mb-2 glow-text">Vigenere Cipher</h2>
        <p class="text-gray-400">Polyalphabetic cipher dengan keyword untuk enkripsi substitusi lebih aman dari Caesar</p>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Form Section -->
        <div class="lg:col-span-2">
            <div class="glass rounded-lg p-6 border border-gray-700">
                <form method="POST" class="space-y-6">
                    <!-- Input Text -->
                    <div>
                        <label class="block text-sm font-semibold mb-2 text-primary">📝 Teks</label>
                        <textarea name="text" 
                                  class="w-full px-4 py-3 rounded-lg bg-cardbg border border-gray-600 focus:border-primary focus:ring-1 focus:ring-primary resize-none" 
                                  rows="4" 
                                  placeholder="Masukkan teks untuk dienkripsi atau didekripsi..."><?php echo htmlspecialchars($_POST['text'] ?? ''); ?></textarea>
                        <p class="text-xs text-gray-500 mt-2">Hanya huruf yang diproses, spasi dan angka diabaikan</p>
                    </div>
                    
                    <!-- Key -->
                    <div>
                        <label class="block text-sm font-semibold mb-2 text-primary">🔑 Key (Kata Kunci)</label>
                        <input type="text" name="key" 
                               class="w-full px-4 py-3 rounded-lg bg-cardbg border border-gray-600 focus:border-primary focus:ring-1 focus:ring-primary" 
                               placeholder="Masukkan key (contoh: SECRET, KEYWORD)"
                               value="<?php echo htmlspecialchars($_POST['key'] ?? ''); ?>">
                        <p class="text-xs text-gray-500 mt-2">Key diulang untuk setiap huruf dalam teks</p>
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
                <h3 class="font-bold text-primary mb-3">ℹ️ Tentang Vigenere</h3>
                <p class="text-sm text-gray-400 mb-3">Vigenere adalah cipher polyalphabetic yang menggunakan shift key yang berbeda untuk setiap huruf.</p>
                <div class="space-y-2 text-xs text-gray-500">
                    <p><strong>Key:</strong> Diulang sesuai panjang teks</p>
                    <p><strong>Shift:</strong> Berbeda per karakter</p>
                    <p><strong>Lebih aman:</strong> Dari Caesar Cipher</p>
                </div>
            </div>
            
            <div class="glass rounded-lg p-6 border border-gray-700">
                <h3 class="font-bold text-neon mb-3">📊 Contoh</h3>
                <div class="text-xs text-gray-400 space-y-2">
                    <p><strong>Plain:</strong> HELLO</p>
                    <p><strong>Key:</strong> SECRET</p>
                    <p><strong>Cipher:</strong> ZINQA</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Messages -->
    <?php if (!empty($error)): ?>
        <div class="glass rounded-lg p-4 border border-red-700 bg-red-900 bg-opacity-20 text-red-400">
            ⚠️ <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>
    
    <!-- Result Section -->
    <?php if (!empty($result)): ?>
        <div class="glass rounded-lg p-6 border border-gray-700">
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
    
    <!-- Vigenere Square Reference -->
    <div class="glass rounded-lg p-6 border border-gray-700">
        <h3 class="font-bold mb-4 text-primary">📊 Vigenere Square (5x5)</h3>
        <div class="overflow-x-auto text-xs">
            <table class="border-collapse border border-gray-600">
                <tr>
                    <td class="border border-gray-600 p-1 bg-cardbg">K\P</td>
                    <td class="border border-gray-600 p-1 bg-cardbg font-mono">A</td>
                    <td class="border border-gray-600 p-1 bg-cardbg font-mono">B</td>
                    <td class="border border-gray-600 p-1 bg-cardbg font-mono">C</td>
                    <td class="border border-gray-600 p-1 bg-cardbg font-mono">D</td>
                    <td class="border border-gray-600 p-1 bg-cardbg font-mono">E</td>
                </tr>
                <?php
                for ($i = 0; $i < 5; $i++) {
                    echo '<tr>';
                    echo '<td class="border border-gray-600 p-1 bg-cardbg font-mono">' . chr(65 + $i) . '</td>';
                    for ($j = 0; $j < 5; $j++) {
                        $char = chr(((($i + $j) % 26) + 65));
                        echo '<td class="border border-gray-600 p-1 font-mono text-gray-300">' . $char . '</td>';
                    }
                    echo '</tr>';
                }
                ?>
            </table>
        </div>
        <p class="text-xs text-gray-500 mt-3">Tabel di atas menunjukkan hasil shift untuk 5 karakter pertama</p>
    </div>
    
    <!-- How It Works -->
    <div class="glass rounded-lg p-6 border border-gray-700">
        <h3 class="font-bold mb-4 glow-text">📖 Cara Kerja</h3>
        <ol class="text-sm text-gray-300 space-y-2 list-decimal list-inside">
            <li>Panjang key diulang untuk setiap huruf dalam plaintext</li>
            <li>Setiap huruf plaintext di-shift sesuai nilai huruf key</li>
            <li>Huruf key 'A' = shift 0, 'B' = shift 1, dst</li>
            <li>Hasil shift diulang untuk alphabet 26 huruf</li>
            <li>Spasi dan karakter non-huruf diabaikan</li>
        </ol>
    </div>
</div>
