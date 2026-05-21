<?php
/**
 * PASSWORD GENERATOR PAGE
 * Generate random password dengan strength indicator
 */

function generatePassword($length, $useUppercase, $useLowercase, $useNumbers, $useSymbols) {
    $chars = '';
    
    if ($useUppercase) $chars .= 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    if ($useLowercase) $chars .= 'abcdefghijklmnopqrstuvwxyz';
    if ($useNumbers) $chars .= '0123456789';
    if ($useSymbols) $chars .= '!@#$%^&*()_+-=[]{}|;:,.<>?';
    
    if (empty($chars)) $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    
    $password = '';
    $charLen = strlen($chars);
    
    for ($i = 0; $i < $length; $i++) {
        $password .= $chars[random_int(0, $charLen - 1)];
    }
    
    return $password;
}

function calculateStrength($password) {
    $score = 0;
    
    if (strlen($password) >= 8) $score += 1;
    if (strlen($password) >= 12) $score += 1;
    if (strlen($password) >= 16) $score += 1;
    
    if (preg_match('/[a-z]/', $password)) $score += 1;
    if (preg_match('/[A-Z]/', $password)) $score += 1;
    if (preg_match('/[0-9]/', $password)) $score += 1;
    if (preg_match('/[!@#$%^&*()_+\-=\[\]{}|;:,.<>?]/', $password)) $score += 2;
    
    if ($score <= 2) return ['level' => 'Very Weak', 'color' => 'red', 'score' => $score];
    if ($score <= 4) return ['level' => 'Weak', 'color' => 'orange', 'score' => $score];
    if ($score <= 6) return ['level' => 'Fair', 'color' => 'yellow', 'score' => $score];
    if ($score <= 8) return ['level' => 'Good', 'color' => 'lime', 'score' => $score];
    return ['level' => 'Strong', 'color' => 'green', 'score' => $score];
}

$generated_password = '';
$password_strength = null;

// Generate password
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $length = isset($_POST['length']) ? (int)$_POST['length'] : 12;
    $useUppercase = isset($_POST['uppercase']);
    $useLowercase = isset($_POST['lowercase']);
    $useNumbers = isset($_POST['numbers']);
    $useSymbols = isset($_POST['symbols']);
    
    // Validasi
    $length = max(4, min(128, $length));
    
    $generated_password = generatePassword($length, $useUppercase, $useLowercase, $useNumbers, $useSymbols);
    $password_strength = calculateStrength($generated_password);
}
?>

<div class="space-y-6">
    <!-- Page Header -->
    <div class="mb-8">
        <h2 class="text-3xl font-bold mb-2 glow-text">Password Generator</h2>
        <p class="text-gray-400">Generate random password yang kuat dengan strength indicator dan custom rules</p>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Form Section -->
        <div class="lg:col-span-2">
            <div class="glass rounded-lg p-6 border border-gray-700">
                <form method="POST" class="space-y-6">
                    <!-- Password Length -->
                    <div>
                        <label class="block text-sm font-semibold mb-2 text-primary">📏 Panjang Password</label>
                        <div class="flex gap-4 items-center">
                            <input type="range" name="length" 
                                   min="4" max="128" value="<?php echo $_POST['length'] ?? 12; ?>" 
                                   class="flex-1 h-2 bg-cardbg rounded-lg appearance-none cursor-pointer" id="length-slider">
                            <input type="number" name="length" 
                                   min="4" max="128" value="<?php echo $_POST['length'] ?? 12; ?>" 
                                   class="w-20 px-4 py-2 rounded-lg bg-cardbg border border-gray-600 focus:border-primary text-center" id="length-input">
                        </div>
                    </div>
                    
                    <!-- Options -->
                    <div>
                        <label class="block text-sm font-semibold mb-3 text-primary">🔧 Opsi</label>
                        <div class="space-y-2">
                            <label class="flex items-center gap-3 cursor-pointer p-3 rounded-lg hover:bg-cardbg transition">
                                <input type="checkbox" name="uppercase" 
                                       <?php echo (!isset($_POST['uppercase']) || isset($_POST['uppercase'])) ? 'checked' : ''; ?> 
                                       class="w-4 h-4">
                                <span class="text-sm">Huruf Besar (A-Z)</span>
                            </label>
                            <label class="flex items-center gap-3 cursor-pointer p-3 rounded-lg hover:bg-cardbg transition">
                                <input type="checkbox" name="lowercase" 
                                       <?php echo (!isset($_POST['lowercase']) || isset($_POST['lowercase'])) ? 'checked' : ''; ?> 
                                       class="w-4 h-4">
                                <span class="text-sm">Huruf Kecil (a-z)</span>
                            </label>
                            <label class="flex items-center gap-3 cursor-pointer p-3 rounded-lg hover:bg-cardbg transition">
                                <input type="checkbox" name="numbers" 
                                       <?php echo (!isset($_POST['numbers']) || isset($_POST['numbers'])) ? 'checked' : ''; ?> 
                                       class="w-4 h-4">
                                <span class="text-sm">Angka (0-9)</span>
                            </label>
                            <label class="flex items-center gap-3 cursor-pointer p-3 rounded-lg hover:bg-cardbg transition">
                                <input type="checkbox" name="symbols" 
                                       <?php echo (isset($_POST['symbols'])) ? 'checked' : ''; ?> 
                                       class="w-4 h-4">
                                <span class="text-sm">Simbol (!@#$%^&*)</span>
                            </label>
                        </div>
                    </div>
                    
                    <!-- Generate Button -->
                    <button type="submit" 
                            class="w-full px-6 py-3 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-lg font-semibold btn-neon hover:shadow-lg hover:shadow-indigo-500/50">
                        🔑 Generate Password
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Info Section -->
        <div class="space-y-4">
            <div class="glass rounded-lg p-6 border border-gray-700">
                <h3 class="font-bold text-primary mb-3">💡 Tips Keamanan</h3>
                <ul class="text-xs text-gray-400 space-y-2 list-disc list-inside">
                    <li>Gunakan min 12 karakter</li>
                    <li>Campurkan uppercase, lowercase, angka, dan simbol</li>
                    <li>Hindari kata-kata umum atau personal</li>
                    <li>Jangan gunakan untuk multiple accounts</li>
                    <li>Update password secara berkala</li>
                </ul>
            </div>
            
            <div class="glass rounded-lg p-6 border border-gray-700">
                <h3 class="font-bold text-neon mb-3">🔐 Password Strength</h3>
                <div class="space-y-2 text-xs">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-red-500"></span>
                        <span class="text-gray-400">Very Weak</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-orange-500"></span>
                        <span class="text-gray-400">Weak</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-yellow-500"></span>
                        <span class="text-gray-400">Fair</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-lime-500"></span>
                        <span class="text-gray-400">Good</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-green-500"></span>
                        <span class="text-gray-400">Strong</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Generated Password Display -->
    <?php if (!empty($generated_password) && $password_strength): ?>
        <div class="glass rounded-lg p-6 border border-gray-700">
            <h3 class="text-lg font-bold mb-4 text-primary">✨ Generated Password</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Password Display -->
                <div>
                    <label class="block text-sm font-semibold mb-2 text-primary">🔐 Password</label>
                    <div class="code-block mb-4 break-all select-all">
                        <p id="password-text"><?php echo htmlspecialchars($generated_password); ?></p>
                    </div>
                    <button onclick="copyToClipboard('password-text', '<?php echo htmlspecialchars($generated_password); ?>')" 
                            class="px-4 py-2 bg-primary bg-opacity-20 border border-primary rounded-lg text-primary hover:bg-opacity-30 transition text-sm font-semibold w-full">
                        📋 Copy Password
                    </button>
                </div>
                
                <!-- Strength Indicator -->
                <div>
                    <label class="block text-sm font-semibold mb-2 text-primary">💪 Strength</label>
                    <div class="p-4 rounded-lg bg-cardbg border border-gray-600">
                        <div class="flex items-center gap-2 mb-3">
                            <div class="w-3 h-3 rounded-full bg-<?php echo $password_strength['color']; ?>-500"></div>
                            <span class="font-semibold text-<?php echo $password_strength['color']; ?>-400">
                                <?php echo $password_strength['level']; ?>
                            </span>
                        </div>
                        <div class="w-full bg-gray-700 rounded-full h-2">
                            <div class="bg-gradient-to-r from-<?php echo $password_strength['color']; ?>-500 to-<?php echo $password_strength['color']; ?>-400 h-2 rounded-full" 
                                 style="width: <?php echo ($password_strength['score'] / 10) * 100; ?>%"></div>
                        </div>
                        <p class="text-xs text-gray-400 mt-2">Score: <?php echo $password_strength['score']; ?>/10</p>
                    </div>
                </div>
            </div>
            
            <!-- Password Details -->
            <div class="mt-4 grid grid-cols-2 md:grid-cols-4 gap-3 text-xs">
                <div class="p-3 bg-cardbg rounded-lg border border-gray-600">
                    <p class="text-gray-400 mb-1">Length</p>
                    <p class="text-primary font-semibold"><?php echo strlen($generated_password); ?></p>
                </div>
                <div class="p-3 bg-cardbg rounded-lg border border-gray-600">
                    <p class="text-gray-400 mb-1">Uppercase</p>
                    <p class="text-primary font-semibold"><?php echo preg_match_all('/[A-Z]/', $generated_password); ?></p>
                </div>
                <div class="p-3 bg-cardbg rounded-lg border border-gray-600">
                    <p class="text-gray-400 mb-1">Numbers</p>
                    <p class="text-primary font-semibold"><?php echo preg_match_all('/[0-9]/', $generated_password); ?></p>
                </div>
                <div class="p-3 bg-cardbg rounded-lg border border-gray-600">
                    <p class="text-gray-400 mb-1">Symbols</p>
                    <p class="text-primary font-semibold"><?php echo preg_match_all('/[!@#$%^&*()_+\-=\[\]{}|;:,.<>?]/', $generated_password); ?></p>
                </div>
            </div>
        </div>
    <?php endif; ?>
    
    <!-- Password Strength Reference Table -->
    <div class="glass rounded-lg p-6 border border-gray-700">
        <h3 class="font-bold mb-4 text-primary">📊 Password Strength Referensi</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-600">
                        <th class="text-left py-2 px-3 text-gray-400">Panjang</th>
                        <th class="text-left py-2 px-3 text-gray-400">Character Set</th>
                        <th class="text-left py-2 px-3 text-gray-400">Possible Combinations</th>
                        <th class="text-left py-2 px-3 text-gray-400">Time to Crack (1B/sec)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-b border-gray-700 hover:bg-cardbg transition">
                        <td class="py-2 px-3 font-mono text-primary">8</td>
                        <td class="py-2 px-3 text-gray-400">62 (a-z, A-Z, 0-9)</td>
                        <td class="py-2 px-3 text-gray-400 text-xs">~218 trillion</td>
                        <td class="py-2 px-3 text-yellow-400">~6 years</td>
                    </tr>
                    <tr class="border-b border-gray-700 hover:bg-cardbg transition">
                        <td class="py-2 px-3 font-mono text-primary">12</td>
                        <td class="py-2 px-3 text-gray-400">62</td>
                        <td class="py-2 px-3 text-gray-400 text-xs">~475 septillion</td>
                        <td class="py-2 px-3 text-lime-400">~15 million years</td>
                    </tr>
                    <tr class="border-b border-gray-700 hover:bg-cardbg transition">
                        <td class="py-2 px-3 font-mono text-primary">16</td>
                        <td class="py-2 px-3 text-gray-400">95 (with symbols)</td>
                        <td class="py-2 px-3 text-gray-400 text-xs">~1.6 duodecillion</td>
                        <td class="py-2 px-3 text-green-400">~1.6 quintillion years</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
// Sync length slider and input
document.getElementById('length-slider').addEventListener('input', function() {
    document.getElementById('length-input').value = this.value;
});

document.getElementById('length-input').addEventListener('change', function() {
    this.value = Math.max(4, Math.min(128, this.value));
    document.getElementById('length-slider').value = this.value;
});
</script>
