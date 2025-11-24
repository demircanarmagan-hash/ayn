<?php
require_once __DIR__ . '/includes/init.php';

$page_title = "Çerez Politikası - Aynenn.com";
$meta_description = "Aynenn.com tarafından kullanılan çerez türleri, amaçları ve çerez ayarlarınızı nasıl yöneteceğiniz hakkında bilgi.";
$meta_robots = "index, follow";

include 'templates/header.php';
include 'templates/main_header.php';
?>

<main class="container mx-auto px-4 py-8 max-w-4xl">
    <div class="bg-white rounded-2xl shadow-xl p-6 sm:p-10 border border-slate-200">
        <h1 class="text-3xl font-extrabold text-slate-800 mb-6 border-b pb-3 border-emerald-200">
            Çerez (Cookie) Politikası
        </h1>
        
        <div class="prose max-w-none prose-emerald text-slate-700">
            
            <p class="mb-4">
                **Son Güncelleme:** 19 Kasım 2025
            </p>

            <p>
                Bu politika, Aynenn platformunun cihazınızda depolanan çerezleri (cookies) nasıl kullandığını açıklamaktadır.
            </p>

            <h2>1. Çerez Nedir?</h2>
            <p>
                Çerezler, ziyaret ettiğiniz web siteleri tarafından tarayıcınıza yerleştirilen küçük metin dosyalarıdır. Bu dosyalar, oturumunuzu sürdürmek, site tercihlerini hatırlamak veya site trafiğini analiz etmek için kullanılır.
            </p>

            <h2>2. Kullandığımız Çerez Türleri ve Amaçları</h2>
            <p>Platformumuzda sadece sınırlı ve gerekli çerezler kullanılmaktadır:</p>
            <ul class="list-decimal">
                <li>**Zorunlu Çerezler (Oturum ve Güvenlik):**
                    <p>Platformun temel işlevleri için gereklidir (örneğin, giriş yaptıktan sonra oturumunuzu açık tutmak, CSRF güvenliğini sağlamak). Bu çerezler olmadan site düzgün çalışamaz.</p>
                </li>
                <li>**Tercih Çerezleri (İşlevsel):**
                    <p>Dil tercihi veya görünüm ayarları gibi seçimlerinizi hatırlamak için kullanılır. Bu sayede siteye her girdiğinizde ayarlarınızı yeniden yapmak zorunda kalmazsınız.</p>
                </li>
                <li>**Performans ve Analiz Çerezleri (Anonim):**
                    <p>Sitenin nasıl kullanıldığını (hangi sayfalar daha popüler, kaç kişi ziyaret ediyor) anonim ve toplu olarak analiz etmek için kullanılır. Bu veriler siteyi geliştirmemize yardımcı olur.</p>
                </li>
            </ul>

            <h2>3. Çerezleri Nasıl Yönetebilirsiniz?</h2>
            <p>
                Tarayıcınızın ayarlarını değiştirerek çerezlere ilişkin tercihlerinizi kişiselleştirebilirsiniz. Ancak, **Zorunlu Çerezleri** devre dışı bırakmanız halinde Platformumuzun temel işlevlerinden yararlanamayabilirsiniz.
            </p>
            
            <h2>4. Hukuki Dayanak</h2>
            <p>
                Zorunlu çerezleri kullanmamız, **Meşru Menfaat** (hizmetin güvenli ve doğru sunumu) hukuki sebebine dayanır. Diğer çerezler için ise genellikle **Açık Rızanız** aranır.
            </p>

        </div>
        <a href="index.php" class="inline-block mt-8 text-emerald-600 hover:text-emerald-800 font-medium hover:underline">
            &larr; Ana Sayfaya Dön
        </a>
    </div>
</main>

<?php 
include 'templates/footer.php'; 
?>