<?php
/**
 * SHA-256 HASH GENERATOR PAGE
 * Generate dan compare hash SHA-256, SHA-1, MD5
 */

$result = '';
$error = '';
$method = '';

// Proses form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize input
    $text = isset($_POST['text']) ? trim($_POST['text']) : '';
    $hash_method = isset($_POST['method']) ? $_POST['method'] : 'sha256';
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    
    // Validasi
    if (empty($text) && $action !== 'compare') {
        $error = 'Teks tidak boleh kosong';
    } elseif (!in_array($hash_method, ['sha256', 'sha1', 'md5'])) {
        $error = 'Metode hash tidak valid';
    } else {
        // Proses
        if ($action === 'generate') {
            $method = 'Generate';
            
            // Generate hash sesuai metode
            if ($hash_method === 'sha256') {
                $result = hash('sha256', $text);
            } elseif ($hash_method === 'sha1') {
                $result = hash('sha1', $text);
            } elseif ($hash_method === 'md5') {
                $result = md5($text);
            }
        } elseif ($action === 'compare') {
            // Compare hash
            $compare_text = isset($_POST['compare_text']) ? trim($_POST['compare_text']) : '';
            $compare_hash = isset($_POST['compare_hash']) ? trim($_POST['compare_hash']) : '';
            
            if (empty($compare_text) || empty($compare_hash)) {
                $error = 'Teks dan hash tidak boleh kosong';
            } else {
                $method = 'Compare';
                
                // Generate hash dari teks
                if ($hash_method === 'sha256') {
                    $generated = hash('sha256', $compare_text);
                } elseif ($hash_method === 'sha1') {
                    $generated = hash('sha1', $compare_text);
                } elseif ($hash_method === 'md5') {
                    $generated = md5($compare_text);
                }
                
                // Bandingkan (case-insensitive)
                $match = strtolower($generated) === strtolower($compare_hash);
                $result = $match ? '✓ MATCH - Hash cocok!' : '✗ NOT MATCH - Hash tidak cocok!';
            }
        }
    }
}
?>

<div class="space-y-6">
    <!-- Page Header -->
    <div class="mb-8">
        <h2 class="text-3xl font-bold mb-2 glow-text">SHA-256 Hash Generator</h2>
        <p class="text-gray-400">Generate dan bandingkan hash menggunakan SHA-256, SHA-1, atau MD5</p>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Form Section -->
        <div class="lg:col-span-2">
            <div class="glass rounded-lg p-6 border border-gray-700">
                <form method="POST" class="space-y-6">
                    <!-- Nav Tabs -->
                    <div class="flex gap-2 border-b border-gray-700 -mx-6 px-6">
                        <button type="button" class="px-4 py-3 border-b-2 border-primary text-primary font-semibold tab-button" data-tab="generate">
                            🔐 Generate
                        </button>
                        <button type="button" class="px-4 py-3 border-b-2 border-transparent text-gray-400 hover:text-gray-300 tab-button" data-tab="compare">
                            🔍 Compare
                        </button>
                    </div>
                    
                    <!-- Generate Tab -->
                    <div id="tab-generate" class="tab-content space-y-4">
                        <div>
                            <label class="block text-sm font-semibold mb-2 text-primary">📝 Teks Input</label>
                            <textarea name="text" 
                                      class="w-full px-4 py-3 rounded-lg bg-cardbg border border-gray-600 focus:border-primary focus:ring-1 focus:ring-primary resize-none" 
                                      rows="4" 
                                      placeholder="Masukkan teks untuk di-hash..."><?php echo htmlspecialchars($_POST['text'] ?? ''); ?></textarea>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold mb-2 text-primary">🔍 Metode Hash</label>
                            <div class="grid grid-cols-3 gap-2">
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="radio" name="method" value="sha256" <?php echo (!isset($_POST['method']) || $_POST['method'] === 'sha256') ? 'checked' : ''; ?> class="w-4 h-4">
                                    <span class="text-sm">SHA-256</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="radio" name="method" value="sha1" <?php echo (isset($_POST['method']) && $_POST['method'] === 'sha1') ? 'checked' : ''; ?> class="w-4 h-4">
                                    <span class="text-sm">SHA-1</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="radio" name="method" value="md5" <?php echo (isset($_POST['method']) && $_POST['method'] === 'md5') ? 'checked' : ''; ?> class="w-4 h-4">
                                    <span class="text-sm">MD5</span>
                                </label>
                            </div>
                        </div>
                        
                        <button type="submit" name="action" value="generate" 
                                class="w-full px-6 py-3 bg-gradient-to-r from-primary to-cyberblue rounded-lg font-semibold btn-neon hover:neon-glow">
                            🔐 Generate Hash
                        </button>
                    </div>
                    
                    <!-- Compare Tab -->
                    <div id="tab-compare" class="tab-content space-y-4" style="display: none;">
                        <div>
                            <label class="block text-sm font-semibold mb-2 text-primary">📝 Teks</label>
                            <textarea name="compare_text" 
                                      class="w-full px-4 py-3 rounded-lg bg-cardbg border border-gray-600 focus:border-primary focus:ring-1 focus:ring-primary resize-none" 
                                      rows="3" 
                                      placeholder="Masukkan teks untuk diverifikasi..."><?php echo htmlspecialchars($_POST['compare_text'] ?? ''); ?></textarea>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold mb-2 text-neon">🔐 Hash untuk Dibandingkan</label>
                            <textarea name="compare_hash" 
                                      class="w-full px-4 py-3 rounded-lg bg-cardbg border border-gray-600 focus:border-primary focus:ring-1 focus:ring-primary resize-none" 
                                      rows="3" 
                                      placeholder="Masukkan hash yang akan dibandingkan..."><?php echo htmlspecialchars($_POST['compare_hash'] ?? ''); ?></textarea>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold mb-2 text-primary">🔍 Metode</label>
                            <div class="grid grid-cols-3 gap-2">
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="radio" name="method" value="sha256" <?php echo (!isset($_POST['method']) || $_POST['method'] === 'sha256') ? 'checked' : ''; ?> class="w-4 h-4">
                                    <span class="text-sm">SHA-256</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="radio" name="method" value="sha1" <?php echo (isset($_POST['method']) && $_POST['method'] === 'sha1') ? 'checked' : ''; ?> class="w-4 h-4">
                                    <span class="text-sm">SHA-1</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="radio" name="method" value="md5" <?php echo (isset($_POST['method']) && $_POST['method'] === 'md5') ? 'checked' : ''; ?> class="w-4 h-4">
                                    <span class="text-sm">MD5</span>
                                </label>
                            </div>
                        </div>
                        
                        <button type="submit" name="action" value="compare" 
                                class="w-full px-6 py-3 bg-gradient-to-r from-neon to-purple-600 rounded-lg font-semibold btn-neon hover:neon-glow-purple">
                            🔍 Compare Hash
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Info Section -->
        <div class="space-y-4">
            <div class="glass rounded-lg p-6 border border-gray-700">
                <h3 class="font-bold text-primary mb-3">ℹ️ Tentang Hash</h3>
                <p class="text-sm text-gray-400 mb-3">Hash adalah fungsi yang mengkonversi data apapun menjadi string unik dengan panjang tetap.</p>
                <div class="space-y-2 text-xs text-gray-500">
                    <p><strong>SHA-256:</strong> 64 karakter hex</p>
                    <p><strong>SHA-1:</strong> 40 karakter hex</p>
                    <p><strong>MD5:</strong> 32 karakter hex</p>
                </div>
            </div>
            
            <div class="glass rounded-lg p-6 border border-gray-700">
                <h3 class="font-bold text-neon mb-3">💡 Properties</h3>
                <ul class="text-xs text-gray-400 space-y-1 list-disc list-inside">
                    <li>Deterministic</li>
                    <li>One-way function</li>
                    <li>Fixed output size</li>
                    <li>Collision resistant</li>
                    <li>Avalanche effect</li>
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
                    
                    <?php if (strpos($result, 'MATCH') !== false || strpos($result, 'NOT MATCH') !== false): ?>
                        <!-- Compare Result -->
                        <div class="px-4 py-6 rounded-lg border-2 text-center <?php echo strpos($result, 'MATCH') === false ? 'border-red-700 bg-red-900 bg-opacity-20' : 'border-green-700 bg-green-900 bg-opacity-20'; ?>">
                            <p class="text-2xl font-bold <?php echo strpos($result, 'MATCH') === false ? 'text-red-400' : 'text-green-400'; ?>">
                                <?php echo htmlspecialchars($result); ?>
                            </p>
                        </div>
                    <?php else: ?>
                        <!-- Hash Result -->
                        <div class="code-block mb-4 break-all">
                            <p id="result-text"><?php echo htmlspecialchars($result); ?></p>
                        </div>
                        <button onclick="copyToClipboard('result-text', '<?php echo htmlspecialchars($result); ?>')" 
                                class="px-4 py-2 bg-primary bg-opacity-20 border border-primary rounded-lg text-primary hover:bg-opacity-30 transition text-sm font-semibold">
                            📋 Copy Hash
                        </button>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
    
    <!-- Hash Lookup Table -->
    <div class="glass rounded-lg p-6 border border-gray-700">
        <h3 class="font-bold mb-4 text-primary">📊 Hash Lookup Tabel</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-600">
                        <th class="text-left py-2 px-3 text-gray-400">Teks</th>
                        <th class="text-left py-2 px-3 text-gray-400">SHA-256</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $samples = ['Hello', 'World', 'Password', 'Admin123'];
                    foreach ($samples as $sample):
                        $hash = hash('sha256', $sample);
                    ?>
                        <tr class="border-b border-gray-700 hover:bg-cardbg transition">
                            <td class="py-2 px-3 font-mono text-primary"><?php echo $sample; ?></td>
                            <td class="py-2 px-3 text-gray-400 font-mono text-xs truncate" title="<?php echo $hash; ?>"><?php echo substr($hash, 0, 32); ?>...</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
// Tab switching
document.querySelectorAll('.tab-button').forEach(button => {
    button.addEventListener('click', function() {
        const tab = this.getAttribute('data-tab');
        
        // Hide all tabs
        document.querySelectorAll('.tab-content').forEach(content => {
            content.style.display = 'none';
        });
        
        // Remove active state from all buttons
        document.querySelectorAll('.tab-button').forEach(btn => {
            btn.classList.remove('border-primary', 'text-primary');
            btn.classList.add('border-transparent', 'text-gray-400');
        });
        
        // Show selected tab
        document.getElementById('tab-' + tab).style.display = 'block';
        
        // Add active state to clicked button
        this.classList.add('border-primary', 'text-primary');
        this.classList.remove('border-transparent', 'text-gray-400');
    });
});
</script>
