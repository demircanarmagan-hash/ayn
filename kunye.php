<?php
require_once __DIR__ . '/includes/init.php';

$page_title = "Künye ve İletişim - Aynenn.com";
$meta_description = "Aynenn.com yasal iletişim bilgileri ve künye detayları. 5651 sayılı Kanun kapsamındaki irtibat bilgileri.";
$meta_robots = "index, follow";

include 'templates/header.php';
include 'templates/main_header.php';
?>

<main class="container mx-auto px-4 py-8 max-w-4xl">
    <div class="bg-white rounded-2xl shadow-xl p-6 sm:p-10 border border-slate-200">
        <h1 class="text-3xl font-extrabold text-slate-800 mb-6 border-b pb-3 border-emerald-200">
            Künye ve İletişim
        </h1>
        
        <div class="prose max-w-none prose-emerald text-slate-700">
            
            <p>
                Bu sayfa, 5651 sayılı İnternet Ortamında Yapılan Yayınların Düzenlenmesi ve Bu Yayınlar Yoluyla İşlenen Suçlarla Mücadele Edilmesi Hakkında Kanun uyarınca **Yer Sağlayıcı İletişim Bilgileri** ve Platform Künyesini içerir.
            </p>

            <h2>1. Platform Bilgileri</h2>
            <table class="w-full text-left">
                <tbody>
                    <tr>
                        <td class="font-semibold py-2">Platform Adı:</td>
                        <td class="py-2">Aynenn</td>
                    </tr>
                    <tr>
                        <td class="font-semibold py-2">Hizmet Alanı:</td>
                        <td class="py-2">Anonim İçerik Paylaşım Platformu (Yer Sağlayıcı)</td>
                    </tr>
                    <tr>
                        <td class="font-semibold py-2">Veri Sorumlusu:</td>
                        <td class="py-2">Aynenn (Bireysel İşletme)</td>
                    </tr>
                </tbody>
            </table>

            <h2>2. İletişim Noktaları</h2>
            <p>Yasal bildirimler, KVKK ve içerik kaldırma talepleri için lütfen doğru iletişim noktasını kullanınız:</p>
            <ul class="list-disc">
                <li>**Hukuki İletişim (İçerik Kaldırma, Telif):** <a href="mailto:legal@aynenn.com" class="text-emerald-600 font-semibold">legal@aynenn.com</a></li>
                <li>**KVKK Başvuru ve Veri Talepleri:** <a href="mailto:kvkk@aynenn.com" class="text-emerald-600 font-semibold">kvkk@aynenn.com</a></li>
                <li>**Genel İletişim ve Destek:** <a href="mailto:iletisim@aynenn.com" class="text-emerald-600 font-semibold">iletisim@aynenn.com</a></li>
            </ul>

            <h2>3. Adres Bilgisi</h2>
            <p class="font-semibold text-slate-800">
                Adres: Çorum, Türkiye
            </p>
            <p class="text-sm text-slate-500 mt-2">
                *Tüm tebligatlar ve resmi yazışmalar bu adrese yapılmalıdır. Elektronik ortamdaki bildirimler için ilgili e-posta adresini kullanınız.*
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