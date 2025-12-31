<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Kadar Jomok</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Bangers&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { 
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f172a 100%);
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }
        
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 30%, rgba(253, 224, 71, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 70%, rgba(239, 68, 68, 0.1) 0%, transparent 50%);
            z-index: -1;
        }
        
        .title-font { 
            font-family: 'Bangers', cursive; 
            text-shadow: 0 0 20px rgba(253, 224, 71, 0.5);
            letter-spacing: 3px;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes pulseGlow {
            0%, 100% { 
                box-shadow: 0 0 20px rgba(253, 224, 71, 0.3); 
            }
            50% { 
                box-shadow: 0 0 40px rgba(253, 224, 71, 0.6); 
            }
        }
        
        @keyframes progressBar {
            from { width: 0%; }
            to { width: var(--target-width); }
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        
        @keyframes shimmer {
            0% { background-position: -200px 0; }
            100% { background-position: 200px 0; }
        }
        
        .animate-fadeInUp {
            animation: fadeInUp 0.8s ease-out forwards;
        }
        
        .animate-pulse-glow {
            animation: pulseGlow 2s infinite ease-in-out;
        }
        
        .animate-float {
            animation: float 3s infinite ease-in-out;
        }
        
        .progress-bar-animate {
            animation: progressBar 1.5s ease-out forwards;
        }
        
        .shimmer-text {
            background: linear-gradient(90deg, #fbbf24 0%, #f59e0b 50%, #fbbf24 100%);
            background-size: 200% 100%;
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            animation: shimmer 3s infinite linear;
        }
        
        .neon-border {
            border: 2px solid rgba(253, 224, 71, 0.3);
            box-shadow: 
                inset 0 0 20px rgba(253, 224, 71, 0.1),
                0 0 30px rgba(253, 224, 71, 0.2);
        }
        
        .glowing-btn {
            background: linear-gradient(90deg, #fbbf24 0%, #f59e0b 100%);
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .glowing-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: all 0.6s ease;
        }
        
        .glowing-btn:hover::before {
            left: 100%;
        }
        
        .glowing-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(245, 158, 11, 0.4);
        }
        
        .typewriter {
            overflow: hidden;
            border-right: 3px solid #fbbf24;
            white-space: nowrap;
            margin: 0 auto;
            letter-spacing: .15em;
            animation: 
                typing 3.5s steps(40, end),
                blink-caret .75s step-end infinite;
        }
        
        @keyframes typing {
            from { width: 0 }
            to { width: 100% }
        }
        
        @keyframes blink-caret {
            from, to { border-color: transparent }
            50% { border-color: #fbbf24; }
        }
        
        .particles {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
        }
        
        .particle {
            position: absolute;
            background: rgba(253, 224, 71, 0.5);
            border-radius: 50%;
            animation: float 15s infinite linear;
        }
    </style>
</head>
<body class="text-white min-h-screen flex items-center justify-center p-4 md:p-6">

    <!-- Floating Particles Background -->
    <div class="particles" id="particles-container"></div>

    <div class="max-w-md w-full bg-zinc-900/80 backdrop-blur-lg rounded-2xl shadow-2xl p-6 md:p-8 neon-border animate-fadeInUp relative overflow-hidden">
        
        <!-- Decorative corner elements -->
        <div class="absolute top-0 left-0 w-12 h-12 border-t-2 border-l-2 border-yellow-500 rounded-tl-xl"></div>
        <div class="absolute top-0 right-0 w-12 h-12 border-t-2 border-r-2 border-yellow-500 rounded-tr-xl"></div>
        <div class="absolute bottom-0 left-0 w-12 h-12 border-b-2 border-l-2 border-yellow-500 rounded-bl-xl"></div>
        <div class="absolute bottom-0 right-0 w-12 h-12 border-b-2 border-r-2 border-yellow-500 rounded-br-xl"></div>
        
        <!-- Main Title with Icon -->
        <div class="text-center mb-8 animate-float">
            <div class="inline-block p-3 rounded-full bg-yellow-500/10 mb-4">
                <i class="fas fa-fire text-yellow-500 text-3xl"></i>
            </div>
            <h1 class="text-4xl md:text-5xl title-font tracking-wider shimmer-text">
                SEBERAPA JOMOK KAMU?
            </h1>
            <p class="text-zinc-400 mt-2 text-sm">Cek kadar jomokmu sekarang!</p>
        </div>

        <!-- Form Section -->
        <form action="/cek" method="POST" class="space-y-6" id="jomokForm">
            @csrf
            <div class="relative group">
                <i class="fas fa-user absolute left-4 top-1/2 transform -translate-y-1/2 text-yellow-500 z-10"></i>
                <input type="text" name="nama" placeholder="Masukkan Nama..." required
                    class="w-full pl-12 p-4 rounded-xl bg-zinc-800 border-2 border-zinc-700 focus:outline-none focus:border-yellow-500 focus:ring-2 focus:ring-yellow-500/30 transition-all duration-300 shadow-lg group-hover:border-yellow-400/50">
            </div>
            
            <button type="submit" class="w-full glowing-btn text-black font-bold py-4 rounded-xl transition-all duration-300 flex items-center justify-center gap-3">
                <i class="fas fa-bolt"></i>
                <span class="text-lg">CEK SEKARANG!</span>
                <i class="fas fa-bolt"></i>
            </button>
        </form>

        <!-- Result Section -->
        @if(isset($persen))
        <!-- Data yang akan digunakan di JavaScript -->
        <div id="result-data" 
             data-persen="{{ $persen }}"
             data-status="{{ $status }}"
             data-nama="{{ $nama }}"
             style="display: none;"></div>
        
        <div class="mt-12 pt-10 border-t border-zinc-800 text-center">
            
            <!-- Loading Animation -->
            <div id="loading" class="hidden flex-col items-center justify-center mb-8">
                <div class="w-16 h-16 border-4 border-yellow-500 border-t-transparent rounded-full animate-spin mb-4"></div>
                <p class="text-yellow-400 font-medium">Menganalisis kadar jomok...</p>
            </div>
            
            <!-- Result Content -->
            <div id="result-content" class="animate-fadeInUp">
                <div class="mb-6">
                    <h2 class="text-xl font-semibold mb-1">Hasil Untuk:</h2>
                    <div class="typewriter text-2xl font-bold text-yellow-400 inline-block px-4 py-2 bg-zinc-800/50 rounded-lg" id="result-nama">
                        {{ $nama }}
                    </div>
                </div>
                
                <!-- Progress Bar with Animation -->
                <div class="mb-8">
                    <div class="flex justify-between text-sm text-zinc-400 mb-2">
                        <span>Normal</span>
                        <span>JOMOK SUPER</span>
                    </div>
                    <div class="w-full bg-zinc-800 rounded-full h-6 mb-4 relative overflow-hidden shadow-inner">
                        <div id="progress-fill" class="bg-gradient-to-r from-yellow-500 via-orange-500 to-red-500 h-full rounded-full"
                             style="width: 0%"></div>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <span id="percentage-text" class="text-xs font-bold bg-zinc-900/90 px-3 py-1 rounded-full border border-yellow-500/30">0%</span>
                        </div>
                    </div>
                </div>

                <!-- Status Card -->
                <div class="p-6 bg-gradient-to-br from-zinc-900 to-zinc-800 rounded-2xl border border-yellow-500/30 shadow-xl mb-6">
                    <p class="text-lg text-zinc-300 mb-2">Tingkatan:</p>
                    <div class="mb-6">
                        <strong id="status-text" class="text-3xl md:text-4xl font-bold uppercase shimmer-text animate-pulse-glow px-4 py-2 rounded-lg">
                            {{ $status }}
                        </strong>
                    </div>
                    
<!-- Di bagian Character Image, ubah kode menjadi: -->
<div class="mt-6 flex justify-center">
    <div class="relative group">
        <div class="absolute -inset-1 bg-gradient-to-r from-yellow-500 to-red-500 rounded-2xl blur opacity-30 group-hover:opacity-70 transition duration-1000"></div>
        <img id="result-image" src="{{ $img }}" alt="{{ $status }}" 
             class="relative rounded-xl shadow-2xl border-4 border-zinc-700 max-w-[180px] transform group-hover:scale-105 transition duration-500"
             onerror="this.onerror=null; this.src='https://api.dicebear.com/7.x/avataaars/svg?seed={{ urlencode($nama) }}&background=%230f172a&color=%23fbbf24'">
    </div>
</div>
                    
                    <!-- Status Description -->
                    <div class="mt-6 p-4 bg-zinc-800/50 rounded-xl">
                        <div class="flex items-center justify-center gap-2 text-yellow-400 mb-2">
                            <i class="fas fa-info-circle"></i>
                            <span class="font-semibold">Keterangan:</span>
                        </div>
                        <p id="description-text" class="text-sm text-zinc-300">
                            @if($persen <= 20)
                                Kamu masih normal, pertahankan!
                            @elseif($persen <= 40)
                                Mulai ada gejala, waspada!
                            @elseif($persen <= 60)
                                Sudah mencapai level Junior!
                            @elseif($persen <= 80)
                                Level Senior, kamu sudah berpengalaman!
                            @elseif($persen <= 95)
                                Level Sepuh, master jomok!
                            @else
                                JOMOK LEGENDARY! Hati-hati!
                            @endif
                        </p>
                    </div>
                </div>

                <!-- Share Button -->
                <div class="flex gap-4 justify-center mb-6">
                    <button onclick="shareResult()" class="px-6 py-3 bg-zinc-800 hover:bg-zinc-700 rounded-xl transition flex items-center gap-2 group">
                        <i class="fas fa-share-alt text-yellow-500 group-hover:rotate-12 transition"></i>
                        <span>Bagikan</span>
                    </button>
                    <a href="/" class="px-6 py-3 bg-yellow-600 hover:bg-yellow-700 rounded-xl transition flex items-center gap-2 font-semibold">
                        <i class="fas fa-redo"></i>
                        <span>Coba Lagi</span>
                    </a>
                </div>
                
                <!-- Fun Facts -->
                <div class="text-xs text-zinc-500 italic border-t border-zinc-800 pt-4">
                    <i class="fas fa-lightbulb text-yellow-500 mr-2"></i>
                    <span id="fun-fact">Fakta: {{ $nama }} lebih jomok dari {{ rand(70, 95) }}% pengguna lainnya!</span>
                </div>
            </div>
        </div>
        @endif
        
        <!-- Footer -->
        <div class="mt-10 pt-6 border-t border-zinc-800 text-center text-zinc-500 text-sm">
            <p>© 2024 Cek Kadar Jomok | Made with <i class="fas fa-heart text-red-500"></i> for fun</p>
        </div>
    </div>

    <script>
        // Data dari PHP (jika ada)
        let resultPersen = 0;
        let resultStatus = "";
        let resultNama = "";
        
        // Check if we have result data
        const resultDataEl = document.getElementById('result-data');
        if (resultDataEl) {
            resultPersen = parseInt(resultDataEl.getAttribute('data-persen'));
            resultStatus = resultDataEl.getAttribute('data-status');
            resultNama = resultDataEl.getAttribute('data-nama');
        }
        
        // Create floating particles
        function createParticles() {
            const container = document.getElementById('particles-container');
            if (!container) return;
            
            const particleCount = 20;
            
            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                particle.classList.add('particle');
                
                const size = Math.random() * 5 + 2;
                particle.style.width = `${size}px`;
                particle.style.height = `${size}px`;
                particle.style.left = `${Math.random() * 100}%`;
                particle.style.top = `${Math.random() * 100}%`;
                particle.style.opacity = Math.random() * 0.5 + 0.2;
                particle.style.animationDuration = `${Math.random() * 10 + 10}s`;
                particle.style.animationDelay = `${Math.random() * 5}s`;
                
                container.appendChild(particle);
            }
        }
        
        // Animate progress bar
        function animateProgressBar() {
            const progressFill = document.getElementById('progress-fill');
            const percentageText = document.getElementById('percentage-text');
            
            if (!progressFill || !percentageText || resultPersen === 0) return;
            
            // Reset to 0
            progressFill.style.width = '0%';
            percentageText.textContent = '0%';
            
            // Animate to target percentage
            let currentPercent = 0;
            const increment = resultPersen / 50; // Divide into 50 steps
            const interval = 20; // ms per step
            
            const timer = setInterval(() => {
                currentPercent += increment;
                if (currentPercent >= resultPersen) {
                    currentPercent = resultPersen;
                    clearInterval(timer);
                    
                    // Trigger confetti for high scores
                    if (resultPersen > 80) {
                        triggerConfetti();
                    }
                }
                
                progressFill.style.width = currentPercent + '%';
                percentageText.textContent = Math.round(currentPercent) + '%';
                
                // Update progress bar color based on percentage
                updateProgressColor(currentPercent);
                
            }, interval);
        }
        
        // Update progress bar color based on percentage
        function updateProgressColor(percent) {
            const progressFill = document.getElementById('progress-fill');
            if (!progressFill) return;
            
            if (percent <= 20) {
                progressFill.className = "bg-gradient-to-r from-green-500 to-emerald-500 h-full rounded-full";
            } else if (percent <= 40) {
                progressFill.className = "bg-gradient-to-r from-yellow-500 to-amber-500 h-full rounded-full";
            } else if (percent <= 60) {
                progressFill.className = "bg-gradient-to-r from-orange-500 to-yellow-500 h-full rounded-full";
            } else if (percent <= 80) {
                progressFill.className = "bg-gradient-to-r from-red-500 to-orange-500 h-full rounded-full";
            } else if (percent <= 95) {
                progressFill.className = "bg-gradient-to-r from-purple-500 to-red-500 h-full rounded-full";
            } else {
                progressFill.className = "bg-gradient-to-r from-red-600 via-yellow-500 to-red-600 h-full rounded-full";
            }
        }
        
        // Simulate loading animation
        function simulateLoading() {
            const form = document.getElementById('jomokForm');
            const loading = document.getElementById('loading');
            const resultContent = document.getElementById('result-content');
            
            if (form && loading && resultContent) {
                form.addEventListener('submit', function(e) {
                    // Only show loading if we're submitting to get new results
                    if (!resultDataEl) {
                        loading.classList.remove('hidden');
                        loading.classList.add('flex');
                        resultContent.classList.add('hidden');
                    }
                });
            }
        }
        
        // Share result function
        function shareResult() {
            if (!resultNama || !resultPersen || !resultStatus) return;
            
            const text = `Aku baru saja cek kadar jomok dan hasilnya ${resultPersen}% (${resultStatus})! Cek kadar jomokmu juga di sini!`;
            const url = window.location.href;
            
            if (navigator.share) {
                navigator.share({
                    title: 'Hasil Cek Kadar Jomok',
                    text: text,
                    url: url,
                });
            } else {
                // Fallback: Copy to clipboard
                navigator.clipboard.writeText(text + '\n' + url)
                    .then(() => {
                        // Show success message
                        const shareBtn = document.querySelector('button[onclick="shareResult()"]');
                        if (shareBtn) {
                            const originalHTML = shareBtn.innerHTML;
                            shareBtn.innerHTML = '<i class="fas fa-check text-green-500"></i><span>Copied!</span>';
                            shareBtn.classList.add('bg-green-800');
                            
                            setTimeout(() => {
                                shareBtn.innerHTML = originalHTML;
                                shareBtn.classList.remove('bg-green-800');
                            }, 2000);
                        }
                    })
                    .catch(err => {
                        console.error('Gagal menyalin: ', err);
                        alert('Gagal menyalin hasil. Silakan salin manual.');
                    });
            }
        }
        
        // Trigger confetti effect
        function triggerConfetti() {
            const confettiCount = 30;
            
            for (let i = 0; i < confettiCount; i++) {
                setTimeout(() => {
                    const confetti = document.createElement('div');
                    const emojis = ['🎉', '🔥', '💀', '👑', '⭐', '✨'];
                    confetti.textContent = emojis[Math.floor(Math.random() * emojis.length)];
                    confetti.className = 'fixed text-2xl z-50 pointer-events-none';
                    confetti.style.left = `${Math.random() * 100}%`;
                    confetti.style.top = '0';
                    confetti.style.opacity = '1';
                    confetti.style.zIndex = '9999';
                    
                    document.body.appendChild(confetti);
                    
                    // Animate confetti
                    const animation = confetti.animate([
                        { 
                            transform: `translateY(0px) rotate(0deg) scale(1)`, 
                            opacity: 1 
                        },
                        { 
                            transform: `translateY(${window.innerHeight}px) rotate(${Math.random() * 720}deg) scale(0.5)`, 
                            opacity: 0 
                        }
                    ], {
                        duration: Math.random() * 1500 + 1000,
                        easing: 'cubic-bezier(0.1, 0.8, 0.9, 0.2)'
                    });
                    
                    animation.onfinish = () => {
                        if (confetti.parentNode) {
                            confetti.remove();
                        }
                    };
                }, i * 50);
            }
        }
        
        // Add floating emoji animation
        function addFloatingEmoji() {
            // Only add if we have results
            if (!resultDataEl) return;
            
            const emojis = ['🔥', '💀', '😂', '🤪', '😎', '👑'];
            
            setInterval(() => {
                const emoji = document.createElement('div');
                emoji.textContent = emojis[Math.floor(Math.random() * emojis.length)];
                emoji.className = 'fixed text-2xl z-0 pointer-events-none';
                emoji.style.left = `${Math.random() * 100}%`;
                emoji.style.top = '100%';
                emoji.style.opacity = '0.7';
                
                document.body.appendChild(emoji);
                
                // Animate emoji floating up
                const animation = emoji.animate([
                    { transform: 'translateY(0) rotate(0deg)', opacity: 0.7 },
                    { transform: 'translateY(-100vh) rotate(360deg)', opacity: 0 }
                ], {
                    duration: Math.random() * 4000 + 3000,
                    easing: 'cubic-bezier(0.2, 0, 0.8, 1)'
                });
                
                animation.onfinish = () => {
                    if (emoji.parentNode) {
                        emoji.remove();
                    }
                };
            }, 1500);
        }
        
        // Initialize when page loads
        document.addEventListener('DOMContentLoaded', function() {
            createParticles();
            simulateLoading();
            
            // If we have results, animate them
            if (resultDataEl) {
                // Start animations after a short delay
                setTimeout(() => {
                    animateProgressBar();
                    addFloatingEmoji();
                    
                    // For very high scores, add extra celebration
                    if (resultPersen > 90) {
                        setTimeout(() => {
                            triggerConfetti();
                        }, 1000);
                    }
                }, 500);
            }
            
            // Add hover effect to progress bar
            const progressFill = document.getElementById('progress-fill');
            if (progressFill) {
                progressFill.addEventListener('mouseover', function() {
                    this.style.filter = 'brightness(1.2) drop-shadow(0 0 8px rgba(253, 224, 71, 0.5))';
                });
                progressFill.addEventListener('mouseout', function() {
                    this.style.filter = 'brightness(1) drop-shadow(none)';
                });
            }
            
            // Add click effect to buttons
            const buttons = document.querySelectorAll('button, a[href="/"]');
            buttons.forEach(button => {
                button.addEventListener('click', function(e) {
                    // Add ripple effect
                    const ripple = document.createElement('span');
                    const rect = this.getBoundingClientRect();
                    const size = Math.max(rect.width, rect.height);
                    const x = e.clientX - rect.left - size/2;
                    const y = e.clientY - rect.top - size/2;
                    
                    ripple.style.cssText = `
                        position: absolute;
                        border-radius: 50%;
                        background: rgba(255, 255, 255, 0.3);
                        transform: scale(0);
                        animation: ripple 0.6s linear;
                        width: ${size}px;
                        height: ${size}px;
                        top: ${y}px;
                        left: ${x}px;
                        pointer-events: none;
                    `;
                    
                    this.appendChild(ripple);
                    
                    setTimeout(() => {
                        if (ripple.parentNode) {
                            ripple.remove();
                        }
                    }, 600);
                });
            });
            
            // Add CSS for ripple effect
            const style = document.createElement('style');
            style.textContent = `
                @keyframes ripple {
                    to {
                        transform: scale(4);
                        opacity: 0;
                    }
                }
                button, a[href="/"] {
                    position: relative;
                    overflow: hidden;
                }
            `;
            document.head.appendChild(style);
        });
    </script>
</body>
</html>