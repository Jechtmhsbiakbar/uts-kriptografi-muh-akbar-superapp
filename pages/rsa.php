<?php
/**
 * RSA ENCRYPTION PAGE
 * Generate RSA keys, encrypt, dan decrypt
 */

$result = '';
$error = '';
$success = '';
$keys_path = dirname(dirname(__FILE__)) . '/keys';
$public_key_file = $keys_path . '/public_key.pem';
$private_key_file = $keys_path . '/private_key.pem';

// Pastikan folder keys ada
if (!is_dir($keys_path)) {
    mkdir($keys_path, 0755, true);
}

// Proses form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    
    if ($action === 'generate') {
        // Generate RSA keys
        $config = [
            'private_key_bits' => 2048,
            'private_key_type' => OPENSSL_KEYTYPE_RSA,
        ];
        
        $res = openssl_pkey_new($config);
        
        if ($res === false) {
            $error = 'Gagal generate keys: ' . openssl_error_string();
        } else {
            openssl_pkey_export($res, $privateKey);
            $publicKey = openssl_pkey_get_details($res);
            $publicKey = $publicKey['key'];
            
            // Simpan keys
            if (file_put_contents($private_key_file, $privateKey) && file_put_contents($public_key_file, $publicKey)) {
                $success = '✓ RSA Keys berhasil di-generate dan disimpan!';
                chmod($private_key_file, 0600);
                chmod($public_key_file, 0644);
            } else {
                $error = 'Gagal menyimpan keys ke file';
            }
        }
    } 
    elseif ($action === 'encrypt') {
        // Encrypt
        $plaintext = isset($_POST['plaintext']) ? trim($_POST['plaintext']) : '';
        
        if (empty($plaintext)) {
            $error = 'Teks tidak boleh kosong';
        } elseif (!file_exists($public_key_file)) {
            $error = 'Public key tidak ditemukan. Silakan generate terlebih dahulu.';
        } else {
            $publicKey = file_get_contents($public_key_file);
            $encrypted = '';
            
            if (openssl_public_encrypt($plaintext, $encrypted, $publicKey)) {
                $result = base64_encode($encrypted);
            } else {
                $error = 'Gagal encrypt: ' . openssl_error_string();
            }
        }
    }
    elseif ($action === 'decrypt') {
        // Decrypt
        $ciphertext = isset($_POST['ciphertext']) ? trim($_POST['ciphertext']) : '';
        
        if (empty($ciphertext)) {
            $error = 'Ciphertext tidak boleh kosong';
        } elseif (!file_exists($private_key_file)) {
            $error = 'Private key tidak ditemukan. Silakan generate terlebih dahulu.';
        } else {
            $privateKey = file_get_contents($private_key_file);
            $decrypted = '';
            
            try {
                $encrypted = base64_decode($ciphertext);
                if (openssl_private_decrypt($encrypted, $decrypted, $privateKey)) {
                    $result = $decrypted;
                } else {
                    $error = 'Gagal decrypt: ' . openssl_error_string();
                }
            } catch (Exception $e) {
                $error = 'Error: ' . $e->getMessage();
            }
        }
    }
}

// Check apakah keys sudah ada
$keys_exist = file_exists($public_key_file) && file_exists($private_key_file);
?>

<div class="space-y-6">
    <!-- Page Header -->
    <div class="mb-8">
        <h2 class="text-3xl font-bold mb-2 glow-text">RSA Encryption</h2>
        <p class="text-gray-400">Enkripsi asimetrik RSA dengan generate, simpan, dan decrypt key pair</p>
    </div>
    
    <!-- Status Banner -->
    <div class="glass rounded-lg p-4 border <?php echo $keys_exist ? 'border-green-700 bg-green-900 bg-opacity-20' : 'border-yellow-700 bg-yellow-900 bg-opacity-20'; ?>">
        <p class="<?php echo $keys_exist ? 'text-green-400' : 'text-yellow-400'; ?>">
            <strong><?php echo $keys_exist ? '✓ Keys Ready' : '⚠ Generate Keys First'; ?></strong>
        </p>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Generate Keys -->
            <div class="glass rounded-lg p-6 border border-gray-700">
                <h3 class="text-lg font-bold mb-4 text-primary">🔑 Generate RSA Keys</h3>
                <p class="text-sm text-gray-400 mb-4">Buat pair RSA keys (public dan private) untuk enkripsi/dekripsi</p>
                <form method="POST">
                    <input type="hidden" name="action" value="generate">
                    <button type="submit" 
                            class="w-full px-6 py-3 bg-gradient-to-r from-red-500 to-orange-500 rounded-lg font-semibold btn-neon hover:shadow-lg hover:shadow-red-500/50">
                        🔐 Generate 2048-bit RSA Keys
                    </button>
                </form>
                <p class="text-xs text-gray-500 mt-3">Proses ini akan membuat public.pem dan private.pem di folder /keys</p>
            </div>
            
            <!-- View Existing Keys -->
            <?php if ($keys_exist): ?>
            <div class="glass rounded-lg p-6 border border-green-700 bg-green-900 bg-opacity-10">
                <h3 class="text-lg font-bold mb-4 text-green-400">📂 Keys yang Tersedia</h3>
                
                <!-- Public Key Preview -->
                <div class="mb-6">
                    <label class="block text-sm font-semibold mb-2 text-primary">Public Key (public_key.pem)</label>
                    <div class="code-block max-h-24 overflow-y-auto text-xs">
                        <p><?php 
                            $pubKey = file_get_contents($public_key_file);
                            $lines = explode("\n", $pubKey);
                            echo htmlspecialchars($lines[0]); // -----BEGIN PUBLIC KEY-----
                            echo "\n<span class='text-gray-500'>... (" . (count($lines)-2) . " baris) ...</span>\n";
                            echo htmlspecialchars(end($lines)); // -----END PUBLIC KEY-----
                        ?></p>
                    </div>
                    <button type="button" onclick="toggleKeyView('public')" class="mt-2 text-xs px-3 py-1 bg-primary bg-opacity-20 border border-primary rounded text-primary hover:bg-opacity-30">
                        👁️ View Full
                    </button>
                    <div id="public-key-full" style="display:none;" class="code-block max-h-40 overflow-y-auto text-xs mt-2">
                        <p><?php echo htmlspecialchars($pubKey); ?></p>
                    </div>
                </div>
                
                <!-- Private Key Preview -->
                <div>
                    <label class="block text-sm font-semibold mb-2 text-neon">Private Key (private_key.pem) 🔐</label>
                    <div class="code-block max-h-24 overflow-y-auto text-xs">
                        <p><?php 
                            $privKey = file_get_contents($private_key_file);
                            $lines = explode("\n", $privKey);
                            echo htmlspecialchars($lines[0]); // -----BEGIN RSA PRIVATE KEY-----
                            echo "\n<span class='text-red-500'>... (RAHASIA) ...</span>\n";
                            echo htmlspecialchars(end($lines)); // -----END RSA PRIVATE KEY-----
                        ?></p>
                    </div>
                    <button type="button" onclick="toggleKeyView('private')" class="mt-2 text-xs px-3 py-1 bg-red-600 bg-opacity-20 border border-red-600 rounded text-red-400 hover:bg-opacity-30">
                        🔓 View Full (Hati-hati!)
                    </button>
                    <div id="private-key-full" style="display:none;" class="code-block max-h-40 overflow-y-auto text-xs mt-2">
                        <p><?php echo htmlspecialchars($privKey); ?></p>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Encrypt / Decrypt Tabs -->
            <div class="glass rounded-lg p-6 border border-gray-700">
                <!-- Nav Tabs -->
                <div class="flex gap-2 border-b border-gray-700 -mx-6 px-6 mb-6">
                    <button type="button" class="px-4 py-3 border-b-2 border-primary text-primary font-semibold tab-button" data-tab="encrypt">
                        🔒 Encrypt
                    </button>
                    <button type="button" class="px-4 py-3 border-b-2 border-transparent text-gray-400 hover:text-gray-300 tab-button" data-tab="decrypt">
                        🔓 Decrypt
                    </button>
                </div>
                
                <!-- Encrypt Tab -->
                <div id="tab-encrypt" class="tab-content space-y-4">
                    <form method="POST" class="space-y-4">
                        <div>
                            <label class="block text-sm font-semibold mb-2 text-primary">📝 Plaintext</label>
                            <textarea name="plaintext" 
                                      class="w-full px-4 py-3 rounded-lg bg-cardbg border border-gray-600 focus:border-primary focus:ring-1 focus:ring-primary resize-none" 
                                      rows="4" 
                                      placeholder="Masukkan teks yang ingin dienkripsi (max 190 bytes untuk 2048-bit RSA)..."><?php echo htmlspecialchars($_POST['plaintext'] ?? ''); ?></textarea>
                            <p class="text-xs text-gray-500 mt-1">Max 190 karakter untuk 2048-bit RSA</p>
                        </div>
                        <button type="submit" name="action" value="encrypt" 
                                class="w-full px-6 py-3 bg-gradient-to-r from-primary to-cyberblue rounded-lg font-semibold btn-neon hover:neon-glow">
                            🔒 Encrypt
                        </button>
                    </form>
                </div>
                
                <!-- Decrypt Tab -->
                <div id="tab-decrypt" class="tab-content space-y-4" style="display: none;">
                    <form method="POST" class="space-y-4">
                        <div>
                            <label class="block text-sm font-semibold mb-2 text-neon">🔐 Ciphertext (Base64)</label>
                            <textarea name="ciphertext" 
                                      class="w-full px-4 py-3 rounded-lg bg-cardbg border border-gray-600 focus:border-primary focus:ring-1 focus:ring-primary resize-none" 
                                      rows="4" 
                                      placeholder="Masukkan ciphertext dalam format Base64..."><?php echo htmlspecialchars($_POST['ciphertext'] ?? ''); ?></textarea>
                        </div>
                        <button type="submit" name="action" value="decrypt" 
                                class="w-full px-6 py-3 bg-gradient-to-r from-neon to-purple-600 rounded-lg font-semibold btn-neon hover:neon-glow-purple">
                            🔓 Decrypt
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Info & Keys Section -->
        <div class="space-y-4">
            <div class="glass rounded-lg p-6 border border-gray-700">
                <h3 class="font-bold text-primary mb-3">ℹ️ Tentang RSA</h3>
                <p class="text-sm text-gray-400 mb-3">RSA adalah enkripsi asimetrik menggunakan sepasang keys (public & private).</p>
                <div class="space-y-2 text-xs text-gray-500">
                    <p><strong>Public Key:</strong> Untuk enkripsi</p>
                    <p><strong>Private Key:</strong> Untuk dekripsi</p>
                    <p class="mt-2">Hanya pemilik private key yang bisa dekripsi.</p>
                </div>
            </div>
            
            <!-- Keys Info -->
            <div class="glass rounded-lg p-6 border border-gray-700">
                <h3 class="font-bold text-neon mb-3">📁 Keys Status</h3>
                <div class="space-y-2 text-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-gray-400">Public Key:</span>
                        <span class="<?php echo file_exists($public_key_file) ? 'text-green-400' : 'text-red-400'; ?>">
                            <?php echo file_exists($public_key_file) ? '✓ Ada' : '✗ Tidak'; ?>
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-400">Private Key:</span>
                        <span class="<?php echo file_exists($private_key_file) ? 'text-green-400' : 'text-red-400'; ?>">
                            <?php echo file_exists($private_key_file) ? '✓ Ada' : '✗ Tidak'; ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Messages -->
    <?php if (!empty($success)): ?>
        <div class="glass rounded-lg p-4 border border-green-700 bg-green-900 bg-opacity-20 text-green-400">
            <?php echo $success; ?>
        </div>
    <?php endif; ?>
    
    <?php if (!empty($error)): ?>
        <div class="glass rounded-lg p-4 border border-red-700 bg-red-900 bg-opacity-20 text-red-400">
            ⚠️ <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>
    
    <!-- Result Section -->
    <?php if (!empty($result)): ?>
        <div class="glass rounded-lg p-6 border border-gray-700">
            <h3 class="text-lg font-bold mb-4 text-primary">📤 Hasil</h3>
            <div class="code-block mb-4 break-all">
                <p id="result-text"><?php echo htmlspecialchars($result); ?></p>
            </div>
            <button onclick="copyToClipboard('result-text', '<?php echo htmlspecialchars($result); ?>')" 
                    class="px-4 py-2 bg-primary bg-opacity-20 border border-primary rounded-lg text-primary hover:bg-opacity-30 transition text-sm font-semibold">
                📋 Copy Hasil
            </button>
        </div>
    <?php endif; ?>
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

// Toggle key view
function toggleKeyView(keyType) {
    const element = document.getElementById(keyType + '-key-full');
    const button = event.target;
    
    if (element.style.display === 'none') {
        element.style.display = 'block';
        button.textContent = '👁️ Hide Key';
    } else {
        element.style.display = 'none';
        button.textContent = keyType === 'public' ? '👁️ View Full' : '🔓 View Full (Hati-hati!)';
    }
}
</script>
