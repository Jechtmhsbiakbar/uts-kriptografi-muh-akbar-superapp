<?php
/**
 * BASE64 ENCODER DECODER PAGE
 * Encode dan decode Base64
 */

$result = '';
$error = '';
$method = '';

// Proses form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $text = isset($_POST['text']) ? $_POST['text'] : '';
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    
    if (empty($text)) {
        $error = 'Input tidak boleh kosong';
    } elseif (!in_array($action, ['encode', 'decode'])) {
        $error = 'Aksi tidak valid';
    } else {
        if ($action === 'encode') {
            $method = 'Encode';
            $result = base64_encode($text);
        } else {
            $method = 'Decode';
            $decoded = base64_decode($text, true);
            
            if ($decoded === false) {
                $error = 'Input bukan Base64 yang valid';
            } else {
                $result = $decoded;
            }
        }
    }
}
?>

<div class="space-y-6">
    <!-- Page Header -->
    <div class="mb-8">
        <h2 class="text-3xl font-bold mb-2 glow-text">Base64 Encoder/Decoder</h2>
        <p class="text-gray-400">Encode dan decode teks menggunakan Base64 untuk transmisi data aman</p>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Form Section -->
        <div class="lg:col-span-2">
            <div class="glass rounded-lg p-6 border border-gray-700">
                <form method="POST" class="space-y-6">
                    <!-- Input -->
                    <div>
                        <label class="block text-sm font-semibold mb-2 text-primary">📝 Input</label>
                        <textarea name="text" 
                                  class="w-full px-4 py-3 rounded-lg bg-cardbg border border-gray-600 focus:border-primary focus:ring-1 focus:ring-primary resize-none" 
                                  rows="5" 
                                  placeholder="Masukkan teks untuk di-encode atau Base64 untuk di-decode..."><?php echo htmlspecialchars($_POST['text'] ?? ''); ?></textarea>
                        <p class="text-xs text-gray-500 mt-2" id="char-count">Karakter: 0</p>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="grid grid-cols-2 gap-4">
                        <button type="submit" name="action" value="encode" 
                                class="w-full px-6 py-3 bg-gradient-to-r from-yellow-500 to-amber-500 rounded-lg font-semibold btn-neon hover:shadow-lg hover:shadow-yellow-500/50">
                            📝 Encode
                        </button>
                        <button type="submit" name="action" value="decode" 
                                class="w-full px-6 py-3 bg-gradient-to-r from-orange-500 to-red-500 rounded-lg font-semibold btn-neon hover:shadow-lg hover:shadow-orange-500/50">
                            📖 Decode
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Info Section -->
        <div class="space-y-4">
            <div class="glass rounded-lg p-6 border border-gray-700">
                <h3 class="font-bold text-primary mb-3">ℹ️ Base64</h3>
                <p class="text-sm text-gray-400 mb-3">Base64 adalah encoding scheme yang mengkonversi binary data menjadi format teks ASCII.</p>
                <div class="space-y-2 text-xs text-gray-500">
                    <p><strong>Charset:</strong> A-Z, a-z, 0-9, +, /, =</p>
                    <p><strong>Output:</strong> ~33% lebih besar</p>
                    <p><strong>Use:</strong> Email, JSON, data transfer</p>
                </div>
            </div>
            
            <div class="glass rounded-lg p-6 border border-gray-700">
                <h3 class="font-bold text-neon mb-3">💡 Karakteristik</h3>
                <ul class="text-xs text-gray-400 space-y-1 list-disc list-inside">
                    <li>Reversible (bukan encryption)</li>
                    <li>Portable format</li>
                    <li>Text-safe encoding</li>
                    <li>Standard UTF-7</li>
                </ul>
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
            <div class="code-block mb-4 break-all max-h-64 overflow-y-auto">
                <p id="result-text"><?php echo htmlspecialchars($result); ?></p>
            </div>
            <button onclick="copyToClipboard('result-text', '<?php echo htmlspecialchars($result); ?>')" 
                    class="px-4 py-2 bg-primary bg-opacity-20 border border-primary rounded-lg text-primary hover:bg-opacity-30 transition text-sm font-semibold">
                📋 Copy Hasil
            </button>
        </div>
    <?php endif; ?>
    
    <!-- Common Base64 Values -->
    <div class="glass rounded-lg p-6 border border-gray-700">
        <h3 class="font-bold mb-4 text-primary">📊 Referensi Base64</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-600">
                        <th class="text-left py-2 px-3 text-gray-400">Teks</th>
                        <th class="text-left py-2 px-3 text-gray-400">Base64</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $samples = [
                        'Hello',
                        'World',
                        'Base64',
                        'Security',
                        'Crypto'
                    ];
                    foreach ($samples as $sample):
                        $encoded = base64_encode($sample);
                    ?>
                        <tr class="border-b border-gray-700 hover:bg-cardbg transition">
                            <td class="py-2 px-3 font-mono text-primary"><?php echo $sample; ?></td>
                            <td class="py-2 px-3 text-gray-400 font-mono text-xs"><?php echo $encoded; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Batch Converter -->
    <div class="glass rounded-lg p-6 border border-gray-700">
        <h3 class="font-bold mb-4 text-primary">🔄 Multi-Converter</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h4 class="font-semibold text-primary mb-3">Text → Base64</h4>
                <input type="text" id="text-input" placeholder="Input teks..." 
                       class="w-full px-4 py-2 rounded-lg bg-cardbg border border-gray-600 mb-2">
                <div id="text-output" class="code-block text-sm"></div>
            </div>
            
            <div>
                <h4 class="font-semibold text-neon mb-3">Base64 → Text</h4>
                <input type="text" id="base64-input" placeholder="Input Base64..." 
                       class="w-full px-4 py-2 rounded-lg bg-cardbg border border-gray-600 mb-2">
                <div id="base64-output" class="code-block text-sm"></div>
            </div>
        </div>
    </div>
</div>

<script>
// Update karakter count
document.querySelector('textarea[name="text"]').addEventListener('input', function() {
    document.getElementById('char-count').textContent = 'Karakter: ' + this.value.length;
});

// Text to Base64 converter
document.getElementById('text-input').addEventListener('input', function() {
    if (this.value) {
        const encoded = btoa(unescape(encodeURIComponent(this.value)));
        document.getElementById('text-output').textContent = encoded;
    } else {
        document.getElementById('text-output').textContent = '(hasil akan muncul di sini)';
    }
});

// Base64 to Text converter
document.getElementById('base64-input').addEventListener('input', function() {
    try {
        if (this.value) {
            const decoded = decodeURIComponent(escape(atob(this.value)));
            document.getElementById('base64-output').textContent = decoded;
        } else {
            document.getElementById('base64-output').textContent = '(hasil akan muncul di sini)';
        }
    } catch (e) {
        document.getElementById('base64-output').textContent = 'Error: Base64 tidak valid';
    }
});

// Initial
document.querySelector('textarea[name="text"]').dispatchEvent(new Event('input'));
</script>
