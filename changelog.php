<?php
// changelog.php - Sitenin güncelleme geçmişini gösterir.
require_once 'includes/init.php';

$page_title = "Değişiklik Günlüğü - Aynenn.com";
$meta_description = "Aynenn.com platformunda yapılan son güncellemeler, yenilikler ve düzeltmeler.";
$canonical_url = ($base_url ?? '') . '/changelog.php';

include 'templates/header.php';
?>

<div id="mainContent" data-page="changelog">
    <?php 
    if ($user_is_logged_in) {
        include 'templates/main_header.php'; 
    } else {
        // Basit header (Giriş yapmamışsa)
        echo '<div class="bg-white/80 backdrop-blur-sm sticky top-0 z-20 border-b border-slate-200"><div class="container mx-auto px-4 py-3"><a href="index.php" class="text-2xl font-bold text-[#34D399]">aynenn<span class="text-slate-700">.com</span></a></div></div>';
    }
    ?>

    <main class="container mx-auto px-4 lg:px-6 py-8 max-w-4xl">
        
        <!-- Başlık Alanı -->
        <div class="text-center mb-12">
            <span class="inline-block py-1 px-3 rounded-full bg-indigo-100 text-indigo-700 text-xs font-bold tracking-wider uppercase mb-2">Geliştirme Süreci</span>
            <h1 class="text-3xl md:text-4xl font-extrabold text-slate-800 mb-4">Değişiklik Günlüğü</h1>
            <p class="text-lg text-slate-600 max-w-2xl mx-auto">
                Platformumuzu daha iyi hale getirmek için sürekli çalışıyoruz. İşte son yaptığımız güncellemeler ve eklediğimiz özellikler.
            </p>
        </div>

        <!-- Timeline Alanı -->
        <div class="relative border-l-4 border-slate-200 ml-3 md:ml-6 space-y-12" id="changelog-timeline">
            <div class="text-center py-8">
                <div class="spinner w-8 h-8 border-4 border-slate-200 border-t-emerald-500 rounded-full animate-spin mx-auto"></div>
                <p class="text-slate-500 mt-2">Yükleniyor...</p>
            </div>
        </div>
        
        <!-- Alt Bilgi -->
        <div class="mt-16 text-center border-t border-slate-200 pt-8">
            <p class="text-slate-500">Bir hata mı buldunuz veya bir öneriniz mi var?</p>
            <a href="destek.php" class="inline-block mt-2 text-emerald-600 font-semibold hover:underline">Bize Bildirin &rarr;</a>
        </div>

    </main>

    <?php include 'templates/footer.php'; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', async () => {
    const timelineContainer = document.getElementById('changelog-timeline');
    
    try {
        // JSON dosyasını çek
        const response = await fetch('api/changelog_data.json'); // Dosya yoluna dikkat edin
        if (!response.ok) throw new Error("Veri yüklenemedi");
        
        const logs = await response.json();
        
        timelineContainer.innerHTML = ''; // Yükleniyor yazısını temizle

        logs.forEach((log, index) => {
            // Renk ve İkon Seçimi
            let typeClass = 'bg-slate-500';
            let typeIcon = '<svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>';
            
            if (log.type === 'major') {
                typeClass = 'bg-emerald-500 ring-4 ring-emerald-100';
                typeIcon = '<svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>';
            } else if (log.type === 'feature') {
                typeClass = 'bg-blue-500 ring-4 ring-blue-100';
                typeIcon = '<svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>';
            } else if (log.type === 'fix') {
                typeClass = 'bg-amber-500 ring-4 ring-amber-100';
                typeIcon = '<svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>';
            }

            const dateObj = new Date(log.date);
            const formattedDate = dateObj.toLocaleDateString('tr-TR', { day: 'numeric', month: 'long', year: 'numeric' });

            const html = `
                <div class="relative pl-8 md:pl-12">
                    <!-- Nokta / İkon -->
                    <div class="absolute -left-[11px] top-0 w-6 h-6 md:w-8 md:h-8 rounded-full ${typeClass} flex items-center justify-center shadow-sm z-10">
                        ${typeIcon}
                    </div>
                    
                    <!-- İçerik Kartı -->
                    <div class="flex flex-col sm:flex-row sm:items-baseline sm:justify-between mb-2">
                        <h2 class="text-xl font-bold text-slate-800">
                            v${log.version} 
                            <span class="text-base font-normal text-slate-500 ml-2">- ${log.title}</span>
                        </h2>
                        <span class="text-sm text-slate-400 font-medium shrink-0 mt-1 sm:mt-0">${formattedDate}</span>
                    </div>
                    
                    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm hover:shadow-md transition-shadow">
                        <ul class="space-y-3">
                            ${log.changes.map(change => `
                                <li class="flex items-start text-slate-600">
                                    <svg class="w-5 h-5 text-emerald-500 mr-3 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    <span>${change}</span>
                                </li>
                            `).join('')}
                        </ul>
                    </div>
                </div>
            `;
            
            timelineContainer.insertAdjacentHTML('beforeend', html);
        });

    } catch (error) {
        timelineContainer.innerHTML = `<div class="p-4 bg-red-50 text-red-600 rounded-lg border border-red-200 text-center">Veriler yüklenirken bir hata oluştu.</div>`;
        console.error(error);
    }
});
</script>