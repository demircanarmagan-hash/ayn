<?php
require_once __DIR__ . '/includes/init.php';

$page_title = "KVKK Aydınlatma Metni - Aynenn.com";
$meta_description = "Aynenn.com Kişisel Verilerin Korunması Kanunu (KVKK) uyarınca aydınlatma metni. Verilerinizin nasıl işlendiği hakkında bilgi edinin.";
$meta_robots = "index, follow";

include 'templates/header.php';
include 'templates/main_header.php'; // Sayfa başlığını kullanmak için dahil edelim
?>

<main class="container mx-auto px-4 py-8 max-w-4xl">
    <div class="bg-white rounded-2xl shadow-xl p-6 sm:p-10 border border-slate-200">
        <h1 class="text-3xl font-extrabold text-slate-800 mb-6 border-b pb-3 border-emerald-200">
            Kişisel Verilerin Korunması Kanunu (KVKK) Aydınlatma Metni
        </h1>
        
        <div class="prose max-w-none prose-emerald text-slate-700">
            
            <p class="mb-4">
                <strong>Veri Sorumlusu:</strong> Aynenn (Bireysel İşletme) — 
                <strong>İletişim:</strong> iletisim@aynenn.com
            </p>

            <p>
                Aynenn (Platform), kullanıcılarının gizliliğine ve kişisel verilerinin korunmasına büyük önem vermektedir. 6698 sayılı KVKK uyarınca, veri sorumlusu sıfatıyla sizleri bilgilendirmek isteriz.
            </p>

            <h2>1. Kişisel Veri Kategorileri</h2>
            <p>Platformumuzda işlemekte olduğumuz başlıca kişisel veri kategorileri şunlardır:</p>
            <ul class="list-disc">
                <li>**Kimlik Verisi:** Kullanıcı adı (Rumuz), IP adresi, oturum bilgileri.</li>
                <li>**İşlem Güvenliği:** Parola özetleri (hash), Kurtarma Anahtarı özetleri, log kayıtları (son giriş, son görülme, işlem geçmişi).</li>
                <li>**Kullanıcı İçeriği:** İtiraflar, yorumlar, beğeniler, hediye işlemleri ve destek biletleri.</li>
            </ul>

            <h2>2. İşleme Amaçları</h2>
            <p>Kişisel verileriniz aşağıdaki amaçlarla işlenmektedir:</p>
            <ol>
                <li>Hizmetin sunulması ve üyelik sözleşmesinin gereğini yerine getirmek (İçerik yayınlama, etkileşim, platform işleyişi).</li>
                <li>Hukuki yükümlülüklerimizi yerine getirmek (5651 sayılı Kanun kapsamındaki kayıt tutma).</li>
                <li>Platform güvenliğini sağlamak ve kötüye kullanım, spam veya siber saldırıları önlemek (Meşru menfaat).</li>
                <li>Kullanıcı deneyimini kişiselleştirmek ve iyileştirmek (Çerezler ve analizler).</li>
            </ol>

            <h2>3. Hukuki Sebepler</h2>
            <p>Veri işleme faaliyetlerimiz, KVKK'nın 5. maddesinde belirtilen aşağıdaki hukuki sebeplere dayanmaktadır:</p>
            <ul class="list-disc">
                <li>Sözleşmenin kurulması ve ifası (Üyelik, içerik yayınlama).</li>
                <li>Veri sorumlusunun meşru menfaati (Güvenlik, platform geliştirme).</li>
                <li>Kanunlarda açıkça öngörülmesi (Yasal yükümlülükler).</li>
            </ul>
            
            <h2>4. Veri Aktarımı</h2>
            <p>Kişisel verileriniz, yukarıda belirtilen amaçlar dahilinde ve KVKK’nın 8. ve 9. maddelerinde belirtilen şartlara uygun olarak aşağıdaki üçüncü kişilere aktarılabilir:</p>
            <ul class="list-disc">
                <li>Barındırma (Hosting) ve Bulut Hizmet Sağlayıcıları.</li>
                <li>Yapay Zeka Servis Sağlayıcıları (Sadece metin analizi için, eğitim amaçlı olmamak kaydıyla).</li>
                <li>Kanunen yetkili kamu kurum ve kuruluşları (Yasal talep durumunda).</li>
            </ul>

            <h2>5. İlgili Kişi Olarak Haklarınız</h2>
            <p>KVKK'nın 11. maddesi uyarınca aşağıdaki haklara sahipsiniz:</p>
            <ul class="list-decimal">
                <li>Kişisel veri işlenip işlenmediğini öğrenme.</li>
                <li>İşlenmişse bilgi talep etme.</li>
                <li>İşlenme amacını ve amacına uygun kullanılıp kullanılmadığını öğrenme.</li>
                <li>Aktarıldığı üçüncü kişileri bilme.</li>
                <li>Eksik/yanlış işlenmişse düzeltilmesini isteme ve bu düzeltmenin aktarılan üçüncü kişilere bildirilmesini isteme.</li>
            </ul>
            <p>Haklarınızla ilgili taleplerinizi, kimliğinizi tespit edici gerekli bilgilerle birlikte, [iletisim@aynenn.com] e-posta adresine güvenli elektronik imzalı olarak veya diğer yöntemlerle yazılı olarak iletebilirsiniz.</p>

        </div>
        <a href="index.php" class="inline-block mt-8 text-emerald-600 hover:text-emerald-800 font-medium hover:underline">
            &larr; Ana Sayfaya Dön
        </a>
    </div>
</main>

<?php 
include 'templates/footer.php'; 
?>