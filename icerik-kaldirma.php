<?php
require_once __DIR__ . '/includes/init.php';

$page_title = "İçerik Kaldırma Talebi - Aynenn.com";
$meta_description = "Aynenn.com'da kişilik hakları veya telif hakkı ihlali nedeniyle içerik kaldırma (Takedown) talebi gönderme prosedürleri.";
$meta_robots = "index, follow";

include 'templates/header.php';
include 'templates/main_header.php';
?>

<main class="container mx-auto px-4 py-8 max-w-4xl">
    <div class="bg-white rounded-2xl shadow-xl p-6 sm:p-10 border border-slate-200">
        <h1 class="text-3xl font-extrabold text-slate-800 mb-6 border-b pb-3 border-emerald-200">
            İçerik Kaldırma (Takedown) Talebi
        </h1>
        
        <div class="prose max-w-none prose-emerald text-slate-700">
            
            <p>
                Platformumuz, 5651 sayılı İnternet Ortamında Yapılan Yayınların Düzenlenmesi ve Bu Yayınlar Yoluyla İşlenen Suçlarla Mücadele Edilmesi Hakkında Kanun uyarınca "Yer Sağlayıcı" olarak hizmet vermektedir. Kişilik haklarınızı veya telif haklarınızı ihlal eden bir içerik tespit etmeniz durumunda, aşağıdaki adımları izleyerek içerik kaldırma talebinde bulunabilirsiniz.
            </p>

            <h2>1. Gerekli Bilgiler</h2>
            <p>Talebinizin hızlıca işleme alınabilmesi için, lütfen aşağıdaki bilgileri eksiksiz sağlayın:</p>
            <ul class="list-decimal">
                <li>**İçeriğin Tam Bağlantısı (URL):** İhlal ettiğini düşündüğünüz itirafın veya yorumun direkt web adresi.</li>
                <li>**İhlalin Türü:** (Örn: Kişilik hakkı ihlali, telif hakkı ihlali, özel hayatın gizliliği).</li>
                <li>**Açıklama:** İhlalin nedenini ve içeriğin tam olarak hangi hakkınızı ihlal ettiğini detaylıca belirtiniz.</li>
                <li>**Kimlik/İletişim Bilgileri:** Adınız, soyadınız, telefon numaranız ve e-posta adresiniz.</li>
                <li>**Kanıt/Vekalet Belgesi:** Eğer telif hakkı ihlali iddiasında bulunuyorsanız, hak sahipliğini kanıtlayan belgeler veya avukatınızın vekalet belgesi (Hukuki talepler için zorunludur).</li>
            </ul>

            <h2>2. Talep Yöntemi</h2>
            <p>Taleplerinizi en hızlı şekilde değerlendirebilmemiz için, tüm gerekli belgelerle birlikte bize aşağıdaki e-posta adresinden ulaşınız:</p>
            <blockquote class="border-l-4 border-emerald-500 pl-4 py-2 my-4 bg-slate-50 italic">
                <p>E-posta: **legal@aynenn.com**</p>
            </blockquote>

            <h2>3. Değerlendirme Süreci</h2>
            <ul class="list-disc">
                <li>Talebiniz ulaştıktan sonra, 72 saat içinde ilk değerlendirme yapılır.</li>
                <li>Talebinizin haklı bulunması durumunda, ilgili içerik derhal yayından kaldırılır.</li>
                <li>Hukuki süreçler ve ihlalin niteliği, kaldırma süresini etkileyebilir.</li>
            </ul>
            <p class="font-semibold text-red-600">
                **Uyarı:** Gerçeğe aykırı veya kötü niyetli başvuruların yasal sorumluluğu başvuru sahibine aittir.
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