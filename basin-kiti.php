<?php
// basin-kiti.php - Medya ve basın mensupları için kaynaklar
require_once 'includes/init.php';

// Sayfa Başlığı ve SEO
$page_title = "Basın Kiti - Aynenn.com";
$meta_description = "Aynenn.com marka varlıkları, logolar, bannerlar ve basın bültenleri. Medya kullanımı için resmi materyaller.";
$canonical_url = ($base_url ?? '') . '/basin-kiti.php';

include 'templates/header.php';
include 'templates/main_header.php';
?>

<!-- Sayfa Stilleri -->
<style>
    .download-card {
        transition: all 0.3s ease;
    }
    .download-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
    }
    .color-swatch {
        height: 100px;
        border-radius: 0.75rem;
        position: relative;
        overflow: hidden;
        box-shadow: inset 0 2px 4px 0 rgba(0, 0, 0, 0.05);
    }
    .color-info {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: rgba(255, 255, 255, 0.9);
        padding: 0.5rem;
        font-size: 0.75rem;
        font-weight: 600;
        text-align: center;
        backdrop-filter: blur(2px);
    }
</style>

<main class="bg-slate-50 pb-12">
    
    <!-- 1. HERO ALANI -->
    <div class="bg-white border-b border-slate-200">
        <div class="container mx-auto px-4 py-16 lg:py-24 text-center max-w-4xl">
            <span class="inline-block py-1 px-3 rounded-full bg-emerald-100 text-emerald-700 text-xs font-bold tracking-wider uppercase mb-4">Medya & Basın</span>
            <h1 class="text-4xl lg:text-6xl font-extrabold text-slate-900 mb-6 tracking-tight">
                Hikayemizi Anlatmamıza <br class="hidden sm:block" /> <span class="text-[#34D399]">Yardımcı Olun</span>
            </h1>
            <p class="text-lg text-slate-600 mb-8 leading-relaxed max-w-2xl mx-auto">
                Aynenn.com hakkında yazacağınız haberler, blog yazıları ve içerikler için ihtiyacınız olan tüm resmi logolar, görseller ve marka bilgileri burada.
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="#assets" class="inline-flex justify-center items-center px-6 py-3 border border-transparent text-base font-medium rounded-lg text-white bg-slate-900 hover:bg-slate-800 transition-colors shadow-lg">
                    Varlıkları İndir
                </a>
                <a href="#about" class="inline-flex justify-center items-center px-6 py-3 border border-slate-300 text-base font-medium rounded-lg text-slate-700 bg-white hover:bg-slate-50 transition-colors">
                    Hakkımızda
                </a>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-4 py-12 max-w-6xl">
        
        <!-- 2. HAKKIMIZDA (Proje Tanıtımı) -->
        <section id="about" class="mb-16 scroll-mt-24">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-3xl font-bold text-slate-900 mb-6">Aynenn.com Nedir?</h2>
                    <div class="prose prose-slate text-slate-600">
                        <p class="mb-4">
                            <strong>Aynenn.com</strong>, kullanıcıların kimliklerini gizleyerek içlerini dökebildikleri, yapay zeka (AI) ile güçlendirilmiş ve oyunlaştırma öğeleriyle zenginleştirilmiş modern bir itiraf ve topluluk platformudur.
                        </p>
                        <p class="mb-4">
                            Klasik forum yapısının ötesine geçerek, kullanıcının duygusal durumunu anlayan ve buna göre etkileşim sunan bir altyapıya sahiptir. Sosyal medyanın getirdiği "mükemmel görünme" baskısını ortadan kaldırarak, insanların iç dünyalarını özgürce yansıtabilecekleri dijital bir sığınaktır.
                        </p>
                        <div class="flex flex-wrap gap-2 mt-6">
                            <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-semibold">Yapay Zeka</span>
                            <span class="px-3 py-1 bg-emerald-100 text-emerald-700 rounded-full text-sm font-semibold">Tam Anonimlik</span>
                            <span class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full text-sm font-semibold">Gamification</span>
                            <span class="px-3 py-1 bg-purple-100 text-purple-700 rounded-full text-sm font-semibold">Duygu Analizi</span>
                        </div>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-xl border border-slate-100 transform rotate-1 hover:rotate-0 transition-transform duration-500">
                    <!-- Yüklenen Banner Görseli -->
                    <img src="assets/img/press/11.jpg" alt="Aynenn Platform Özellikleri" class="w-full h-auto rounded-lg">
                </div>
            </div>
        </section>

        <!-- 3. MARKA VARLIKLARI (Logolar) -->
        <section id="assets" class="mb-16 scroll-mt-24">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-2xl font-bold text-slate-900">Logolar & Simgeler</h2>
                <a href="#" onclick="alert('Tüm varlıklar yakında .zip olarak indirilebilecek.'); return false;" class="text-emerald-600 font-semibold hover:underline text-sm flex items-center">
                    Tümünü İndir (.zip) <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                
                <!-- Logo 1: Yatay (Yeşil) -->
                <div class="download-card bg-white p-6 rounded-xl border border-slate-200 text-center group">
                    <div class="h-32 flex items-center justify-center bg-slate-50 rounded-lg mb-4 p-4">
                        <img src="assets/img/press/8.jpg" alt="Aynenn Yatay Logo" class="max-h-full max-w-full object-contain">
                    </div>
                    <h3 class="font-bold text-slate-800 mb-1">Yatay Logo (Yeşil)</h3>
                    <p class="text-xs text-slate-400 mb-4">JPG • 1200x600px</p>
                    <a href="assets/img/press/8.jpg" download="aynenn-logo-yatay.jpg" class="w-full block py-2 px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-sm font-medium transition-colors">
                        İndir
                    </a>
                </div>

                <!-- Logo 2: Yatay (Koyu) -->
                <div class="download-card bg-white p-6 rounded-xl border border-slate-200 text-center group">
                    <div class="h-32 flex items-center justify-center bg-slate-50 rounded-lg mb-4 p-4">
                        <img src="assets/img/press/7.jpg" alt="Aynenn Yatay Logo Koyu" class="max-h-full max-w-full object-contain">
                    </div>
                    <h3 class="font-bold text-slate-800 mb-1">Yatay Logo (Koyu)</h3>
                    <p class="text-xs text-slate-400 mb-4">JPG • 1200x600px</p>
                    <a href="assets/img/press/7.jpg" download="aynenn-logo-koyu.jpg" class="w-full block py-2 px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-sm font-medium transition-colors">
                        İndir
                    </a>
                </div>

                <!-- Logo 3: Simge (Kare) -->
                <div class="download-card bg-white p-6 rounded-xl border border-slate-200 text-center group">
                    <div class="h-32 flex items-center justify-center bg-slate-50 rounded-lg mb-4 p-4">
                        <img src="assets/img/press/6.jpg" alt="Aynenn Simge" class="max-h-full max-w-full object-contain rounded-full">
                    </div>
                    <h3 class="font-bold text-slate-800 mb-1">Simge / App Icon</h3>
                    <p class="text-xs text-slate-400 mb-4">JPG • 1024x1024px</p>
                    <a href="assets/img/press/6.jpg" download="aynenn-icon.jpg" class="w-full block py-2 px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-sm font-medium transition-colors">
                        İndir
                    </a>
                </div>

                <!-- Logo 4: Alternatif -->
                <div class="download-card bg-white p-6 rounded-xl border border-slate-200 text-center group">
                    <div class="h-32 flex items-center justify-center bg-slate-50 rounded-lg mb-4 p-4">
                        <img src="assets/img/press/5.jpg" alt="Aynenn Logo Alternatif" class="max-h-full max-w-full object-contain">
                    </div>
                    <h3 class="font-bold text-slate-800 mb-1">Logo (Dairesel BG)</h3>
                    <p class="text-xs text-slate-400 mb-4">JPG • 1024x1024px</p>
                    <a href="assets/img/press/5.jpg" download="aynenn-logo-circle.jpg" class="w-full block py-2 px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-sm font-medium transition-colors">
                        İndir
                    </a>
                </div>

            </div>
        </section>

        <!-- 4. TANITIM GÖRSELLERİ (Bannerlar) -->
        <section class="mb-16">
            <h2 class="text-2xl font-bold text-slate-900 mb-8">Tanıtım Görselleri & Bannerlar</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <!-- Banner 1: Özellikler -->
                <div class="group relative overflow-hidden rounded-2xl shadow-lg">
                    <img src="assets/img/press/4.jpg" alt="Platform Özellikleri" class="w-full h-auto object-cover transition-transform duration-500 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-6">
                        <div class="text-white w-full">
                            <h3 class="font-bold text-lg">Platform Özellikleri Genel Bakış</h3>
                            <a href="assets/img/press/4.jpg" download class="mt-2 inline-flex items-center text-sm hover:text-emerald-300">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                Yüksek Çözünürlük İndir
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Banner 2: Yeni Nesil -->
                <div class="group relative overflow-hidden rounded-2xl shadow-lg">
                    <img src="assets/img/press/3.jpg" alt="Yeni Nesil Sosyal Platform" class="w-full h-auto object-cover transition-transform duration-500 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-6">
                        <div class="text-white w-full">
                            <h3 class="font-bold text-lg">"Yeni Nesil Anonim Sosyal Platform"</h3>
                            <a href="assets/img/press/3.jpg" download class="mt-2 inline-flex items-center text-sm hover:text-emerald-300">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                Yüksek Çözünürlük İndir
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Banner 3: Marka Kimliği -->
                <div class="group relative overflow-hidden rounded-2xl shadow-lg">
                    <img src="assets/img/press/2.jpg" alt="Yeni Marka Kimliği" class="w-full h-auto object-cover transition-transform duration-500 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-6">
                        <div class="text-white w-full">
                            <h3 class="font-bold text-lg">Marka Kimliği Tanıtımı</h3>
                            <a href="assets/img/press/2.jpg" download class="mt-2 inline-flex items-center text-sm hover:text-emerald-300">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                Yüksek Çözünürlük İndir
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Banner 4: Soyut -->
                <div class="group relative overflow-hidden rounded-2xl shadow-lg">
                    <img src="assets/img/press/1.jpg" alt="Soyut Marka Görseli" class="w-full h-auto object-cover transition-transform duration-500 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-6">
                        <div class="text-white w-full">
                            <h3 class="font-bold text-lg">Soyut Arka Plan / Marka Görseli</h3>
                            <a href="assets/img/press/1.jpg" download class="mt-2 inline-flex items-center text-sm hover:text-emerald-300">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                Yüksek Çözünürlük İndir
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- 5. MARKA RENKLERİ -->
        <section class="mb-16">
            <h2 class="text-2xl font-bold text-slate-900 mb-6">Renk Paleti</h2>
            <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-6 gap-4">
                <div>
                    <div class="color-swatch bg-[#34D399]">
                        <div class="color-info">#34D399</div>
                    </div>
                    <p class="text-center text-sm font-medium mt-2 text-slate-700">Emerald 400</p>
                    <p class="text-center text-xs text-slate-500">Ana Marka Rengi</p>
                </div>
                <div>
                    <div class="color-swatch bg-[#10B981]">
                        <div class="color-info">#10B981</div>
                    </div>
                    <p class="text-center text-sm font-medium mt-2 text-slate-700">Emerald 500</p>
                    <p class="text-center text-xs text-slate-500">Vurgu & Butonlar</p>
                </div>
                <div>
                    <div class="color-swatch bg-[#059669]">
                        <div class="color-info">#059669</div>
                    </div>
                    <p class="text-center text-sm font-medium mt-2 text-slate-700">Emerald 600</p>
                    <p class="text-center text-xs text-slate-500">Hover & Başlıklar</p>
                </div>
                <div>
                    <div class="color-swatch bg-[#1E293B]">
                        <div class="color-info">#1E293B</div>
                    </div>
                    <p class="text-center text-sm font-medium mt-2 text-slate-700">Slate 800</p>
                    <p class="text-center text-xs text-slate-500">Metin & Koyu Mod</p>
                </div>
            </div>
        </section>

        <!-- 6. İLETİŞİM -->
        <section class="bg-slate-900 rounded-2xl p-8 md:p-12 text-white text-center">
            <h2 class="text-3xl font-bold mb-4">Basın İletişim</h2>
            <p class="text-slate-300 mb-8 max-w-2xl mx-auto">
                Röportaj talepleri, detaylı bilgi veya özel görsel istekleri için medya ekibimizle iletişime geçmekten çekinmeyin.
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-6">
                <div class="flex items-center justify-center space-x-2">
                    <div class="bg-slate-800 p-2 rounded-lg">
                        <svg class="w-6 h-6 text-[#34D399]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </div>
                    <div class="text-left">
                        <p class="text-xs text-slate-400 uppercase tracking-wider">Genel İletişim</p>
                        <a href="mailto:iletisim@aynenn.com" class="font-bold hover:text-[#34D399] transition-colors">iletisim@aynenn.com</a>
                    </div>
                </div>
                <div class="flex items-center justify-center space-x-2">
                    <div class="bg-slate-800 p-2 rounded-lg">
                        <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path></svg>
                    </div>
                    <div class="text-left">
                        <p class="text-xs text-slate-400 uppercase tracking-wider">Yasal & Kurumsal</p>
                        <a href="mailto:legal@aynenn.com" class="font-bold hover:text-blue-400 transition-colors">legal@aynenn.com</a>
                    </div>
                </div>
            </div>
        </section>

    </div>
</main>

<?php include 'templates/footer.php'; ?>