<?php
/**
 * ABOUT PAGE
 * Informasi project, teknologi, dan identitas penyusun
 */
?>

<div class="space-y-8">
    <!-- Project Info -->
    <section class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="glass rounded-lg p-6 border border-gray-700">
            <h3 class="text-2xl font-bold mb-4 text-primary">🚀 About Project</h3>
            <p class="text-gray-300 leading-relaxed">
                <strong>Crypto SuperApp</strong> adalah platform tools kriptografi modern berbasis web yang dirancang untuk pembelajaran keamanan digital. 
                Aplikasi ini menyediakan berbagai fitur enkripsi, hashing, dan utility keamanan dalam satu dashboard yang elegan dan responsif.
            </p>
            <div class="mt-4 p-3 bg-cardbg rounded-lg border border-gray-600">
                <p class="text-sm text-gray-400">
                    📌 <strong>Purpose:</strong> Memudahkan mahasiswa memahami konsep kriptografi melalui hands-on experience dengan tools interaktif
                </p>
            </div>
        </div>
        
        <div class="glass rounded-lg p-6 border border-gray-700">
            <h3 class="text-2xl font-bold mb-4 text-neon">✨ Features</h3>
            <ul class="space-y-2 text-gray-300">
                <li class="flex items-center gap-2">
                    <span class="text-primary">→</span> 9 Cryptography Tools
                </li>
                <li class="flex items-center gap-2">
                    <span class="text-primary">→</span> Modern Cyberpunk UI
                </li>
                <li class="flex items-center gap-2">
                    <span class="text-primary">→</span> Responsive Design
                </li>
                <li class="flex items-center gap-2">
                    <span class="text-primary">→</span> Zero Framework
                </li>
                <li class="flex items-center gap-2">
                    <span class="text-primary">→</span> Hosting Compatible
                </li>
                <li class="flex items-center gap-2">
                    <span class="text-primary">→</span> Clean Code
                </li>
            </ul>
        </div>
    </section>
    
    <!-- Technology Stack -->
    <section class="glass rounded-lg p-6 border border-gray-700">
        <h3 class="text-2xl font-bold mb-6 text-primary">🛠️ Technology Stack</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <div class="p-4 bg-cardbg rounded-lg border border-gray-600">
                <p class="font-semibold text-primary mb-2">Backend</p>
                <ul class="text-sm text-gray-400 space-y-1">
                    <li>• PHP 7.4+</li>
                    <li>• OpenSSL (RSA)</li>
                    <li>• Native Hashing</li>
                </ul>
            </div>
            
            <div class="p-4 bg-cardbg rounded-lg border border-gray-600">
                <p class="font-semibold text-neon mb-2">Frontend</p>
                <ul class="text-sm text-gray-400 space-y-1">
                    <li>• HTML5</li>
                    <li>• CSS3 (TailwindCSS)</li>
                    <li>• Vanilla JavaScript</li>
                </ul>
            </div>
            
            <div class="p-4 bg-cardbg rounded-lg border border-gray-600">
                <p class="font-semibold text-cyberblue mb-2">Design</p>
                <ul class="text-sm text-gray-400 space-y-1">
                    <li>• Glassmorphism</li>
                    <li>• Neon Effects</li>
                    <li>• Dark Mode Only</li>
                </ul>
            </div>
        </div>
    </section>
    
    <!-- Available Tools -->
    <section class="glass rounded-lg p-6 border border-gray-700">
        <h3 class="text-2xl font-bold mb-6 text-primary">🔧 Available Tools</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <a href="index.php?page=caesar" class="p-4 bg-cardbg rounded-lg border border-gray-600 hover:border-primary transition group cursor-pointer">
                <p class="font-semibold text-primary group-hover:text-cyan-400 transition">🔀 Caesar Cipher</p>
                <p class="text-xs text-gray-500 mt-1">Substitution cipher dengan shift key</p>
            </a>
            
            <a href="index.php?page=xor" class="p-4 bg-cardbg rounded-lg border border-gray-600 hover:border-primary transition group cursor-pointer">
                <p class="font-semibold text-neon group-hover:text-purple-400 transition">⊕ XOR Cipher</p>
                <p class="text-xs text-gray-500 mt-1">Bitwise XOR dengan Hex/Bin</p>
            </a>
            
            <a href="index.php?page=sha256" class="p-4 bg-cardbg rounded-lg border border-gray-600 hover:border-primary transition group cursor-pointer">
                <p class="font-semibold text-cyberblue group-hover:text-blue-300 transition"># SHA-256 Hash</p>
                <p class="text-xs text-gray-500 mt-1">Multi-hash generator</p>
            </a>
            
            <a href="index.php?page=rsa" class="p-4 bg-cardbg rounded-lg border border-gray-600 hover:border-primary transition group cursor-pointer">
                <p class="font-semibold text-red-400 group-hover:text-red-300 transition">🔐 RSA Encryption</p>
                <p class="text-xs text-gray-500 mt-1">Asymmetric encryption</p>
            </a>
            
            <a href="index.php?page=signature" class="p-4 bg-cardbg rounded-lg border border-gray-600 hover:border-primary transition group cursor-pointer">
                <p class="font-semibold text-green-400 group-hover:text-emerald-300 transition">✍️ Digital Signature</p>
                <p class="text-xs text-gray-500 mt-1">Sign & verify messages</p>
            </a>
            
            <a href="index.php?page=base64" class="p-4 bg-cardbg rounded-lg border border-gray-600 hover:border-primary transition group cursor-pointer">
                <p class="font-semibold text-yellow-400 group-hover:text-amber-300 transition">📝 Base64 Codec</p>
                <p class="text-xs text-gray-500 mt-1">Encode/Decode Base64</p>
            </a>
            
            <a href="index.php?page=vigenere" class="p-4 bg-cardbg rounded-lg border border-gray-600 hover:border-primary transition group cursor-pointer">
                <p class="font-semibold text-pink-400 group-hover:text-rose-300 transition">🔡 Vigenere Cipher</p>
                <p class="text-xs text-gray-500 mt-1">Polyalphabetic cipher</p>
            </a>
            
            <a href="index.php?page=password" class="p-4 bg-cardbg rounded-lg border border-gray-600 hover:border-primary transition group cursor-pointer">
                <p class="font-semibold text-indigo-400 group-hover:text-purple-300 transition">🔑 Password Generator</p>
                <p class="text-xs text-gray-500 mt-1">Strong password creation</p>
            </a>
        </div>
    </section>
    
    <!-- Credits & Author -->
    <section class="glass rounded-lg p-8 border border-gray-700">
        <h3 class="text-2xl font-bold mb-6 text-primary">👥 Project Information</h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div>
                <h4 class="font-semibold text-neon mb-4">📋 Project Details</h4>
                <div class="space-y-3 text-sm">
                    <div class="flex items-start gap-3">
                        <span class="text-primary">•</span>
                        <div>
                            <p class="font-semibold text-gray-300">Project Name</p>
                            <p class="text-gray-400">Crypto SuperApp - Web Tools Kriptografi</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="text-primary">•</span>
                        <div>
                            <p class="font-semibold text-gray-300">Course</p>
                            <p class="text-gray-400">UTS Kriptografi</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="text-primary">•</span>
                        <div>
                            <p class="font-semibold text-gray-300">Purpose</p>
                            <p class="text-gray-400">Pembelajaran Keamanan Digital</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="text-primary">•</span>
                        <div>
                            <p class="font-semibold text-gray-300">Year</p>
                            <p class="text-gray-400"><?php echo date('Y'); ?></p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div>
                <h4 class="font-semibold text-neon mb-4">👨‍💻 Author Information</h4>
                <div class="space-y-3 text-sm p-4 bg-cardbg rounded-lg border border-gray-600">
                    <div>
                        <p class="font-semibold text-gray-300">Name</p>
                        <p class="text-gray-400">Muhammad Hasbih Akbar</p>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-300">NIM</p>
                        <p class="text-gray-400">231220075</p>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-300">Class</p>
                        <p class="text-gray-400">TI 31</p>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-300">Lecturer</p>
                        <p class="text-gray-400">Sucipto, M.kom</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Security Information -->
    <section class="glass rounded-lg p-6 border border-gray-700">
        <h3 class="text-2xl font-bold mb-4 text-primary">🔒 Security Information</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="p-4 bg-cardbg rounded-lg border border-gray-600">
                <h4 class="font-semibold text-neon mb-2">Implemented</h4>
                <ul class="text-sm text-gray-400 space-y-1 list-disc list-inside">
                    <li>Input sanitization</li>
                    <li>XSS Prevention</li>
                    <li>OpenSSL integration</li>
                    <li>Secure file handling</li>
                    <li>Error handling</li>
                </ul>
            </div>
            
            <div class="p-4 bg-cardbg rounded-lg border border-gray-600">
                <h4 class="font-semibold text-cyan-400 mb-2">Algorithms Used</h4>
                <ul class="text-sm text-gray-400 space-y-1 list-disc list-inside">
                    <li>RSA 2048-bit</li>
                    <li>SHA-256 / SHA-1</li>
                    <li>MD5 Hashing</li>
                    <li>Base64 Encoding</li>
                    <li>Caesar Cipher</li>
                </ul>
            </div>
        </div>
    </section>
    
    <!-- Deployment Info -->
    <section class="glass rounded-lg p-6 border border-gray-700">
        <h3 class="text-2xl font-bold mb-4 text-primary">🌐 Deployment</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="p-4 bg-cardbg rounded-lg border border-gray-600">
                <p class="font-semibold text-neon mb-2">✓ XAMPP</p>
                <p class="text-xs text-gray-400">Compatible dengan XAMPP local server</p>
            </div>
            <div class="p-4 bg-cardbg rounded-lg border border-gray-600">
                <p class="font-semibold text-cyan-400 mb-2">✓ Shared Hosting</p>
                <p class="text-xs text-gray-400">Compatible dengan shared hosting</p>
            </div>
            <div class="p-4 bg-cardbg rounded-lg border border-gray-600">
                <p class="font-semibold text-green-400 mb-2">✓ InfinityFree</p>
                <p class="text-xs text-gray-400">Siap deploy ke InfinityFree</p>
            </div>
        </div>
    </section>
    
    <!-- Footer -->
    <section class="text-center py-8 border-t border-gray-700">
        <p class="text-gray-400">
            Built with ❤️ for cybersecurity education
        </p>
        <p class="text-xs text-gray-500 mt-2">
            © <?php echo date('Y'); ?> Crypto SuperApp - UTS Kriptografi
        </p>
    </section>
</div>
