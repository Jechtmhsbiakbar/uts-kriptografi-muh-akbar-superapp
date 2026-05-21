<?php
/**
 * DIGITAL SIGNATURE PAGE
 * Sign dan verify pesan dengan RSA
 */

$result = '';
$error = '';
$success = '';
$keys_path = dirname(dirname(__FILE__)) . '/keys';
$public_key_file = $keys_path . '/public.pem';
$private_key_file = $keys_path . '/private.pem';
$public_key_file = $keys_path . '/public_key.pem';
$private_key_file = $keys_path . '/private_key.pem';

// Proses form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    
    if ($action === 'sign') {
        $message = isset($_POST['message']) ? trim($_POST['message']) : '';
        
        if (empty($message)) {
            $error = 'Pesan tidak boleh kosong';
        } elseif (!file_exists($private_key_file)) {
            $error = 'Private key tidak ditemukan. Silakan generate RSA keys terlebih dahulu.';
        } else {
            $privateKey = file_get_contents($private_key_file);
            $signature = '';
            
            if (openssl_sign($message, $signature, $privateKey, OPENSSL_ALGO_SHA256)) {
                $result = base64_encode($signature);
            } else {
                $error = 'Gagal sign pesan: ' . openssl_error_string();
            }
        }
    }
    elseif ($action === 'verify') {
        $message = isset($_POST['verify_message']) ? trim($_POST['verify_message']) : '';
        $signature = isset($_POST['signature']) ? trim($_POST['signature']) : '';
        
        if (empty($message)) {
            $error = 'Pesan tidak boleh kosong';
        } elseif (empty($signature)) {
            $error = 'Signature tidak boleh kosong';
        } elseif (!file_exists($public_key_file)) {
            $error = 'Public key tidak ditemukan. Silakan generate RSA keys terlebih dahulu.';
        } else {
            try {
                $publicKey = file_get_contents($public_key_file);
                $signatureBinary = base64_decode($signature);
                
                $isValid = openssl_verify($message, $signatureBinary, $publicKey, OPENSSL_ALGO_SHA256);
                
                if ($isValid === 1) {
                    $result = '✓ VALID - Pesan asli dan signature cocok!';
                    $result_type = 'success';
                } elseif ($isValid === 0) {
                    $result = '✗ INVALID - Pesan atau signature telah diubah!';
                    $result_type = 'invalid';
                } else {
                    $error = 'Error saat verify: ' . openssl_error_string();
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
        <h2 class="text-3xl font-bold mb-2 glow-text">Digital Signature</h2>
        <p class="text-gray-400">Sign dan verify pesan digital untuk memastikan authenticity dan integrity</p>
    </div>
    
    <!-- Status Banner -->
    <div class="glass rounded-lg p-4 border <?php echo $keys_exist ? 'border-green-700 bg-green-900 bg-opacity-20' : 'border-yellow-700 bg-yellow-900 bg-opacity-20'; ?>">
        <p class="<?php echo $keys_exist ? 'text-green-400' : 'text-yellow-400'; ?>">
            <strong><?php echo $keys_exist ? '✓ Keys Ready' : '⚠ Generate RSA Keys First'; ?></strong>
        </p>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Sign Message -->
            <div class="glass rounded-lg p-6 border border-gray-700">
                <h3 class="text-lg font-bold mb-4 text-primary">✍️ Sign Pesan</h3>
                <p class="text-sm text-gray-400 mb-4">Buat digital signature dari pesan menggunakan private key</p>
                
                <form method="POST" class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold mb-2 text-primary">📝 Pesan</label>
                        <textarea name="message" 
                                  class="w-full px-4 py-3 rounded-lg bg-cardbg border border-gray-600 focus:border-primary focus:ring-1 focus:ring-primary resize-none" 
                                  rows="4" 
                                  placeholder="Masukkan pesan yang ingin di-sign..."><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                    </div>
                    <button type="submit" name="action" value="sign" 
                            class="w-full px-6 py-3 bg-gradient-to-r from-green-500 to-emerald-500 rounded-lg font-semibold btn-neon hover:shadow-lg hover:shadow-green-500/50">
                        ✍️ Sign Pesan
                    </button>
                </form>
            </div>
            
            <!-- Verify Signature -->
            <div class="glass rounded-lg p-6 border border-gray-700">
                <h3 class="text-lg font-bold mb-4 text-neon">🔍 Verify Signature</h3>
                <p class="text-sm text-gray-400 mb-4">Verifikasi bahwa pesan belum diubah menggunakan public key</p>
                
                <form method="POST" class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold mb-2 text-primary">📝 Pesan Original</label>
                        <textarea name="verify_message" 
                                  class="w-full px-4 py-3 rounded-lg bg-cardbg border border-gray-600 focus:border-primary focus:ring-1 focus:ring-primary resize-none" 
                                  rows="3" 
                                  placeholder="Masukkan pesan original..."><?php echo htmlspecialchars($_POST['verify_message'] ?? ''); ?></textarea>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold mb-2 text-neon">🔐 Signature (Base64)</label>
                        <textarea name="signature" 
                                  class="w-full px-4 py-3 rounded-lg bg-cardbg border border-gray-600 focus:border-primary focus:ring-1 focus:ring-primary resize-none" 
                                  rows="3" 
                                  placeholder="Masukkan signature dalam format Base64..."><?php echo htmlspecialchars($_POST['signature'] ?? ''); ?></textarea>
                    </div>
                    
                    <button type="submit" name="action" value="verify" 
                            class="w-full px-6 py-3 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-lg font-semibold btn-neon hover:shadow-lg hover:shadow-blue-500/50">
                        🔍 Verify Signature
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Info Section -->
        <div class="space-y-4">
            <div class="glass rounded-lg p-6 border border-gray-700">
                <h3 class="font-bold text-primary mb-3">ℹ️ Digital Signature</h3>
                <p class="text-sm text-gray-400 mb-3">Teknologi untuk membuktikan authenticity dan integrity pesan.</p>
                <div class="space-y-2 text-xs text-gray-500">
                    <p><strong>Sign:</strong> Buat signature dengan private key</p>
                    <p><strong>Verify:</strong> Check dengan public key</p>
                    <p class="mt-2">Jika pesan berubah, signature tidak valid.</p>
                </div>
            </div>
            
            <div class="glass rounded-lg p-6 border border-gray-700">
                <h3 class="font-bold text-neon mb-3">🔒 Security</h3>
                <ul class="text-xs text-gray-400 space-y-1 list-disc list-inside">
                    <li>Authenticity proven</li>
                    <li>Non-repudiation</li>
                    <li>Integrity protection</li>
                    <li>Based on RSA-2048</li>
                    <li>SHA-256 hash</li>
                </ul>
            </div>
            
            <div class="glass rounded-lg p-6 border border-gray-700">
                <h3 class="font-bold text-cyan-400 mb-3">📊 Proses</h3>
                <div class="space-y-2 text-xs text-gray-400">
                    <div class="flex gap-2">
                        <span class="text-cyan-400">1.</span>
                        <p>Hash pesan</p>
                    </div>
                    <div class="flex gap-2">
                        <span class="text-cyan-400">2.</span>
                        <p>Encrypt hash</p>
                    </div>
                    <div class="flex gap-2">
                        <span class="text-cyan-400">3.</span>
                        <p>Hasil = signature</p>
                    </div>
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
            <h3 class="text-lg font-bold mb-4 text-primary">📤 Hasil</h3>
            
            <?php if (isset($result_type) && $result_type === 'success'): ?>
                <div class="px-4 py-6 rounded-lg border-2 border-green-700 bg-green-900 bg-opacity-20 text-center">
                    <p class="text-2xl font-bold text-green-400 mb-2">✓</p>
                    <p class="text-green-400 font-semibold"><?php echo htmlspecialchars($result); ?></p>
                </div>
            <?php elseif (isset($result_type) && $result_type === 'invalid'): ?>
                <div class="px-4 py-6 rounded-lg border-2 border-red-700 bg-red-900 bg-opacity-20 text-center">
                    <p class="text-2xl font-bold text-red-400 mb-2">✗</p>
                    <p class="text-red-400 font-semibold"><?php echo htmlspecialchars($result); ?></p>
                </div>
            <?php else: ?>
                <div class="code-block mb-4 break-all">
                    <p id="result-text"><?php echo htmlspecialchars($result); ?></p>
                </div>
                <button onclick="copyToClipboard('result-text', '<?php echo htmlspecialchars($result); ?>')" 
                        class="px-4 py-2 bg-primary bg-opacity-20 border border-primary rounded-lg text-primary hover:bg-opacity-30 transition text-sm font-semibold">
                    📋 Copy Signature
                </button>
            <?php endif; ?>
        </div>
    <?php endif; ?>
    
    <!-- How It Works -->
    <div class="glass rounded-lg p-6 border border-gray-700">
        <h3 class="font-bold mb-4 glow-text">📖 Cara Kerja</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h4 class="font-semibold text-primary mb-2">Sign Process</h4>
                <ol class="text-sm text-gray-400 space-y-1 list-decimal list-inside">
                    <li>Input pesan yang ingin di-sign</li>
                    <li>Hash pesan menggunakan SHA-256</li>
                    <li>Encrypt hash dengan private key</li>
                    <li>Hasil = digital signature</li>
                    <li>Kirim pesan + signature</li>
                </ol>
            </div>
            <div>
                <h4 class="font-semibold text-neon mb-2">Verify Process</h4>
                <ol class="text-sm text-gray-400 space-y-1 list-decimal list-inside">
                    <li>Terima pesan + signature</li>
                    <li>Hash pesan dengan SHA-256</li>
                    <li>Decrypt signature dengan public key</li>
                    <li>Bandingkan 2 hash</li>
                    <li>Valid jika cocok</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<script>
// Tab switching jika diperlukan
document.querySelectorAll('.tab-button').forEach(button => {
    button.addEventListener('click', function() {
        const tab = this.getAttribute('data-tab');
        
        document.querySelectorAll('.tab-content').forEach(content => {
            content.style.display = 'none';
        });
        
        document.querySelectorAll('.tab-button').forEach(btn => {
            btn.classList.remove('border-primary', 'text-primary');
            btn.classList.add('border-transparent', 'text-gray-400');
        });
        
        document.getElementById('tab-' + tab).style.display = 'block';
        this.classList.add('border-primary', 'text-primary');
        this.classList.remove('border-transparent', 'text-gray-400');
    });
});
</script>
