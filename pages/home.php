<?php
/**
 * HOME PAGE - Dashboard Landing
 * Halaman utama dengan hero section dan menu tools
 */
?>

<div class="space-y-8">
    <!-- Hero Section -->
    <section class="relative overflow-hidden rounded-2xl glass-dark border border-gray-700 p-12 md:p-16">
        <!-- Animated Background -->
        <div class="absolute inset-0 opacity-20">
            <div class="absolute top-0 left-0 w-96 h-96 bg-primary rounded-full mix-blend-multiply filter blur-3xl animate-pulse"></div>
            <div class="absolute bottom-0 right-0 w-96 h-96 bg-neon rounded-full mix-blend-multiply filter blur-3xl animate-pulse" style="animation-delay: 2s;"></div>
        </div>
        
        <!-- Hero Content -->
        <div class="relative z-10 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4 glow-text">
                Crypto SuperApp
            </h1>
            <p class="text-lg md:text-xl text-gray-300 mb-8 max-w-2xl mx-auto">
                Platform tools kriptografi lengkap berbasis web untuk pembelajaran keamanan digital dengan antarmuka modern cyber security dashboard
            </p>
            <a href="index.php?page=caesar" class="inline-block px-8 py-3 bg-gradient-to-r from-primary to-cyberblue rounded-lg font-semibold btn-neon">
                Explore Tools →
            </a>
        </div>
    </section>
    
    <!-- Statistics -->
    <section class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="glass rounded-lg p-6 text-center border border-gray-700 hover:border-primary transition">
            <div class="text-3xl font-bold text-primary mb-2">9</div>
            <p class="text-sm text-gray-400">Cipher Tools</p>
        </div>
        <div class="glass rounded-lg p-6 text-center border border-gray-700 hover:border-primary transition">
            <div class="text-3xl font-bold text-neon mb-2">4</div>
            <p class="text-sm text-gray-400">Hash Methods</p>
        </div>
        <div class="glass rounded-lg p-6 text-center border border-gray-700 hover:border-primary transition">
            <div class="text-3xl font-bold text-cyberblue mb-2">8</div>
            <p class="text-sm text-gray-400">Encoding Types</p>
        </div>
        <div class="glass rounded-lg p-6 text-center border border-gray-700 hover:border-primary transition">
            <div class="text-3xl font-bold text-cyan-400 mb-2">∞</div>
            <p class="text-sm text-gray-400">Security Level</p>
        </div>
    </section>
    
    <!-- Tools Menu -->
    <section>
        <h2 class="text-2xl font-bold mb-6 glow-text">Tersedia Tools</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <!-- Caesar Cipher -->
            <a href="index.php?page=caesar" class="glass rounded-lg p-6 border border-gray-700 hover:border-primary transition group cursor-pointer">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-primary to-cyan-400 flex items-center justify-center text-white font-bold group-hover:scale-110 transition">
                        🔀
                    </div>
                    <h3 class="font-semibold group-hover:text-primary transition">Caesar Cipher</h3>
                </div>
                <p class="text-sm text-gray-400">Shift cipher klasik untuk enkripsi substitusi sederhana dengan custom key</p>
                <div class="mt-4 text-xs text-primary">Mulai →</div>
            </a>
            
            <!-- XOR Cipher -->
            <a href="index.php?page=xor" class="glass rounded-lg p-6 border border-gray-700 hover:border-primary transition group cursor-pointer">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-neon to-purple-600 flex items-center justify-center text-white font-bold group-hover:scale-110 transition">
                        ⊕
                    </div>
                    <h3 class="font-semibold group-hover:text-neon transition">XOR Cipher</h3>
                </div>
                <p class="text-sm text-gray-400">Operasi XOR dengan konversi hexadecimal untuk enkripsi binary-based</p>
                <div class="mt-4 text-xs text-neon">Mulai →</div>
            </a>
            
            <!-- SHA-256 Hash -->
            <a href="index.php?page=sha256" class="glass rounded-lg p-6 border border-gray-700 hover:border-primary transition group cursor-pointer">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-cyberblue to-blue-600 flex items-center justify-center text-white font-bold group-hover:scale-110 transition">
                        #
                    </div>
                    <h3 class="font-semibold group-hover:text-cyberblue transition">SHA-256 Hash</h3>
                </div>
                <p class="text-sm text-gray-400">Generator hash SHA-256, SHA-1, dan MD5 dengan compare & verify</p>
                <div class="mt-4 text-xs text-cyberblue">Mulai →</div>
            </a>
            
            <!-- RSA Encryption -->
            <a href="index.php?page=rsa" class="glass rounded-lg p-6 border border-gray-700 hover:border-primary transition group cursor-pointer">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-red-500 to-orange-500 flex items-center justify-center text-white font-bold group-hover:scale-110 transition">
                        🔐
                    </div>
                    <h3 class="font-semibold group-hover:text-red-400 transition">RSA Encryption</h3>
                </div>
                <p class="text-sm text-gray-400">Enkripsi asimetrik RSA dengan generate, simpan, dan decrypt key pair</p>
                <div class="mt-4 text-xs text-red-400">Mulai →</div>
            </a>
            
            <!-- Digital Signature -->
            <a href="index.php?page=signature" class="glass rounded-lg p-6 border border-gray-700 hover:border-primary transition group cursor-pointer">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-green-500 to-emerald-500 flex items-center justify-center text-white font-bold group-hover:scale-110 transition">
                        ✍️
                    </div>
                    <h3 class="font-semibold group-hover:text-green-400 transition">Digital Signature</h3>
                </div>
                <p class="text-sm text-gray-400">Sign dan verify pesan digital dengan validasi keaslian menggunakan RSA</p>
                <div class="mt-4 text-xs text-green-400">Mulai →</div>
            </a>
            
            <!-- Base64 Codec -->
            <a href="index.php?page=base64" class="glass rounded-lg p-6 border border-gray-700 hover:border-primary transition group cursor-pointer">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-yellow-500 to-amber-500 flex items-center justify-center text-white font-bold group-hover:scale-110 transition">
                        📝
                    </div>
                    <h3 class="font-semibold group-hover:text-yellow-400 transition">Base64 Codec</h3>
                </div>
                <p class="text-sm text-gray-400">Encode dan decode Base64 untuk transmisi data teks aman melalui media</p>
                <div class="mt-4 text-xs text-yellow-400">Mulai →</div>
            </a>
            
            <!-- Vigenere Cipher -->
            <a href="index.php?page=vigenere" class="glass rounded-lg p-6 border border-gray-700 hover:border-primary transition group cursor-pointer">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-pink-500 to-rose-500 flex items-center justify-center text-white font-bold group-hover:scale-110 transition">
                        🔡
                    </div>
                    <h3 class="font-semibold group-hover:text-pink-400 transition">Vigenere Cipher</h3>
                </div>
                <p class="text-sm text-gray-400">Polyalphabetic cipher dengan keyword untuk enkripsi substitusi lebih aman</p>
                <div class="mt-4 text-xs text-pink-400">Mulai →</div>
            </a>
            
            <!-- Password Generator -->
            <a href="index.php?page=password" class="glass rounded-lg p-6 border border-gray-700 hover:border-primary transition group cursor-pointer">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-indigo-500 to-purple-500 flex items-center justify-center text-white font-bold group-hover:scale-110 transition">
                        🔑
                    </div>
                    <h3 class="font-semibold group-hover:text-indigo-400 transition">Password Generator</h3>
                </div>
                <p class="text-sm text-gray-400">Generate random password dengan strength indicator dan custom rules</p>
                <div class="mt-4 text-xs text-indigo-400">Mulai →</div>
            </a>
            
            <!-- About -->
            <a href="index.php?page=about" class="glass rounded-lg p-6 border border-gray-700 hover:border-primary transition group cursor-pointer">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-teal-500 to-cyan-500 flex items-center justify-center text-white font-bold group-hover:scale-110 transition">
                        ℹ️
                    </div>
                    <h3 class="font-semibold group-hover:text-teal-400 transition">About & Info</h3>
                </div>
                <p class="text-sm text-gray-400">Informasi project, teknologi yang digunakan, dan identitas penyusun</p>
                <div class="mt-4 text-xs text-teal-400">Buka →</div>
            </a>
        </div>
    </section>
    
    <!-- Features Section -->
    <section class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-12">
        <div class="glass rounded-lg p-6 border border-gray-700">
            <h3 class="text-lg font-bold mb-4 text-primary">✨ Features</h3>
            <ul class="space-y-2 text-sm text-gray-300">
                <li class="flex items-center gap-2"><span class="text-primary">→</span> 9 Cipher Tools untuk pembelajaran</li>
                <li class="flex items-center gap-2"><span class="text-primary">→</span> Hash Generator dengan multiple algoritma</li>
                <li class="flex items-center gap-2"><span class="text-primary">→</span> RSA Asymmetric Encryption</li>
                <li class="flex items-center gap-2"><span class="text-primary">→</span> Digital Signature & Verification</li>
                <li class="flex items-center gap-2"><span class="text-primary">→</span> Modern UI dengan glassmorphism</li>
            </ul>
        </div>
        
        <div class="glass rounded-lg p-6 border border-gray-700">
            <h3 class="text-lg font-bold mb-4 text-neon">🚀 Technology</h3>
            <ul class="space-y-2 text-sm text-gray-300">
                <li class="flex items-center gap-2"><span class="text-neon">→</span> PHP Native (No Framework)</li>
                <li class="flex items-center gap-2"><span class="text-neon">→</span> TailwindCSS Modern Design</li>
                <li class="flex items-center gap-2"><span class="text-neon">→</span> OpenSSL Cryptography</li>
                <li class="flex items-center gap-2"><span class="text-neon">→</span> Vanilla JavaScript</li>
                <li class="flex items-center gap-2"><span class="text-neon">→</span> Hosting Compatible</li>
            </ul>
        </div>
    </section>
    
    <!-- Footer -->
    <footer class="mt-16 border-t border-gray-700 pt-8 pb-4 text-center text-sm text-gray-400">
        <p class="mb-2">Crypto SuperApp © 2024 | UTS Kriptografi</p>
        <p>Built with ❤️ for cybersecurity learning</p>
    </footer>
</div>
