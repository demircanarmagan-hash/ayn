<?php
// gece-modu.php - Uykusuzlar Kulübü
require_once 'includes/init.php';
require_once 'includes/functions.php';

$page_title = "Uykusuzlar Kulübü - Aynenn.com";
$meta_description = "Sadece gece yarısından sonra açılan, en derin ve karanlık itirafların paylaşıldığı özel alan.";

// --- GEÇİCİ DENEME MODU: HER ZAMAN AÇIK ---
$is_active = true; 
$night_status = [
    'status' => 'active',
    'message' => 'Gece Modu (Deneme Amaçlı) Aktif! Sırlar açığa çıkıyor.',
    'seconds_left' => 99999
];
// -------------------------------------------

include 'templates/header.php';
?>

<!-- Özel Stil: Gece Modu Teması -->
<style>
    body.night-theme {
        background-color: #0f172a; /* Slate 900 */
        color: #e2e8f0; /* Slate 200 */
    }
    .night-card {
        background-color: #1e293b; /* Slate 800 */
        border-color: #334155; /* Slate 700 */
        color: #cbd5e1; /* Slate 300 */
    }
    .night-text-glow {
        text-shadow: 0 0 10px rgba(139, 92, 246, 0.5); /* Mor parlama */
    }
    .star-bg {
        background-image: radial-gradient(white, rgba(255,255,255,.2) 2px, transparent 3px),
        radial-gradient(white, rgba(255,255,255,.15) 1px, transparent 2px),
        radial-gradient(white, rgba(255,255,255,.1) 2px, transparent 3px);
        background-size: 550px 550px, 350px 350px, 250px 250px;
        background-position: 0 0, 40px 60px, 130px 270px;
    }
</style>

<div id="mainContent" data-page="night-mode">
    <?php 
    if ($is_active) {
        echo '<script>document.body.classList.add("night-theme", "star-bg");</script>';
    }
    include 'templates/main_header.php'; 
    ?>

    <main class="container mx-auto px-4 py-8 max-w-4xl text-center">

        <!-- Başlık -->
        <div class="mb-12">
            <div class="inline-block p-4 rounded-full bg-indigo-900/50 mb-4">
                <svg class="w-12 h-12 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
            </div>
            <h1 class="text-4xl md:text-5xl font-extrabold mb-4 <?php echo $is_active ? 'text-white night-text-glow' : 'text-slate-800'; ?>">
                Uykusuzlar Kulübü
            </h1>
            <p class="text-lg <?php echo $is_active ? 'text-indigo-200' : 'text-slate-600'; ?>">
                <?php echo $night_status['message']; ?>
            </p>
        </div>

        <?php if (!$is_active): ?>
            <!-- GÜNDÜZ: Geri Sayım ve Kilitli Ekran -->
            <div class="bg-slate-900 rounded-3xl p-8 md:p-12 shadow-2xl max-w-2xl mx-auto relative overflow-hidden">
                <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/stardust.png')] opacity-20"></div>
                
                <div class="relative z-10">
                    <h3 class="text-2xl font-bold text-white mb-6">Kapılar Açılana Kadar...</h3>
                    
                    <!-- Sayaç -->
                    <div class="grid grid-cols-3 gap-4 text-center mb-8">
                        <div class="bg-slate-800/80 p-4 rounded-xl border border-slate-700">
                            <span id="hours" class="block text-4xl font-mono font-bold text-indigo-400">--</span>
                            <span class="text-xs text-slate-400 uppercase">Saat</span>
                        </div>
                        <div class="bg-slate-800/80 p-4 rounded-xl border border-slate-700">
                            <span id="minutes" class="block text-4xl font-mono font-bold text-indigo-400">--</span>
                            <span class="text-xs text-slate-400 uppercase">Dakika</span>
                        </div>
                        <div class="bg-slate-800/80 p-4 rounded-xl border border-slate-700">
                            <span id="seconds" class="block text-4xl font-mono font-bold text-indigo-400">--</span>
                            <span class="text-xs text-slate-400 uppercase">Saniye</span>
                        </div>
                    </div>
                    
                    <p class="text-slate-400 text-sm">
                        Bu alanda paylaşılanlar sadece 00:00 - 06:00 arasında görünür olur. Gündüzleri burası bir sırdır.
                    </p>
                </div>
            </div>

        <?php else: ?>
            <!-- GECE: İçerik Akışı -->
            
            <!-- Özel İtiraf Formu Butonu -->
            <button id="openNightConfessionModal" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-8 rounded-full shadow-lg transform hover:scale-105 transition-all mb-12 night-text-glow flex items-center justify-center mx-auto space-x-2">
                <span>🌙</span>
                <span>Geceye Bir Sır Bırak</span>
            </button>

            <!-- Gece İtirafları Listesi -->
            <div id="night-confession-grid" class="grid grid-cols-1 md:grid-cols-2 gap-6 text-left">
                <!-- Buraya JS ile özel kategori ('Gece') olan itiraflar yüklenecek -->
                <p class="col-span-2 text-center text-slate-500">Yükleniyor...</p>
            </div>
             <div class="text-center mt-8 hidden" id="loadMoreBtnContainer">
                <button id="loadMoreNightBtn" class="text-indigo-400 hover:text-indigo-300 font-medium">Daha Fazla Yükle</button>
            </div>

        <?php endif; ?>

    </main>
    
    <?php include 'templates/footer.php'; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const secondsLeft = <?php echo $night_status['seconds_left']; ?>;
    const isActive = <?php echo json_encode($is_active); ?>;
    
    // --- SAYAÇ (Eğer aktif değilse) ---
    if (!isActive && secondsLeft > 0) {
        const hoursEl = document.getElementById('hours');
        const minutesEl = document.getElementById('minutes');
        const secondsEl = document.getElementById('seconds');
        
        let remaining = secondsLeft;
        
        const updateTimer = () => {
            if (remaining <= 0) {
                location.reload(); 
                return;
            }
            const h = Math.floor(remaining / 3600);
            const m = Math.floor((remaining % 3600) / 60);
            const s = remaining % 60;
            
            hoursEl.textContent = h.toString().padStart(2, '0');
            minutesEl.textContent = m.toString().padStart(2, '0');
            secondsEl.textContent = s.toString().padStart(2, '0');
            
            remaining--;
        };
        setInterval(updateTimer, 1000);
        updateTimer();
    }
    
    // --- GECE MODU İÇERİKLERİ VE MODAL ---
    if (isActive) {
        
        // 1. İtirafları Yükle ('Gece' Kategorisi)
        const grid = document.getElementById('night-confession-grid');
        
        function loadNightConfessions() {
            fetch('api/get_by_category.php?kategori=Gece')
                .then(res => res.json())
                .then(data => {
                    if (data.success && data.confessions && data.confessions.length > 0) {
                        grid.innerHTML = ''; // "Yükleniyor..." yazısını temizle
                        
                        data.confessions.forEach(conf => {
                            const card = document.createElement('div');
                            card.className = 'night-card p-6 rounded-xl shadow-lg border transition hover:-translate-y-1';
                            
                            // Avatar stilleri
                            const avatarStyle = 'pixel-art'; // Basitlik için sabit, isterseniz dinamik yapabilirsiniz
                            const username = conf.is_anonymous == 1 ? 'Anonim Gececi' : conf.username;
                            
                            card.innerHTML = `
                                <div class="flex justify-between items-start mb-4">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 rounded-full bg-indigo-900 flex items-center justify-center text-xl overflow-hidden">
                                            <img src="https://api.dicebear.com/8.x/${avatarStyle}/svg?seed=${encodeURIComponent(username)}" alt="avatar" class="w-full h-full">
                                        </div>
                                        <div>
                                            <p class="font-bold text-indigo-300">${username}</p>
                                            <p class="text-xs text-slate-500">${conf.time_ago}</p>
                                        </div>
                                    </div>
                                    <a href="view_confession.php?id=${conf.id}" class="text-xs text-slate-500 hover:text-indigo-400">Görüntüle &rarr;</a>
                                </div>
                                <p class="text-slate-300 leading-relaxed break-words">
                                    ${conf.content}
                                </p>
                                <div class="mt-4 pt-4 border-t border-slate-700 flex justify-between items-center text-slate-500">
                                    <div class="flex space-x-4">
                                        <span class="flex items-center space-x-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                                            <span class="text-xs">${conf.likes || 0}</span>
                                        </span>
                                         <span class="flex items-center space-x-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 5.523-4.477 10-10 10S1 17.523 1 12 5.477 2 11 2s10 4.477 10 10z"></path></svg>
                                            <span class="text-xs">${conf.comments || 0}</span>
                                        </span>
                                    </div>
                                    <span class="text-xs">🌙 Gece Modu</span>
                                </div>
                            `;
                            grid.appendChild(card);
                        });
                    } else {
                        grid.innerHTML = '<p class="col-span-2 text-center text-slate-500 py-8">Henüz bu gecenin sırrı paylaşılmadı. İlk sen ol!</p>';
                    }
                })
                .catch(err => {
                    console.error("Gece itirafları yüklenirken hata:", err);
                    grid.innerHTML = '<p class="col-span-2 text-center text-red-500 py-8">İçerikler yüklenirken bir hata oluştu.</p>';
                });
        }
        
        // Sayfa yüklendiğinde çalıştır
        loadNightConfessions();


        // 2. Gece Modu Butonu İşlevi
        const nightBtn = document.getElementById('openNightConfessionModal');
        
        if(nightBtn) {
            nightBtn.addEventListener('click', () => {
                
                // Global fonksiyonu dene (En sağlıklısı)
                if (typeof openConfessionModal === 'function') {
                    openConfessionModal();
                    // Başlığı değiştir
                    const modalTitle = document.getElementById('modalTitle');
                    if(modalTitle) modalTitle.textContent = 'Geceye Fısılda...';
                    
                    // Etiketi ekle
                    setTimeout(() => {
                        const textarea = document.getElementById('confession');
                        if(textarea) {
                            textarea.value = "#Gece "; // Bu etiket sunucuda yakalanıp kategori 'Gece' yapılacak
                            textarea.focus();
                        }
                    }, 100);
                    return;
                }
                
                // Yedek plan
                const modal = document.getElementById('confessionModal');
                const modalContent = document.getElementById('modalContent');
                
                if (modal) {
                    modal.classList.remove('hidden');
                    if(modalContent) {
                        modalContent.classList.remove('-translate-y-20', 'opacity-0');
                    }
                    const modalTitle = document.getElementById('modalTitle');
                    if(modalTitle) modalTitle.textContent = 'Geceye Fısılda...';
                    
                    const textarea = document.getElementById('confession');
                    if(textarea) {
                        textarea.value = "#Gece ";
                        textarea.focus();
                    }
                } else {
                    alert("Hata: İtiraf formu yüklenemedi. Lütfen sayfayı yenileyin.");
                }
            });
        }
    }
});
</script>