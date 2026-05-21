<?php
/**
 * UTS Kriptografi - Crypto SuperApp
 * Web Tools Kriptografi Berbasis PHP Native
 * Modern Cybersecurity Dashboard
 */

// Set header untuk UTF-8
header('Content-Type: text/html; charset=utf-8');

// Security headers
header("X-Frame-Options: SAMEORIGIN");
header("X-Content-Type-Options: nosniff");

// Define constants
define('BASE_PATH', dirname(__FILE__));
define('PAGES_PATH', BASE_PATH . '/pages');

// Sanitize dan get page parameter
$page = isset($_GET['page']) ? trim($_GET['page']) : 'home';
// Hanya allow alphanumeric dan underscore
$page = preg_replace('/[^a-zA-Z0-9_]/', '', $page);

// Daftar halaman yang tersedia
$available_pages = [
    'home' => 'Home',
    'caesar' => 'Caesar Cipher',
    'xor' => 'XOR Cipher',
    'sha256' => 'SHA-256 Hash',
    'rsa' => 'RSA Encryption',
    'signature' => 'Digital Signature',
    'base64' => 'Base64 Codec',
    'vigenere' => 'Vigenere Cipher',
    'password' => 'Password Generator',
    'about' => 'About'
];

// Cek apakah page valid
if (!array_key_exists($page, $available_pages)) {
    $page = 'home';
}

// Path file page
$page_file = PAGES_PATH . '/' . $page . '.php';

// Mulai HTML
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($available_pages[$page]); ?> - Crypto SuperApp</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Tailwind Config -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#06b6d4',
                        darkbg: '#020617',
                        cardbg: '#111827',
                        neon: '#8b5cf6',
                        cyberpurple: '#7c3aed',
                        cyberblue: '#0ea5e9'
                    },
                    fontFamily: {
                        poppins: ['Poppins', 'sans-serif']
                    }
                }
            }
        }
    </script>
    
    <!-- Google Fonts - Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/style.css">
    
    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            background-color: #020617;
            color: #e0e7ff;
        }
        
        /* Matrix background effect */
        @keyframes matrix {
            0%, 100% { opacity: 0.1; }
            50% { opacity: 0.3; }
        }
        
        .matrix-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0.05;
            z-index: 0;
            pointer-events: none;
            animation: matrix 8s infinite;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='100' height='100'%3E%3Ctext x='10' y='20' font-family='monospace' font-size='20' fill='%2306b6d4'%3E1%3C/text%3E%3Ctext x='30' y='40' font-family='monospace' font-size='20' fill='%238b5cf6'%3E0%3C/text%3E%3Ctext x='50' y='60' font-family='monospace' font-size='20' fill='%230ea5e9'%3E1%3C/text%3E%3C/svg%3E");
        }
        
        /* Glassmorphism */
        .glass {
            background: rgba(17, 24, 39, 0.8) !important;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(6, 182, 212, 0.1);
        }
        
        .glass-dark {
            background: rgba(2, 6, 23, 0.6) !important;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(139, 92, 246, 0.1);
        }
        
        /* Neon glow effects */
        .neon-glow {
            box-shadow: 0 0 10px rgba(6, 182, 212, 0.5), 0 0 20px rgba(6, 182, 212, 0.3);
        }
        
        .neon-glow-purple {
            box-shadow: 0 0 10px rgba(139, 92, 246, 0.5), 0 0 20px rgba(139, 92, 246, 0.3);
        }
        
        /* Button animations */
        .btn-neon {
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .btn-neon:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 20px rgba(6, 182, 212, 0.6), 0 0 30px rgba(6, 182, 212, 0.4);
        }
        
        /* Smooth transitions */
        .transition-all-smooth {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        /* Glow text */
        .glow-text {
            text-shadow: 0 0 10px rgba(6, 182, 212, 0.5), 0 0 20px rgba(139, 92, 246, 0.3);
        }
        
        /* Scroll animation */
        .fade-in-up {
            animation: fadeInUp 0.6s ease-out forwards;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Loading spinner */
        .spinner {
            border: 2px solid rgba(6, 182, 212, 0.1);
            border-top: 2px solid #06b6d4;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Smooth input focus */
        input:focus, textarea:focus, select:focus {
            outline: none;
            box-shadow: 0 0 15px rgba(6, 182, 212, 0.3) !important;
            border-color: #06b6d4 !important;
        }
        
        /* Code block styling */
        .code-block {
            background-color: #0f172a;
            border-left: 3px solid #06b6d4;
            padding: 1rem;
            border-radius: 0.5rem;
            overflow-x: auto;
            font-family: 'Courier New', monospace;
            font-size: 0.875rem;
        }
    </style>
</head>
<body class="min-h-screen bg-darkbg text-gray-100">
    <!-- Matrix Background -->
    <div class="matrix-bg"></div>
    
    <!-- Main Container -->
    <div class="relative z-10 flex">
        <!-- Sidebar -->
        <aside id="sidebar" class="fixed left-0 top-0 h-screen w-64 glass-dark transform -translate-x-full lg:translate-x-0 transition-transform z-40 overflow-y-auto">
            <div class="p-6">
                <!-- Logo -->
                <div class="mb-8">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-primary to-neon flex items-center justify-center text-white font-bold">
                            ⚙️
                        </div>
                        <span class="text-xl font-bold glow-text">CryptoApp</span>
                    </div>
                    <p class="text-xs text-gray-400">v1.0</p>
                </div>
                
                <!-- Navigation -->
                <nav class="space-y-2">
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-widest mb-4">Menu</p>
                    
                    <?php foreach ($available_pages as $key => $label): ?>
                        <a href="index.php?page=<?php echo $key; ?>" 
                           class="block px-4 py-3 rounded-lg transition-all-smooth <?php echo ($page === $key) ? 'bg-primary bg-opacity-20 border border-primary text-primary glow-text' : 'text-gray-300 hover:bg-cardbg hover:text-primary'; ?>">
                            <span class="inline-block w-2 h-2 rounded-full <?php echo ($page === $key) ? 'bg-primary' : 'bg-gray-600'; ?> mr-2"></span>
                            <?php echo htmlspecialchars($label); ?>
                        </a>
                    <?php endforeach; ?>
                </nav>
                
                <!-- Divider -->
                <div class="my-6 border-t border-gray-700"></div>
                
                <!-- Info -->
                <div class="bg-cardbg rounded-lg p-4 text-xs border border-gray-700">
                    <p class="font-semibold text-primary mb-2">💡 Tips</p>
                    <p class="text-gray-400">Gunakan tools ini untuk pembelajaran kriptografi dan keamanan digital.</p>
                </div>
            </div>
        </aside>
        
        <!-- Main Content -->
        <main class="w-full lg:ml-64">
            <!-- Top Navbar -->
            <nav class="sticky top-0 z-30 glass border-b border-gray-700">
                <div class="px-6 py-4 flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <button id="sidebar-toggle" class="lg:hidden p-2 hover:bg-cardbg rounded-lg transition">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                            </svg>
                        </button>
                        <h1 class="text-xl font-bold glow-text">
                            <?php echo htmlspecialchars($available_pages[$page]); ?>
                        </h1>
                    </div>
                    
                    <!-- Header Right -->
                    <div class="flex items-center gap-4">
                        <div class="hidden sm:flex items-center gap-2 text-xs text-gray-400">
                            <div class="w-2 h-2 rounded-full bg-green-500"></div>
                            <span>System Active</span>
                        </div>
                    </div>
                </div>
            </nav>
            
            <!-- Page Content -->
            <div class="p-6 min-h-[calc(100vh-73px)]">
                <div class="max-w-7xl mx-auto">
                    <?php
                    // Include halaman yang sesuai
                    if (file_exists($page_file)) {
                        include $page_file;
                    } else {
                        echo '<div class="text-center py-20"><p class="text-red-500">Halaman tidak ditemukan</p></div>';
                    }
                    ?>
                </div>
            </div>
        </main>
    </div>
    
    <!-- Toast Notification -->
    <div id="toast" class="fixed bottom-6 right-6 p-4 rounded-lg glass border border-gray-700 transform translate-x-96 transition-transform duration-300 z-50 max-w-sm" style="display: none;">
        <div class="flex items-start gap-3">
            <span id="toast-icon" class="text-xl flex-shrink-0">✓</span>
            <div>
                <p id="toast-message" class="font-medium"></p>
            </div>
            <button onclick="closeToast()" class="flex-shrink-0 text-gray-400 hover:text-gray-200">
                ×
            </button>
        </div>
    </div>
    
    <!-- JavaScript -->
    <script src="assets/app.js"></script>
</body>
</html>
