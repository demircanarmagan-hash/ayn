<?php
// destek.php - Sitenin SSS ve Destek Bileti (Ticket) sayfası
// (Eski yardim.php'nin yerini alır)
require_once 'includes/init.php';
require_once 'includes/functions.php';

$page_title = "Destek Merkezi - Aynenn.com";
$meta_description = "Aynenn.com nasıl çalışır? Sıkça Sorulan Sorular, Karma puanı, mağaza ve destek bileti sistemi.";
$canonical_url = ($base_url ?? '') . '/destek.php';

include 'templates/header.php';
include 'templates/main_header.php';
?>

<!-- === ANA İÇERİK BAŞLANGICI === -->
<main class="container mx-auto px-4 py-8 max-w-4xl">

    <!-- 1. BAŞLIK (HERO) ALANI -->
    <div class="mb-12 p-8 bg-gradient-to-r from-emerald-500 to-green-600 text-white rounded-2xl shadow-xl text-center">
        <div class="flex items-center justify-center space-x-3">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
            <h1 class="text-4xl font-extrabold">
                Destek Merkezi
            </h1>
        </div>
        <p class="text-lg text-emerald-100 mt-4 max-w-lg mx-auto">
            Aklınıza takılan bir soru mu var? Cevabı burada bulabilir veya bize bir bilet gönderebilirsiniz.
        </p>
    </div>

    <!-- 2. SEKME (TAB) KONTROLLERİ -->
    <div class="mb-6 bg-white rounded-2xl shadow-lg border border-slate-200 p-2 flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-2">
        <button id="tab-btn-sss" class="tab-btn active-tab flex-1 whitespace-nowrap py-3 px-5 rounded-lg font-bold text-base transition-all duration-300">
            Sıkça Sorulan Sorular
        </button>
        <button id="tab-btn-tickets" class="tab-btn inactive-tab flex-1 whitespace-nowrap py-3 px-5 rounded-lg font-bold text-base transition-all duration-300 <?php echo !$user_is_logged_in ? 'hidden' : ''; ?>">
            Biletlerim
        </button>
        <button id="tab-btn-new" class="tab-btn inactive-tab flex-1 whitespace-nowrap py-3 px-5 rounded-lg font-bold text-base transition-all duration-300 <?php echo !$user_is_logged_in ? 'hidden' : ''; ?>">
            Yeni Bilet Oluştur
        </button>
    </div>
    
    <!-- Giriş Yapmamış Kullanıcılar İçin Uyarı -->
    <?php if (!$user_is_logged_in): ?>
        <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 p-4 rounded-lg text-center">
            Destek bileti oluşturmak veya mevcut biletlerinizi görmek için lütfen <a href="login.php" class="font-bold underline">giriş yapın</a>.
        </div>
    <?php endif; ?>


    <!-- 3. SEKME İÇERİKLERİ -->
    <div class="bg-white rounded-2xl shadow-lg border border-slate-200 p-6 sm:p-8">
        
        <!-- =================================== -->
        <!-- TAB 1: Sıkça Sorulan Sorular (SSS) -->
        <!-- =================================== -->
        <!-- (İçerik eski yardim.php dosyanızdan kopyalandı) -->
        <div id="tab-panel-sss" class="tab-panel">
            <h2 class="text-3xl font-bold text-slate-800 mb-8 text-center">Sıkça Sorulan Sorular</h2>
            <div class="space-y-4">
                
                <!-- BÖLÜM: HESAP YÖNETİMİ -->
                <h3 class="text-xl font-semibold text-emerald-600 border-b-2 border-emerald-200 pb-2">Hesap & Anonimlik</h3>
                
                <details class="bg-white rounded-lg group" open>
                    <summary class="flex justify-between items-center font-medium cursor-pointer list-none p-4 text-slate-800 bg-slate-50 hover:bg-slate-100 rounded-lg transition-colors">
                        <span>İtiraflarım ve yorumlarım gerçekten anonim mi?</span>
                        <span class="transition group-open:rotate-180">
                            <svg fill="none" height="24" shape-rendering="geometricPrecision" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" viewBox="0 0 24 24" width="24"><path d="M6 9l6 6 6-6"></path></svg>
                        </span>
                    </summary>
                    <div class="text-slate-600 p-4 leading-relaxed border border-t-0 border-slate-200 rounded-b-lg">
                        <strong>Evet, eğer siz öyle isterseniz.</strong> Bir itiraf veya yorum gönderirken "Anonim olarak gönder" kutusunu işaretlerseniz, o içerik profilinizle ilişkilendirilmez ve kimse (yöneticiler dahil) o içeriğin sizden geldiğini göremez. Eğer bu kutuyu işaretlemezseniz, içeriğiniz profil adınızla yayınlanır.
                    </div>
                </details>

                <details class="bg-white rounded-lg group">
                    <summary class="flex justify-between items-center font-medium cursor-pointer list-none p-4 text-slate-800 bg-slate-50 hover:bg-slate-100 rounded-lg transition-colors">
                        <span>Şifremi unuttum, ne yapmalıyım?</span>
                        <span class="transition group-open:rotate-180">
                            <svg fill="none" height="24" shape-rendering="geometricPrecision" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" viewBox="0 0 24 24" width="24"><path d="M6 9l6 6 6-6"></path></svg>
                        </span>
                    </summary>
                    <div class="text-slate-600 p-4 leading-relaxed border border-t-0 border-slate-200 rounded-b-lg">
                        Platformumuz anonimliği korumak için e-posta adresi toplamaz. Bu nedenle şifre sıfırlama işlemi, sadece kayıt olurken size verilen <strong>Kurtarma Anahtarı (Recovery Key)</strong> ile yapılabilir.<br><br>
                        <a href="forgot_password.php" class="font-medium text-emerald-600 hover:underline">Şifremi Unuttum</a> sayfasına gidin, kullanıcı adınızı ve size verilen 32 karakterlik kurtarma anahtarını girerek yeni bir şifre belirleyebilirsiniz.
                    </div>
                </details>
                
                <details class="bg-white rounded-lg group">
                    <summary class="flex justify-between items-center font-medium cursor-pointer list-none p-4 text-slate-800 bg-slate-50 hover:bg-slate-100 rounded-lg transition-colors">
                        <span>Kurtarma Anahtarımı (Recovery Key) kaybettim. Ne yapmalıyım?</span>
                        <span class="transition group-open:rotate-180">
                            <svg fill="none" height="24" shape-rendering="geometricPrecision" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" viewBox="0 0 24 24" width="24"><path d="M6 9l6 6 6-6"></path></svg>
                        </span>
                    </summary>
                    <div class="text-slate-600 p-4 leading-relaxed border border-t-0 border-slate-200 rounded-b-lg">
                        Maalesef, kurtarma anahtarı anonimliğin bir gereğidir ve hesabınıza erişmenin tek yoludur. Eğer bu anahtarı kaybettiyseniz, güvenlik nedeniyle hesabınıza tekrar erişim sağlamanız <strong>mümkün değildir</strong>. Bu durumda yeni bir hesap açmanız gerekmektedir. Lütfen yeni anahtarınızı güvenli bir yerde saklayın.
                    </div>
                </details>
                
                <!-- BÖLÜM: KARMA & MAĞAZA -->
                <h3 class="text-xl font-semibold text-emerald-600 border-b-2 border-emerald-200 pb-2 pt-6">Karma & Mağaza</h3>

                <details class="bg-white rounded-lg group">
                    <summary class="flex justify-between items-center font-medium cursor-pointer list-none p-4 text-slate-800 bg-slate-50 hover:bg-slate-100 rounded-lg transition-colors">
                        <span>Karma Puanı nedir ve nasıl kazanılır?</span>
                        <span class="transition group-open:rotate-180">
                            <svg fill="none" height="24" shape-rendering="geometricPrecision" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" viewBox="0 0 24 24" width="24"><path d="M6 9l6 6 6-6"></path></svg>
                        </span>
                    </summary>
                    <div class="text-slate-600 p-4 leading-relaxed border border-t-0 border-slate-200 rounded-b-lg">
                        Karma Puanı, platformdaki pozitif etkileşimleriniz için kazandığınız bir ödüldür. Karma puanlarınızla <a href="magaza.php" class="font-medium text-emerald-600 hover:underline">Mağaza</a>'dan alışveriş yapabilirsiniz.<br><br>
                        Puan kazanma yolları:
                        <ul class="list-disc pl-5 mt-2 space-y-1">
                            <li><strong>+5 Puan:</strong> Yeni bir itiraf paylaştığınızda (onaylanırsa).</li>
                            <li><strong>+2 Puan:</strong> Paylaştığınız bir itiraf başka bir kullanıcı tarafından beğenildiğinde.</li>
                            <li><strong>+1 Puan:</strong> <a href="kapisma.php" class="font-medium text-emerald-600 hover:underline">Kapışma</a> sayfasında oy kullandığınızda.</li>
                        </ul>
                    </div>
                </details>
                
                <details class="bg-white rounded-lg group">
                    <summary class="flex justify-between items-center font-medium cursor-pointer list-none p-4 text-slate-800 bg-slate-50 hover:bg-slate-100 rounded-lg transition-colors">
                        <span>Rütbeler nedir? (Fısıldayan, Sırdaş vb.)</span>
                        <span class="transition group-open:rotate-180">
                            <svg fill="none" height="24" shape-rendering="geometricPrecision" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" viewBox="0 0 24 24" width="24"><path d="M6 9l6 6 6-6"></path></svg>
                        </span>
                    </summary>
                    <div class="text-slate-600 p-4 leading-relaxed border border-t-0 border-slate-200 rounded-b-lg">
                        Rütbeler, toplam Karma Puanınıza göre profilinizde görünen unvanlardır. Topluluğa ne kadar çok katkı sağladığınızı gösterir. Daha fazla puan toplayarak "Fısıldayan" rütbesinden "Aynenn'in Ruhu" rütbesine kadar yükselebilirsiniz.
                    </div>
                </details>

                <details class="bg-white rounded-lg group">
                    <summary class="flex justify-between items-center font-medium cursor-pointer list-none p-4 text-slate-800 bg-slate-50 hover:bg-slate-100 rounded-lg transition-colors">
                        <span>Satın aldığım "Çerçeve" veya "Rozeti" nasıl kullanırım?</span>
                        <span class="transition group-open:rotate-180">
                            <svg fill="none" height="24" shape-rendering="geometricPrecision" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" viewBox="0 0 24 24" width="24"><path d="M6 9l6 6 6-6"></path></svg>
                        </span>
                    </summary>
                    <div class="text-slate-600 p-4 leading-relaxed border border-t-0 border-slate-200 rounded-b-lg">
                        <a href="magaza.php" class="font-medium text-emerald-600 hover:underline">Mağaza</a>'dan satın aldığınız tüm kozmetik ürünler (çerçeveler, rozetler) <a href="profile.php" class="font-medium text-emerald-600 hover:underline">Profil</a> sayfanızdaki "Envanterim" bölümüne eklenir. Bu bölümden istediğiniz öğeyi "Aktif Et" veya "Devre Dışı Bırak" butonlarına basarak yönetebilirsiniz.
                    </div>
                </details>
                
                <details class="bg-white rounded-lg group">
                    <summary class="flex justify-between items-center font-medium cursor-pointer list-none p-4 text-slate-800 bg-slate-50 hover:bg-slate-100 rounded-lg transition-colors">
                        <span>Bir itirafa nasıl hediye gönderirim?</span>
                        <span class="transition group-open:rotate-180">
                            <svg fill="none" height="24" shape-rendering="geometricPrecision" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" viewBox="0 0 24 24" width="24"><path d="M6 9l6 6 6-6"></path></svg>
                        </span>
                    </summary>
                    <div class="text-slate-600 p-4 leading-relaxed border border-t-0 border-slate-200 rounded-b-lg">
                        Önce <a href="magaza.php" class="font-medium text-emerald-600 hover:underline">Mağaza</a>'dan "Hediye" (Gift) tipinde bir ürün satın almanız gerekir. Bu ürün envanterinize eklenir. Daha sonra, hediye göndermek istediğiniz itirafın detay sayfasına (`view_confession.php`) gidin ve oradaki "Hediye Gönder" butonuna tıklayın. Açılan pencereden envanterinizdeki hediyeyi seçerek gönderebilirsiniz.
                    </div>
                </details>

                <!-- BÖLÜM: ÖZELLİKLER -->
                <h3 class="text-xl font-semibold text-emerald-600 border-b-2 border-emerald-200 pb-2 pt-6">Platform Özellikleri</h3>

                <details class="bg-white rounded-lg group">
                    <summary class="flex justify-between items-center font-medium cursor-pointer list-none p-4 text-slate-800 bg-slate-50 hover:bg-slate-100 rounded-lg transition-colors">
                        <span>Düello ve Kapışma arasındaki fark nedir?</span>
                        <span class="transition group-open:rotate-180">
                            <svg fill="none" height="24" shape-rendering="geometricPrecision" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" viewBox="0 0 24 24" width="24"><path d="M6 9l6 6 6-6"></path></svg>
                        </span>
                    </summary>
                    <div class="text-slate-600 p-4 leading-relaxed border border-t-0 border-slate-200 rounded-b-lg">
                        <ul class="list-disc pl-5 space-y-2">
                            <li><strong><a href="duello.php" class="font-medium text-emerald-600 hover:underline">Düello</a>:</strong> Her gün yapay zeka tarafından belirlenen tek bir tartışma konusudur (Örn: "Sosyal medya insanları yalnızlaştırır"). Kullanıcılar "Katılıyorum" veya "Katılmıyorum" diyerek bu konu hakkında yorum yaparlar.</li>
                            <li><strong><a href="kapisma.php" class="font-medium text-emerald-600 hover:underline">Kapışma</a>:</strong> Sistemden rastgele seçilen iki itirafın karşı karşıya geldiği bir oylama arenasıdır. Hangi itirafın "daha şok edici, komik veya üzücü" olduğuna siz karar verirsiniz.</li>
                        </ul>
                    </div>
                </details>

                <details class="bg-white rounded-lg group">
                    <summary class="flex justify-between items-center font-medium cursor-pointer list-none p-4 text-slate-800 bg-slate-50 hover:bg-slate-100 rounded-lg transition-colors">
                        <span>AI Araçları (Yazımı Geliştir / Destek Al) nedir?</span>
                        <span class="transition group-open:rotate-180">
                            <svg fill="none" height="24" shape-rendering="geometricPrecision" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" viewBox="0 0 24 24" width="24"><path d="M6 9l6 6 6-6"></path></svg>
                        </span>
                    </summary>
                    <div class="text-slate-600 p-4 leading-relaxed border border-t-0 border-slate-200 rounded-b-lg">
                        "İtiraf Et" kutusundaki AI Araçları, Google Gemini yapay zekasını kullanır:
                        <ul class="list-disc pl-5 mt-2 space-y-1">
                            <li><strong>Konu Bul (İlham Al):</strong> Ne yazacağınızı bilmiyorsanız, AI size rastgele bir itiraf konusu önerir.</li>
                            <li><strong>Yazımı Geliştir:</strong> Yazdığınız itirafı (anlamını değiştirmeden) daha akıcı veya etkileyici hale getirmek için yeniden yazar.</li>
                            <li><strong>Destek Al:</strong> Paylaştığınız itirafa karşı AI'ın size teselli edici, yargılamayan, destekleyici bir yanıt vermesini sağlar.</li>
                        </ul>
                    </div>
                </details>
                
                <details class="bg-white rounded-lg group">
                    <summary class="flex justify-between items-center font-medium cursor-pointer list-none p-4 text-slate-800 bg-slate-50 hover:bg-slate-100 rounded-lg transition-colors">
                        <span>Etiket (#hashtag) sistemi nasıl çalışır?</span>
                        <span class="transition group-open:rotate-180">
                            <svg fill="none" height="24" shape-rendering="geometricPrecision" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" viewBox="0 0 24 24" width="24"><path d="M6 9l6 6 6-6"></path></svg>
                        </span>
                    </summary>
                    <div class="text-slate-600 p-4 leading-relaxed border border-t-0 border-slate-200 rounded-b-lg">
                        İtirafınızı yazarken `#` sembolü kullanarak (örn: `#pişmanlık`, `#okulhayatı`) etiketler oluşturabilirsiniz. Bu etiketler, itirafınızın benzer konulardaki diğer itiraflarla birlikte bulunmasını sağlar. Sidebar'daki "Trend Etiketler" modülünden popüler olan etiketlere göz atabilirsiniz.
                    </div>
                </details>

                <!-- BÖLÜM: GİZLİLİK VE POLİTİKALAR -->
                <h3 class="text-xl font-semibold text-emerald-600 border-b-2 border-emerald-200 pb-2 pt-6">Topluluk & Güvenlik</h3>
                
                <details class="bg-white rounded-lg group">
                    <summary class="flex justify-between items-center font-medium cursor-pointer list-none p-4 text-slate-800 bg-slate-50 hover:bg-slate-100 rounded-lg transition-colors">
                        <span>Uygunsuz bir içerik (itiraf/yorum) gördüm, ne yapmalıyım?</span>
                        <span class="transition group-open:rotate-180">
                            <svg fill="none" height="24" shape-rendering="geometricPrecision" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" viewBox="0 0 24 24" width="24"><path d="M6 9l6 6 6-6"></path></svg>
                        </span>
                    </summary>
                    <div class="text-slate-600 p-4 leading-relaxed border border-t-0 border-slate-200 rounded-b-lg">
                        Her itirafın ve yorumun yanında bulunan üç nokta (<b>...</b>) menüsünden "Bildir" butonuna tıklayabilirsiniz. Bu bildirim, yöneticilerin (admin) incelemesi için <a href="reports.php" class="font-medium text-emerald-600 hover:underline">Raporlar</a> paneline düşer.
                    </div>
                </details>
                
                <details class="bg-white rounded-lg group">
                    <summary class="flex justify-between items-center font-medium cursor-pointer list-none p-4 text-slate-800 bg-slate-50 hover:bg-slate-100 rounded-lg transition-colors">
                        <span>Gönderdiğim içerik neden "Onay Bekliyor" olarak görünüyor?</span>
                        <span class="transition group-open:rotate-180">
                            <svg fill="none" height="24" shape-rendering="geometricPrecision" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" viewBox="0 0 24 24" width="24"><path d="M6 9l6 6 6-6"></path></svg>
                        </span>
                    </summary>
                    <div class="text-slate-600 p-4 leading-relaxed border border-t-0 border-slate-200 rounded-b-lg">
                        Topluluk kurallarını korumak için, paylaşımlarınız otomatik bir moderasyon filtresinden geçer. Eğer içeriğinizde argo, küfür veya potansiyel olarak kuralları ihlal eden kelimeler tespit edilirse, yayınlanmadan önce bir yönetici tarafından incelenmek üzere "Onay Bekliyor" durumuna alınır. Yöneticilerimiz en kısa sürede içeriği inceleyecektir.
                    </div>
                </details>
                
                <details class="bg-white rounded-lg group">
                    <summary class="flex justify-between items-center font-medium cursor-pointer list-none p-4 text-slate-800 bg-slate-50 hover:bg-slate-100 rounded-lg transition-colors">
                        <span>Yasal konular (Gizlilik, KVKK vb.) hakkında nereden bilgi alabilirim?</span>
                        <span class="transition group-open:rotate-180">
                            <svg fill="none" height="24" shape-rendering="geometricPrecision" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" viewBox="0 0 24 24" width="24"><path d="M6 9l6 6 6-6"></path></svg>
                        </span>
                    </summary>
                    <div class="text-slate-600 p-4 leading-relaxed border border-t-0 border-slate-200 rounded-b-lg">
                        Tüm yasal politikalarımıza ve iletişim bilgilerimize sayfanın en altındaki (footer) linklerden veya aşağıdaki bağlantılardan ulaşabilirsiniz:
                        <ul class="list-disc pl-5 mt-2 space-y-1">
                            <li><a href="kullanim-kosullari.php" class="font-medium text-emerald-600 hover:underline">Kullanım Koşulları</a></li>
                            <li><a href="gizlilik-politikasi.php" class="font-medium text-emerald-600 hover:underline">Gizlilik Politikası</a></li>
                            <li><a href="kvkk-aydinlatma-metni.php" class="font-medium text-emerald-600 hover:underline">KVKK Aydınlatma Metni</a></li>
                            <li><a href="cerez-politikasi.php" class="font-medium text-emerald-600 hover:underline">Çerez Politikası</a></li>
                            <li><a href="icerik-kaldirma.php" class="font-medium text-emerald-600 hover:underline">İçerik Kaldırma Talebi</a></li>
                        </ul>
                    </div>
                </details>

            </div>
        </div>

        <!-- =================================== -->
        <!-- TAB 2: Biletlerim (Dinamik) -->
        <!-- =================================== -->
        <div id="tab-panel-tickets" class="tab-panel hidden">
            <h2 class="text-3xl font-bold text-slate-800 mb-8 text-center">Destek Biletlerim</h2>
            <div id="ticket-list-container" class="space-y-4">
                <!-- Biletler buraya JS ile yüklenecek -->
                <p class="text-center text-slate-500 py-8">Biletleriniz yükleniyor...</p>
            </div>
        </div>
        
        <!-- =================================== -->
        <!-- TAB 3: Yeni Bilet Oluştur (Form) -->
        <!-- =================================== -->
        <div id="tab-panel-new" class="tab-panel hidden">
            <h2 class="text-3xl font-bold text-slate-800 mb-8 text-center">Yeni Destek Bileti Oluştur</h2>
            
            <form id="new-ticket-form" class="space-y-5">
                <div id="ticket-error-message" class="hidden p-3 bg-red-50 border border-red-200 rounded-md text-sm text-red-700"></div>
                
                <div>
                    <label for="ticket-category" class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                    <select id="ticket-category" name="category" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-emerald-500 focus:border-emerald-500">
                        <option value="hesap">Hesap Sorunları (Şifre, Kurtarma Anahtarı vb.)</option>
                        <option value="teknik">Teknik Sorun (Site çalışmıyor, buton hatası vb.)</option>
                        <option value="odeme">Karma & Mağaza Sorunları</option>
                        <option value="hata">Hata Bildirimi (Bug Report)</option>
                        <option value="geri-bildirim">Öneri & Geri Bildirim</option>
                        <option value="diger">Diğer</option>
                    </select>
                </div>
                
                <div>
                    <label for="ticket-subject" class="block text-sm font-medium text-gray-700 mb-1">Konu</label>
                    <input type="text" id="ticket-subject" name="subject" required class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-emerald-500 focus:border-emerald-500" placeholder="Sorununuzu özetleyin...">
                </div>
                
                <div>
                    <label for="ticket-message" class="block text-sm font-medium text-gray-700 mb-1">Mesajınız</label>
                    <textarea id="ticket-message" name="message" rows="6" required class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-emerald-500 focus:border-emerald-500" placeholder="Lütfen sorununuzu detaylıca açıklayın..."></textarea>
                </div>
                
                <div class="text-right">
                    <button type="submit" id="submit-ticket-btn" class="inline-flex justify-center items-center py-2 px-6 border border-transparent shadow-sm text-base font-medium rounded-md text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition-colors">
                        Bileti Gönder
                    </button>
                </div>
            </form>
        </div>
        
    </div>
</main>
<!-- === ANA İÇERİK BİTİŞİ === -->

<style>
    /* Aktif sekme stili */
    .tab-btn.active-tab {
        background-color: #34D399;
        color: white;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    }
    /* Pasif sekme stili */
    .tab-btn.inactive-tab {
        background-color: #f1f5f9; /* slate-100 */
        color: #475569; /* slate-600 */
    }
    .tab-btn.inactive-tab:hover {
        background-color: #e2e8f0; /* slate-200 */
    }
    
    /* Bilet listesi stilleri */
    .ticket-card {
        border-left-width: 4px;
        transition: all 0.2s ease-in-out;
    }
    .ticket-card:hover {
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
        transform: translateY(-2px);
    }
    .ticket-card[data-status="open"] { border-color: #f59e0b; } /* amber-500 */
    .ticket-card[data-status="answered"] { border-color: #34D399; } /* emerald-500 */
    .ticket-card[data-status="closed"] { border-color: #6b7280; } /* gray-500 */
    
    .ticket-status-badge {
        font-size: 0.75rem;
        font-weight: 600;
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
    }
    .status-open { background-color: #fef3c7; color: #92400e; } /* amber-100 / amber-800 */
    .status-answered { background-color: #d1fae5; color: #065f46; } /* green-100 / green-800 */
    .status-closed { background-color: #f3f4f6; color: #374151; } /* gray-100 / gray-700 */
    
    .ticket-replies {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.5s ease-in-out, padding 0.5s ease-in-out;
        padding-top: 0;
        padding-bottom: 0;
    }
    .ticket-card.expanded .ticket-replies {
        max-height: 1000px; /* Geniş bir değer */
        padding-top: 1rem;
        padding-bottom: 1rem;
    }
    .reply-bubble {
        padding: 0.75rem 1rem;
        border-radius: 0.75rem;
        max-width: 80%;
    }
    .reply-user {
        background-color: #dbeafe; /* blue-100 */
        color: #1e3a8a; /* blue-900 */
        align-self: flex-end;
    }
    .reply-admin {
        background-color: #f3f4f6; /* gray-100 */
        color: #1f2937; /* gray-800 */
        align-self: flex-start;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
    
    const currentUserId = <?php echo json_encode($current_user_id); ?>;
    let allTickets = []; // Biletleri hafızada tut

    // Sekme Butonları
    const tabBtnSss = document.getElementById('tab-btn-sss');
    const tabBtnTickets = document.getElementById('tab-btn-tickets');
    const tabBtnNew = document.getElementById('tab-btn-new');
    
    // Sekme Panelleri
    const tabPanelSss = document.getElementById('tab-panel-sss');
    const tabPanelTickets = document.getElementById('tab-panel-tickets');
    const tabPanelNew = document.getElementById('tab-panel-new');
    
    // Biletlerim Paneli
    const ticketListContainer = document.getElementById('ticket-list-container');
    
    // Yeni Bilet Paneli
    const newTicketForm = document.getElementById('new-ticket-form');
    const submitTicketBtn = document.getElementById('submit-ticket-btn');
    const ticketErrorMessage = document.getElementById('ticket-error-message');
    
    // --- 1. SEKME YÖNETİMİ ---
    
    function setActiveTab(tabName) {
        // Tüm butonları pasif yap
        [tabBtnSss, tabBtnTickets, tabBtnNew].forEach(btn => {
            if (btn) btn.classList.replace('active-tab', 'inactive-tab');
        });
        // Tüm panelleri gizle
        [tabPanelSss, tabPanelTickets, tabPanelNew].forEach(panel => {
            if (panel) panel.classList.add('hidden');
        });
        
        // İstenen sekme ve paneli aktifleştir
        if (tabName === 'sss') {
            tabBtnSss.classList.replace('inactive-tab', 'active-tab');
            tabPanelSss.classList.remove('hidden');
        } else if (tabName === 'tickets' && tabBtnTickets) {
            tabBtnTickets.classList.replace('inactive-tab', 'active-tab');
            tabPanelTickets.classList.remove('hidden');
            loadMyTickets(); // Biletlerim sekmesine her tıklandığında listeyi yenile
        } else if (tabName === 'new' && tabBtnNew) {
            tabBtnNew.classList.replace('inactive-tab', 'active-tab');
            tabPanelNew.classList.remove('hidden');
        }
    }
    
    if (tabBtnSss) tabBtnSss.addEventListener('click', () => setActiveTab('sss'));
    if (tabBtnTickets) tabBtnTickets.addEventListener('click', () => setActiveTab('tickets'));
    if (tabBtnNew) tabBtnNew.addEventListener('click', () => setActiveTab('new'));

    // --- 2. YENİ BİLET GÖNDERME ---
    
    if (newTicketForm) {
        newTicketForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const formData = new FormData(newTicketForm);
            const data = Object.fromEntries(formData.entries());
            
            if (!data.subject || !data.message) {
                showTicketError("Lütfen konu ve mesaj alanlarını doldurun.");
                return;
            }
            
            submitTicketBtn.disabled = true;
            submitTicketBtn.textContent = 'Gönderiliyor...';
            showTicketError(null); // Hata mesajını temizle

            try {
                const response = await fetch('api/submit_ticket.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });
                const result = await response.json();
                
                if (result.success) {
                    newTicketForm.reset();
                    if(typeof showCustomToast === 'function') {
                        showCustomToast('Destek biletiniz başarıyla oluşturuldu!', 'success');
                    } else {
                        alert('Destek biletiniz başarıyla oluşturuldu!');
                    }
                    setActiveTab('tickets'); // Biletlerim sekmesine geç
                } else {
                    showTicketError(result.message || 'Bilinmeyen bir hata oluştu.');
                }
            } catch (error) {
                showTicketError('Ağ hatası: ' + error.message);
            } finally {
                submitTicketBtn.disabled = false;
                submitTicketBtn.textContent = 'Bileti Gönder';
            }
        });
    }
    
    function showTicketError(message) {
        if (!ticketErrorMessage) return;
        if (message) {
            ticketErrorMessage.textContent = message;
            ticketErrorMessage.classList.remove('hidden');
        } else {
            ticketErrorMessage.classList.add('hidden');
        }
    }

    // --- 3. BİLETLERİMİ YÜKLEME VE GÖRÜNTÜLEME ---
    
    async function loadMyTickets() {
        if (!ticketListContainer) return;
        ticketListContainer.innerHTML = '<p class="text-center text-slate-500 py-8">Biletleriniz yükleniyor...</p>';
        
        try {
            const response = await fetch('api/get_my_tickets.php');
            const result = await response.json();
            
            if (result.success) {
                allTickets = result.tickets; // Biletleri hafızaya al
                renderTicketList(allTickets);
            } else {
                ticketListContainer.innerHTML = `<p class="text-center text-red-500 py-8">${result.message}</p>`;
            }
        } catch (error) {
            ticketListContainer.innerHTML = `<p class="text-center text-red-500 py-8">Biletler yüklenirken bir hata oluştu: ${error.message}</p>`;
        }
    }
    
    function renderTicketList(tickets) {
        if (tickets.length === 0) {
            ticketListContainer.innerHTML = `
                <div class="text-center py-10">
                    <svg class="w-16 h-16 text-slate-400 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    <h3 class="mt-4 text-xl font-bold text-slate-700">Hiç destek biletiniz yok</h3>
                    <p class="text-slate-500 mt-1">Bir sorun yaşarsanız, "Yeni Bilet Oluştur" sekmesinden bize yazabilirsiniz.</p>
                </div>`;
            return;
        }
        
        ticketListContainer.innerHTML = ''; // Listeyi temizle
        tickets.forEach(ticket => {
            const card = createTicketCard(ticket);
            ticketListContainer.appendChild(card);
        });
    }

    function createTicketCard(ticket) {
        const card = document.createElement('div');
        card.className = 'ticket-card bg-white rounded-lg border border-slate-200 cursor-pointer';
        card.dataset.status = ticket.status;
        card.dataset.ticketId = ticket.id;
        
        let statusText = 'Açık';
        let statusClass = 'status-open';
        if (ticket.status === 'answered') {
            statusText = 'Yanıtlandı';
            statusClass = 'status-answered';
        } else if (ticket.status === 'closed') {
            statusText = 'Kapatıldı';
            statusClass = 'status-closed';
        }

        card.innerHTML = `
            <!-- Biletin tıklanabilir üst kısmı -->
            <div class="p-4 flex justify-between items-center">
                <div>
                    <span class="text-xs font-medium text-gray-500">Kategori: ${escapeHTML(ticket.category)}</span>
                    <h4 class="text-lg font-bold text-slate-800">${escapeHTML(ticket.subject)}</h4>
                    <p class="text-sm text-gray-500">Son Güncelleme: ${new Date(ticket.updated_at).toLocaleString('tr-TR')}</p>
                </div>
                <div class="flex flex-col items-end gap-2">
                    <span class="ticket-status-badge ${statusClass}">${statusText}</span>
                    <span class="text-slate-400 group-open:rotate-180 transition-transform">
                        <svg fill="none" height="24" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" width="24"><path d="M6 9l6 6 6-6"></path></svg>
                    </span>
                </div>
            </div>
            
            <!-- Biletin açılır-kapanır detay alanı -->
            <div class="ticket-replies border-t border-slate-200 mx-4">
                <div class="flex flex-col gap-3 p-4 bg-slate-50 rounded-b-lg">
                    <!-- Yanıtlar buraya yüklenecek -->
                    ${generateRepliesHtml(ticket.replies || [])}
                </div>
                <!-- Yanıt Formu -->
                ${ticket.status !== 'closed' ? `
                <form class="reply-form p-4 border-t border-slate-100">
                    <textarea name="message" class="w-full p-2 border border-gray-300 rounded-md text-sm" rows="3" placeholder="Yanıtınızı yazın..." required></textarea>
                    <button type="submit" class="mt-2 py-2 px-4 bg-blue-600 text-white font-semibold rounded-md text-sm hover:bg-blue-700">Yanıtla</button>
                </form>
                ` : `
                <div class="p-4 text-sm text-center text-gray-500 italic">Bu bilet kapatılmıştır.</div>
                `}
            </div>
        `;

        // Tıklama olayı: Kartı aç/kapat
        card.querySelector('.p-4').addEventListener('click', () => {
            card.classList.toggle('expanded');
        });
        
        // Form gönderme olayı
        const replyForm = card.querySelector('.reply-form');
        if (replyForm) {
            replyForm.addEventListener('submit', (e) => handleReplySubmit(e, ticket.id));
        }

        return card;
    }
    
    function generateRepliesHtml(replies) {
        if (replies.length === 0) {
            return '<p class="text-sm text-slate-500 italic text-center">Henüz yanıt yok.</p>';
        }
        return replies.map(reply => {
            const isUser = reply.user_id == currentUserId;
            const bubbleClass = isUser ? 'reply-user' : 'reply-admin';
            const author = isUser ? 'Siz' : 'Destek Ekibi';
            return `
                <div class="reply-bubble ${bubbleClass}">
                    <div class="font-bold text-sm mb-1">${author}</div>
                    <p class="text-sm">${escapeHTML(reply.message)}</p>
                    <div class="text-xs text-right opacity-70 mt-2">${new Date(reply.created_at).toLocaleString('tr-TR')}</div>
                </div>
            `;
        }).join('');
    }

    async function handleReplySubmit(e, ticketId) {
        e.preventDefault();
        const form = e.target;
        const textarea = form.querySelector('textarea');
        const button = form.querySelector('button');
        const message = textarea.value.trim();

        if (!message) return;

        button.disabled = true;
        button.textContent = 'Gönderiliyor...';

        try {
            const response = await fetch('api/reply_to_ticket.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ ticket_id: ticketId, message: message })
            });
            const result = await response.json();

            if (result.success) {
                if(typeof showCustomToast === 'function') {
                    showCustomToast('Yanıtınız gönderildi!', 'success');
                }
                loadMyTickets(); // Tüm listeyi yenile
            } else {
                alert('Hata: ' + result.message);
                button.disabled = false;
                button.textContent = 'Yanıtla';
            }
        } catch (error) {
            alert('Ağ hatası: ' + error.message);
            button.disabled = false;
            button.textContent = 'Yanıtla';
        }
    }

    function escapeHTML(str) {
        if (!str) return '';
        return str.replace(/[&<>"']/g, (m) => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
        }[m]));
    }
    
    // --- 4. BAŞLANGIÇ ---
    // URL'de #biletlerim varsa o sekmeyi aç
    if (window.location.hash === '#biletlerim' && <?php echo json_encode($user_is_logged_in); ?>) {
        setActiveTab('tickets');
    } else {
        setActiveTab('sss'); // Varsayılan olarak SSS sekmesini aç
    }

});
</script>

<?php 
// Sitenin Footer'ını (alt kısım) dahil et
require_once 'templates/footer.php'; 
?>