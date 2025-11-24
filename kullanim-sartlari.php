<?php
require_once __DIR__ . '/includes/init.php';

$page_title = "Kullanım Koşulları - Aynenn.com";
$meta_description = "Aynenn.com platformunun kullanım şartları ve topluluk kuralları. İhlaller ve yasal süreçler hakkında bilgi edinin.";
$meta_robots = "index, follow";

include 'templates/header.php';
include 'templates/main_header.php';
?>

<main class="container mx-auto px-4 py-8 max-w-4xl">
    <div class="bg-white rounded-2xl shadow-xl p-6 sm:p-10 border border-slate-200">
        <h1 class="text-3xl font-extrabold text-slate-800 mb-6 border-b pb-3 border-emerald-200">
            Kullanım Koşulları
        </h1>
        
        <div class="prose max-w-none prose-emerald text-slate-700">
            
            <p class="mb-4">
                **Son Güncelleme:** 19 Kasım 2025
            </p>

            <p>
                Aynenn hizmetini kullanarak, aşağıdaki kullanım koşullarını kabul etmiş sayılırsınız. Bu koşullar, Platform ile aranızdaki yasal anlaşmayı oluşturur.
            </p>

            <h2>1. Kabul Edilebilir Kullanım ve İçerik Kuralları</h2>
            <p>Platformda paylaşılan tüm içeriklerin (itiraf ve yorumlar) sorumluluğu kullanıcıya aittir. Aşağıdaki içeriklerin paylaşımı **kesinlikle yasaktır**:</p>
            <ul class="list-disc">
                <li>**Hukuk Dışı İçerik:** Türk Ceza Kanunu'na veya herhangi bir yasal mevzuata aykırı içerikler.</li>
                <li>**Nefret ve Taciz:** Nefret söylemi, ırkçılık, cinsiyetçilik, tehdit, taciz veya şiddeti teşvik eden içerikler.</li>
                <li>**Kişisel Veri İhlali:** Başkasına ait özel bilgi, telefon numarası, adres, e-posta veya kimlik bilgilerini izinsiz paylaşmak.</li>
                <li>**Müstehcenlik:** Çocuk istismarı veya cinsel içerikli materyallerin paylaşılması.</li>
                <li>**Spam ve Kötüye Kullanım:** Bot kullanımı, sahte hesaplar veya platformu işleyişini bozmaya yönelik girişimler.</li>
            </ul>

            <h2>2. Hesap Yönetimi ve Sorumluluklar</h2>
            <ul class="list-decimal">
                <li>**Yaş Sınırı:** Platform, 13 yaş ve üzeri kullanıcılar için tasarlanmıştır. 18 yaş altı kullanıcıların ebeveyn veya vasisinin onayı ve sorumluluğu gerekir.</li>
                <li>**Kurtarma Anahtarı:** Hesap güvenliğiniz için tek araç olan **Kurtarma Anahtarını** kaybetmeniz durumunda hesabınıza erişimi kaybetme riskini kabul edersiniz. Platform, kayıp anahtarlar için kurtarma hizmeti sunmaz.</li>
                <li>**Yaptırım:** Koşulları ihlal eden içerikler önceden haber verilmeksizin kaldırılabilir, yayımlanmayabilir veya kullanıcının hesabı kalıcı/süreli olarak askıya alınabilir.</li>
            </ul>

            <h2>3. Fikri Mülkiyet ve Lisans</h2>
            <p>Yayınladığınız içeriklerin tüm hakları size aittir. Ancak, içeriği Platforma yükleyerek, içeriğinizin Platformda gösterilmesi, teknik olarak kopyalanması (önbellekleme) ve dünya çapında, münhasır olmayan, telifsiz bir şekilde kullanılması için bize lisans vermiş olursunuz.</p>

            <h2>4. Hukuki Koşullar ve Yetkili Mahkeme</h2>
            <p>Bu koşullar Türkiye Cumhuriyeti kanunlarına tabidir. Koşullardan veya hizmetten doğan anlaşmazlıkların çözümünde **Çorum Merkez Mahkemeleri ve İcra Daireleri** yetkilidir.</p>

        </div>
        <a href="index.php" class="inline-block mt-8 text-emerald-600 hover:text-emerald-800 font-medium hover:underline">
            &larr; Ana Sayfaya Dön
        </a>
    </div>
</main>

<?php 
include 'templates/footer.php'; 
?>