<?php
require_once __DIR__ . '/includes/init.php';

$page_title = "Gizlilik Politikası - Aynenn.com";
$meta_description = "Aynenn.com Gizlilik Politikası. Hangi verileri topluyor, nasıl kullanıyor ve koruyoruz? Anonimliğiniz bizim için önceliklidir.";
$meta_robots = "index, follow";

include 'templates/header.php';
include 'templates/main_header.php';
?>

<main class="container mx-auto px-4 py-8 max-w-4xl">
    <div class="bg-white rounded-2xl shadow-xl p-6 sm:p-10 border border-slate-200">
        <h1 class="text-3xl font-extrabold text-slate-800 mb-6 border-b pb-3 border-emerald-200">
            Gizlilik Politikası
        </h1>
        
        <div class="prose max-w-none prose-emerald text-slate-700">
            
            <p class="mb-4">
                **Son Güncelleme:** 19 Kasım 2025
            </p>

            <p>
                Aynenn (Platform), kullanıcılarının anonimliğini ve gizliliğini en üst düzeyde korumayı taahhüt eder. Bu politika, hangi verileri topladığımızı, neden topladığımızı ve bu verileri nasıl yönettiğimizi açıklamaktadır.
            </p>

            <h2>1. Anonimliğinize Olan Taahhüdümüz</h2>
            <p>Platformumuzun temel amacı, kullanıcıların **yargılanma korkusu olmadan** içini dökebilmesidir. Anonim olarak paylaşılan içerikleriniz, yöneticiler dışında dahi profilinizle ilişkilendirilmez.</p>
            <ul class="list-disc">
                <li>**Anonim İçerik:** "Anonim olarak gönder" seçeneği işaretlendiğinde, gönderiniz herkese açık olarak "Anonim" rumuzuyla yayınlanır.</li>
                <li>**E-posta Yok:** Şifre sıfırlama veya iletişim için e-posta adresi talep edilmez. Hesap kurtarma, **Kurtarma Anahtarı** ile yapılır.</li>
            </ul>

            <h2>2. Topladığımız Veriler</h2>
            <p>Hizmeti sunabilmek, güvenliği sağlamak ve yasal yükümlülükleri yerine getirebilmek için sınırlı veri toplarız:</p>
            <ul class="list-disc">
                <li>**Hesap Verisi:** Kullanıcı adı (Rumuz), Şifre (Hashlenmiş), Kurtarma Anahtarı (Hashlenmiş).</li>
                <li>**Cihaz/Bağlantı Verisi (Loglar):** IP Adresi (5651 sayılı Kanun gereği zorunlu tutulur), tarayıcı bilgisi, son giriş zamanı, son görülme zamanı.</li>
                <li>**Kullanım Verisi:** Gönderilen itirafların metinleri, yorumlar, beğeniler ve kullandığınız AI araçları (analiz için).</li>
            </ul>

            <h2>3. Verilerin Kullanım Amaçları</h2>
            <ol>
                <li>Hizmetin ifası ve kullanıcı deneyiminin sağlanması.</li>
                <li>Platform güvenliğinin sağlanması (Bot saldırıları, spam ve topluluk kuralı ihlallerinin tespiti).</li>
                <li>Kullanıcılar arası etkileşimin sağlanması (Beğeni bildirimleri, mesajlaşma).</li>
                <li>Yasal yükümlülüklerin yerine getirilmesi.</li>
            </ol>

            <h2>4. Veri Aktarımı ve Üçüncü Taraflar</h2>
            <p>Verileriniz, yukarıdaki amaçlar haricinde satılmaz veya kiralanmaz. Veri aktarımı sadece hizmetin sunumu için zorunlu olan altyapı sağlayıcılarla yapılır:</p>
            <ul class="list-disc">
                <li>**Sunucu ve Barındırma Hizmetleri:** Verilerin saklanması için.</li>
                <li>**Yapay Zeka (Gemini) API:** Metinlerin analiz edilmesi veya iyileştirilmesi için. **Bu metinler, Gemini tarafından eğitim amaçlı kullanılmaz.**</li>
                <li>**Yasal Kurumlar:** Yalnızca kanuni zorunluluk durumunda yetkili mercilere bilgi verilebilir.</li>
            </ul>

            <h2>5. Veri Saklama ve Güvenlik</h2>
            <p>Kullanıcı hesabını kapattığında veya sildiğinde, kimlik verileri (kullanıcı adı, hash'lenmiş şifreler) silinir. Ancak yasal yükümlülükler (5651) gereği IP logları ve anonimleştirilmiş içerik bir süre daha tutulabilir.</p>
            <p>Hesaplarınızın korunması için şifreler ve kurtarma anahtarları tek yönlü şifreleme (hashing) ile saklanır. Güvenliğiniz için 2FA veya e-posta gibi kişisel veri gerektiren çözümlerden bilinçli olarak kaçınılmıştır.</p>

        </div>
        <a href="index.php" class="inline-block mt-8 text-emerald-600 hover:text-emerald-800 font-medium hover:underline">
            &larr; Ana Sayfaya Dön
        </a>
    </div>
</main>

<?php 
include 'templates/footer.php'; 
?>