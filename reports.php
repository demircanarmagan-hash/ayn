<?php
// reports.php - Yöneticinin onay bekleyen ve bildirilmiş içerikleri yönettiği sayfa.
// GÜNCELLEME: Kullanıcıya Özel Bildirim Gönderme özelliği eklendi.

require_once 'includes/init.php';
require_once 'includes/functions.php';

// Eğer kullanıcı giriş yapmamışsa veya admin değilse, bu sayfayı göremez.
if (!$user_is_logged_in || !$is_admin) {
    header('Location: index.php');
    exit;
}

include 'templates/header.php';
?>

<!-- YENİ: İstatistik ve KVKK Stilleri -->
<style>
    .stat-card {
        background-color: white;
        border-radius: 0.75rem;
        padding: 1.5rem;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05);
        border: 1px solid #e5e7eb;
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    .stat-card-icon {
        flex-shrink: 0;
        width: 3rem;
        height: 3rem;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    /* Modal Stilleri */
    .admin-modal {
        position: fixed;
        inset: 0;
        background-color: rgba(0, 0, 0, 0.75);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 50;
        padding: 1rem;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.3s ease;
    }
    .admin-modal.show {
        opacity: 1;
        pointer-events: auto;
    }
    .admin-modal-content {
        background: white;
        padding: 1.5rem;
        border-radius: 0.75rem;
        width: 100%;
        max-width: 500px;
        max-height: 90vh;
        overflow-y: auto;
        transform: scale(0.95);
        transition: transform 0.3s ease;
    }
    .admin-modal.show .admin-modal-content {
        transform: scale(1);
    }
    .admin-modal-form label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 500;
        color: #374151;
    }
    .admin-modal-form input[type="text"],
    .admin-modal-form input[type="number"],
    .admin-modal-form select,
    .admin-modal-form textarea {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid #D1D5DB;
        border-radius: 0.5rem;
        transition: all 0.2s ease;
    }
    .admin-modal-form input:focus,
    .admin-modal-form select:focus,
    .admin-modal-form textarea:focus {
        border-color: #34D399;
        box-shadow: 0 0 0 3px rgba(52, 211, 153, 0.3);
        outline: none;
    }
    
    .karma-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        font-weight: 600;
        padding: 0.25rem 0.5rem;
        border-radius: 9999px;
        font-size: 0.875rem;
        background-color: #FEF3C7;
        color: #92400E;
    }

    /* KVKK: Gizlilik Modu (Bulanıklaştırma) */
    body.privacy-mode .sensitive-data {
        filter: blur(6px);
        cursor: pointer;
        user-select: none;
        transition: filter 0.3s ease;
    }
    body.privacy-mode .sensitive-data:hover {
        filter: blur(0);
    }
    
    /* KVKK: IP Maskeleme Stili */
    .ip-masked {
        font-family: monospace;
        cursor: help;
        border-bottom: 1px dashed #9CA3AF;
    }
    
    /* Log Tablosu için */
    .log-action-badge {
        font-size: 0.75rem;
        padding: 0.125rem 0.5rem;
        border-radius: 0.25rem;
        font-weight: 600;
    }
</style>

<div id="mainContent" data-page="reports">
    <?php include 'templates/main_header.php'; ?>
    <main class="container mx-auto px-4 lg:px-6 py-8">
        <div class="max-w-6xl mx-auto">
            
            <!-- Başlık ve Araçlar -->
            <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
                <h1 class="text-3xl font-bold text-slate-800">Yönetim Paneli</h1>
                
                <!-- KVKK Araçları -->
                <div class="flex items-center gap-3">
                    <button id="privacy-toggle-btn" class="flex items-center gap-2 bg-gray-800 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition text-sm font-medium" title="Ekranda başkaları varken kişisel verileri gizler">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path></svg>
                        <span>Gizlilik Modu</span>
                    </button>
                </div>
            </div>

            <!-- KVKK Bilgilendirme Kutusu -->
            <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6 rounded-r-lg">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-blue-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" /></svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-blue-700">
                            <strong>KVKK ve 5651 Hatırlatması:</strong> Bu panelde görüntülenen IP adresleri ve erişim logları "Kişisel Veri" kapsamındadır. Bu verileri yalnızca yasal yükümlülükler (5651 Sayılı Kanun - Trafik Bilgisi Saklama) ve platform güvenliği için işlemelisiniz. Erişim logları yasal bir soruşturma durumunda yetkili makamlara sunulmak üzere tutulmaktadır.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Sekmeler -->
            <div class="border-b border-gray-200 mb-6">
                <nav class="-mb-px flex space-x-4 sm:space-x-8 overflow-x-auto" aria-label="Tabs">
                    <button id="tab-dashboard" class="tab-btn whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm text-[#34D399] border-[#34D399] flex items-center justify-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                        <span>Genel Bakış</span>
                    </button>
                    <button id="tab-pending" class="tab-btn whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm text-gray-500 hover:text-gray-700 hover:border-gray-300 border-transparent flex items-center justify-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span>Onay Bekleyenler (<span id="pending-count">0</span>)</span>
                    </button>
                    <button id="tab-reported" class="tab-btn whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm text-gray-500 hover:text-gray-700 hover:border-gray-300 border-transparent flex items-center justify-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        <span>Bildirilenler (<span id="reported-count">0</span>)</span>
                    </button>
                    <button id="tab-users" class="tab-btn whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm text-gray-500 hover:text-gray-700 hover:border-gray-300 border-transparent flex items-center justify-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        <span>Kullanıcı Yönetimi</span>
                    </button>
                    <button id="tab-shop" class="tab-btn whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm text-gray-500 hover:text-gray-700 hover:border-gray-300 border-transparent flex items-center justify-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                        <span>Mağaza Yönetimi</span>
                    </button>
                    <button id="tab-logs" class="tab-btn whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm text-gray-500 hover:text-gray-700 hover:border-gray-300 border-transparent flex items-center justify-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                        <span>📜 Erişim Logları</span>
                    </button>
                </nav>
            </div>
            
            <!-- Genel Bakış Sekmesi İçeriği -->
            <div id="dashboard-content" class="tab-content-panel">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Toplam Kullanıcılar -->
                    <div class="stat-card">
                        <div class="stat-card-icon bg-blue-100 text-blue-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Toplam Kullanıcı</p>
                            <p id="stat-total-users" class="text-3xl font-bold text-gray-900">...</p>
                        </div>
                    </div>
                    <!-- Onay Bekleyen -->
                    <div class="stat-card">
                        <div class="stat-card-icon bg-yellow-100 text-yellow-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Onay Bekleyen</p>
                            <p id="stat-pending" class="text-3xl font-bold text-gray-900">...</p>
                        </div>
                    </div>
                    <!-- Bildirilen -->
                    <div class="stat-card">
                        <div class="stat-card-icon bg-red-100 text-red-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Aktif Raporlar</p>
                            <p id="stat-reported" class="text-3xl font-bold text-gray-900">...</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Onay Bekleyenler Sekmesi İçeriği -->
            <div id="pending-content" class="tab-content-panel hidden">
                <div id="moderation-list-pending" class="space-y-4">
                    <p class="text-center text-slate-500 py-8">İçerikler yükleniyor...</p>
                </div>
                <div id="empty-pending" class="text-center py-12 hidden">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">Temiz!</h3>
                    <p class="mt-1 text-sm text-gray-500">Onay bekleyen yeni içerik bulunmuyor.</p>
                </div>
            </div>
            
            <!-- Bildirilenler Sekmesi İçeriği -->
            <div id="reported-content" class="tab-content-panel hidden">
                <div id="moderation-list-reported" class="space-y-4">
                    <p class="text-center text-slate-500 py-8">İçerikler yükleniyor...</p>
                </div>
                <div id="empty-reported" class="text-center py-12 hidden">
                     <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                     <h3 class="mt-2 text-sm font-medium text-gray-900">Temiz!</h3>
                     <p class="mt-1 text-sm text-gray-500">İncelenecek yeni bildirim bulunmuyor.</p>
                </div>
            </div>

            <!-- Kullanıcı Yönetimi Sekmesi İçeriği -->
            <div id="users-content" class="tab-content-panel hidden">
                <div class="flex justify-between items-center mb-4">
                    <input type="text" id="user-search-input" placeholder="Kullanıcı adı ara..." class="w-full sm:w-1/2 px-4 py-2 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500">
                    <button id="export-users-btn" class="ml-3 bg-emerald-100 text-emerald-700 px-4 py-2 rounded-lg hover:bg-emerald-200 transition text-sm font-semibold flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        CSV İndir
                    </button>
                </div>
                
                <div class="overflow-x-auto bg-white rounded-lg shadow border border-gray-200">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kullanıcı</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rol</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Durum</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Karma</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider" title="Gizli veridir.">
                                    Son IP <span class="text-xxs bg-gray-200 px-1 rounded">GİZLİ</span>
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Eylemler</th>
                            </tr>
                        </thead>
                        <tbody id="user-list-content" class="bg-white divide-y divide-gray-200">
                            <tr><td colspan="6" class="p-8 text-center text-gray-500">Kullanıcılar yükleniyor...</td></tr>
                        </tbody>
                    </table>
                </div>
                <div id="empty-users" class="text-center py-12 hidden">
                     <h3 class="mt-2 text-sm font-medium text-gray-900">Kullanıcı Bulunamadı</h3>
                </div>
            </div>
            
            <!-- Mağaza Yönetimi Sekmesi İçeriği -->
            <div id="shop-content" class="tab-content-panel hidden">
                <div class="flex justify-end mb-4">
                    <button id="add-new-item-btn" class="bg-green-500 text-white font-semibold py-2 px-4 rounded-lg shadow hover:bg-green-600 transition duration-300 flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd"></path></svg>
                        <span>Yeni Ürün Ekle</span>
                    </button>
                </div>
                <div class="overflow-x-auto bg-white rounded-lg shadow border border-gray-200">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">İkon</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">İsim</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tip</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fiyat (Karma)</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Değer (Karma)</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Eylemler</th>
                            </tr>
                        </thead>
                        <tbody id="shop-list-content" class="bg-white divide-y divide-gray-200">
                            <tr><td colspan="6" class="p-8 text-center text-gray-500">Mağaza ürünleri yükleniyor...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Erişim Logları Sekmesi İçeriği -->
            <div id="logs-content" class="tab-content-panel hidden">
                <div class="mb-4 p-3 bg-gray-100 border border-gray-200 rounded-lg text-sm text-gray-600">
                    <strong class="text-gray-700">Bilgi:</strong> Bu tablo, 5651 sayılı kanun gereği yasal uyumluluk için tutulan son 100 işlemi gösterir. IP adresleri maskelenmiştir.
                </div>
                <div class="overflow-x-auto bg-white rounded-lg shadow border border-gray-200">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kullanıcı</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">İşlem</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider" title="Gizli veri">IP Adresi</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider" title="Gizli veri">Tarayıcı (User Agent)</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tarih</th>
                            </tr>
                        </thead>
                        <tbody id="logs-list-content" class="bg-white divide-y divide-gray-200">
                            <tr><td colspan="6" class="p-8 text-center text-gray-500">Loglar yükleniyor...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>
    <footer class="bg-white mt-12 py-6 border-t border-slate-200">
        <div class="container mx-auto text-center text-slate-500">
            &copy; 2025 aynenn.com - Tüm Hakları Saklıdır.
        </div>
    </footer>
</div>

<!-- Mağaza Ürünü Ekleme/Düzenleme Modalı -->
<div id="shop-item-modal" class="admin-modal hidden">
    <div id="shop-item-modal-content" class="admin-modal-content">
        <div class="flex justify-between items-center mb-4">
            <h3 id="modal-title" class="text-xl font-bold text-gray-900">Yeni Ürün Ekle</h3>
            <button id="modal-close-btn" class="text-gray-400 hover:text-gray-600 text-3xl leading-none">&times;</button>
        </div>
        <form id="shop-item-form" class="admin-modal-form space-y-4">
            <input type="hidden" id="item-id" name="id">
            <div>
                <label for="item-name">Ürün Adı:</label>
                <input type="text" id="item-name" name="name" required>
            </div>
            <div>
                <label for="item-description">Açıklama:</label>
                <textarea id="item-description" name="description" rows="2"></textarea>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="item-price">Fiyat (Karma):</label>
                    <input type="number" id="item-price" name="price" required min="0">
                </div>
                <div>
                    <label for="item-karma-value">Kazandırdığı Puan (Karma):</label>
                    <input type="number" id="item-karma-value" name="karma_value" required min="0" value="0">
                </div>
            </div>
            <div>
                <label for="item-type">Ürün Tipi:</label>
                <select id="item-type" name="type" required>
                    <option value="gift">Hediye (Birden fazla alınabilir)</option>
                    <option value="badge">Rozet (Sadece bir kez alınabilir)</option>
                    <option value="feature">Özellik (Çerçeve vb. - Sadece bir kez alınabilir)</option>
                </select>
            </div>
            <div>
                <label for="item-icon-svg">İkon (Emoji veya SVG Kodu):</label>
                <textarea id="item-icon-svg" name="icon_svg" rows="3" placeholder=" örn: 🎁 veya <svg>...</svg>"></textarea>
            </div>
            <div id="form-error-shop" class="text-red-500 text-sm hidden"></div>
            <div class="flex justify-end gap-3 mt-6">
                <button type="button" id="modal-cancel-btn" class="bg-gray-200 text-gray-800 px-4 py-2 rounded-lg hover:bg-gray-300">İptal</button>
                <button type="submit" id="modal-save-btn" class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600">Kaydet</button>
            </div>
        </form>
    </div>
</div>

<!-- Karma Düzenleme Modalı -->
<div id="karma-modal" class="admin-modal hidden">
    <div id="karma-modal-content" class="admin-modal-content">
        <div class="flex justify-between items-center mb-4">
            <h3 id="karma-modal-title" class="text-xl font-bold text-gray-900">Kullanıcı Karmasını Düzenle</h3>
            <button id="karma-modal-close-btn" class="text-gray-400 hover:text-gray-600 text-3xl leading-none">&times;</button>
        </div>
        <form id="karma-form" class="admin-modal-form space-y-4">
            <input type="hidden" id="karma-user-id" name="user_id">
            <div>
                <label for="karma-username">Kullanıcı Adı:</label>
                <input type="text" id="karma-username" name="username" readonly class="bg-gray-100 cursor-not-allowed">
            </div>
            <div>
                <label for="karma-amount">Yeni Karma Puanı:</label>
                <input type="number" id="karma-amount" name="karma" required min="0">
            </div>
            <div id="form-error-karma" class="text-red-500 text-sm hidden"></div>
            <div class="flex justify-end gap-3 mt-6">
                <button type="button" id="karma-modal-cancel-btn" class="bg-gray-200 text-gray-800 px-4 py-2 rounded-lg hover:bg-gray-300">İptal</button>
                <button type="submit" id="karma-modal-save-btn" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">Güncelle</button>
            </div>
        </form>
    </div>
</div>

<!-- YENİ: Bildirim Gönderme Modalı -->
<div id="notify-modal" class="admin-modal hidden">
    <div id="notify-modal-content" class="admin-modal-content">
        <div class="flex justify-between items-center mb-4">
            <h3 id="notify-modal-title" class="text-xl font-bold text-gray-900">Kullanıcıya Bildirim Gönder</h3>
            <button id="notify-modal-close-btn" class="text-gray-400 hover:text-gray-600 text-3xl leading-none">&times;</button>
        </div>
        <form id="notify-form" class="admin-modal-form space-y-4">
            <input type="hidden" id="notify-user-id" name="user_id">
            <div>
                <label for="notify-username">Kullanıcı:</label>
                <input type="text" id="notify-username" name="username" readonly class="bg-gray-100 cursor-not-allowed">
            </div>
            <div>
                <label for="notify-message">Mesajınız:</label>
                <textarea id="notify-message" name="message" rows="4" placeholder="Örn: Yaptığınız spam nedeniyle..." required></textarea>
            </div>
            <div>
                <label for="notify-type">Bildirim Türü (İkon İçin):</label>
                <select id="notify-type" name="type">
                    <option value="warning">Uyarı (Sarı)</option>
                    <option value="info">Bilgi (Mavi)</option>
                    <option value="ban_notice">Yasak Bildirimi (Kırmızı)</option>
                </select>
            </div>
            <div class="flex justify-end gap-3 mt-6">
                <button type="button" id="notify-modal-cancel-btn" class="bg-gray-200 text-gray-800 px-4 py-2 rounded-lg hover:bg-gray-300">İptal</button>
                <button type="submit" id="notify-modal-send-btn" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">Gönder</button>
            </div>
        </form>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', () => {
    
    const showToast = (message, type) => {
        if (typeof showCustomToast === 'function') {
            showCustomToast(message, type);
        } else {
            alert(message);
        }
    };
    
    const tabs = {
        dashboard: document.getElementById('tab-dashboard'),
        pending: document.getElementById('tab-pending'),
        reported: document.getElementById('tab-reported'),
        users: document.getElementById('tab-users'),
        shop: document.getElementById('tab-shop'),
        logs: document.getElementById('tab-logs') 
    };
    const panels = {
        dashboard: document.getElementById('dashboard-content'),
        pending: document.getElementById('pending-content'),
        reported: document.getElementById('reported-content'),
        users: document.getElementById('users-content'),
        shop: document.getElementById('shop-content'),
        logs: document.getElementById('logs-content') 
    };
    const moderationListPending = document.getElementById('moderation-list-pending');
    const moderationListReported = document.getElementById('moderation-list-reported');
    const userListContent = document.getElementById('user-list-content');
    const shopListContent = document.getElementById('shop-list-content');
    const logsListContent = document.getElementById('logs-list-content'); 
    
    const pendingCountSpan = document.getElementById('pending-count');
    const reportedCountSpan = document.getElementById('reported-count');
    
    const emptyPendingDiv = document.getElementById('empty-pending');
    const emptyReportedDiv = document.getElementById('empty-reported');
    const emptyUsersDiv = document.getElementById('empty-users');
    
    const statTotalUsers = document.getElementById('stat-total-users');
    const statPending = document.getElementById('stat-pending');
    const statReported = document.getElementById('stat-reported');
    
    const userSearchInput = document.getElementById('user-search-input');
    
    // KVKK Araçları
    const privacyToggleBtn = document.getElementById('privacy-toggle-btn');
    const exportUsersBtn = document.getElementById('export-users-btn');
    let privacyModeActive = false;
    
    // Modallar
    const shopModal = document.getElementById('shop-item-modal');
    const openShopModalBtn = document.getElementById('add-new-item-btn');
    const shopForm = document.getElementById('shop-item-form');
    
    const karmaModal = document.getElementById('karma-modal');
    const karmaForm = document.getElementById('karma-form');
    
    // YENİ: Bildirim Modalı
    const notifyModal = document.getElementById('notify-modal');
    const notifyForm = document.getElementById('notify-form');
    
    let allModerationItems = [];
    let allUsers = [];
    let allShopItems = [];
    let allLogs = []; 
    let currentActiveTab = 'dashboard';

    // === GİZLİLİK MODU (KVKK) ===
    if (privacyToggleBtn) {
        privacyToggleBtn.addEventListener('click', () => {
            privacyModeActive = !privacyModeActive;
            if (privacyModeActive) {
                document.body.classList.add('privacy-mode');
                privacyToggleBtn.classList.replace('bg-gray-800', 'bg-emerald-600');
                privacyToggleBtn.querySelector('span').textContent = 'Gizlilik Modu: AÇIK';
            } else {
                document.body.classList.remove('privacy-mode');
                privacyToggleBtn.classList.replace('bg-emerald-600', 'bg-gray-800');
                privacyToggleBtn.querySelector('span').textContent = 'Gizlilik Modu';
            }
        });
    }
    
    // === CSV DIŞA AKTAR (KVKK - Veri Taşınabilirliği) ===
    if (exportUsersBtn) {
        exportUsersBtn.addEventListener('click', () => {
            if (allUsers.length === 0) return showToast('Dışa aktarılacak veri yok.', 'error');
            
            // Basit CSV oluştur
            let csvContent = "data:text/csv;charset=utf-8,";
            csvContent += "ID,Username,Role,Status,Karma,Created_At\n"; // IP hariç (Güvenlik)
            
            allUsers.forEach(user => {
                const row = [
                    user.id,
                    user.username,
                    user.role,
                    user.is_banned ? 'Banned' : 'Active',
                    user.karma,
                    user.created_at
                ].join(",");
                csvContent += row + "\n";
            });
            
            const encodedUri = encodeURI(csvContent);
            const link = document.createElement("a");
            link.setAttribute("href", encodedUri);
            link.setAttribute("download", "kullanici_listesi_kvkk_safe.csv");
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        });
    }

    function handleModerationTabClick(newTab) {
        if (newTab === currentActiveTab) return;
        Object.values(tabs).forEach(tab => {
            if(tab) tab.className = "tab-btn whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm text-gray-500 hover:text-gray-700 hover:border-gray-300 border-transparent flex items-center justify-center space-x-2";
        });
        Object.values(panels).forEach(panel => {
            if(panel) panel.classList.add('hidden');
        });
        if(tabs[newTab]) {
            tabs[newTab].className = "tab-btn whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm text-[#34D399] border-[#34D399] flex items-center justify-center space-x-2";
        }
        if(panels[newTab]) {
            panels[newTab].classList.remove('hidden');
        }
        currentActiveTab = newTab;
        
        if (newTab === 'logs' && allLogs.length === 0) {
            loadAccessLogs();
        }
    }

    // YENİ: Erişim Loglarını Yükleme Fonksiyonu
    async function loadAccessLogs() {
        try {
            const response = await fetch('api/get_access_logs.php');
            const data = await response.json();
            
            if (data.success && data.logs) {
                allLogs = data.logs;
                renderLogList(allLogs);
            } else {
                logsListContent.innerHTML = `<tr><td colspan="6" class="p-8 text-center text-red-500">${data.message || 'Loglar yüklenemedi.'}</td></tr>`;
            }
        } catch (error) {
            console.error("Loglar yüklenirken hata:", error);
            logsListContent.innerHTML = '<tr><td colspan="6" class="p-8 text-center text-red-500">Ağ hatası oluştu.</td></tr>';
        }
    }

    // YENİ: Log Listesini Doldurma
    function renderLogList(logs) {
        logsListContent.innerHTML = '';
        if (logs.length === 0) {
            logsListContent.innerHTML = '<tr><td colspan="6" class="p-8 text-center text-gray-500">Henüz kayıtlı bir işlem yok.</td></tr>';
            return;
        }
        
        logs.forEach(log => {
            const tr = document.createElement('tr');
            tr.className = "sensitive-data"; 
            
            const realIp = log.ip_address;
            const maskedIp = maskIpAddress(realIp);
            
            let actionClass = 'bg-gray-100 text-gray-800';
            if (log.action_type === 'login') actionClass = 'bg-blue-100 text-blue-800';
            if (log.action_type === 'post_confession') actionClass = 'bg-green-100 text-green-800';
            if (log.action_type === 'post_comment') actionClass = 'bg-purple-100 text-purple-800';

            tr.innerHTML = `
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${log.id}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm font-medium text-gray-900">${log.username || 'Bilinmeyen'}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="log-action-badge ${actionClass}">${log.action_label}</span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="text-sm text-gray-500 ip-masked font-mono" data-real="${realIp}" title="Tıklayarak göster">${maskedIp}</span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-xs text-gray-500 truncate" style="max-width: 150px;" title="${log.user_agent}">${log.user_agent}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                    ${log.formatted_date} <br> <span class="text-xs text-gray-400">(${log.time_ago})</span>
                </td>
            `;
            
            const ipSpan = tr.querySelector('.ip-masked');
            ipSpan.addEventListener('click', function() {
                if (this.textContent.includes('*')) {
                    if(confirm('IP adresini görüntülemek istediğinizden emin misiniz?')) {
                        this.textContent = this.dataset.real;
                        this.classList.remove('ip-masked');
                        this.classList.add('font-bold', 'text-red-600');
                    }
                } else {
                    this.textContent = maskIpAddress(this.dataset.real);
                    this.classList.add('ip-masked');
                    this.classList.remove('font-bold', 'text-red-600');
                }
            });
            
            logsListContent.appendChild(tr);
        });
    }

    async function loadInitialData() {
        try {
            const [reportsResponse, usersResponse, shopResponse] = await Promise.all([
                fetch('api/get_reports.php'),
                fetch('api/get_users.php'), 
                fetch('api/get_shop_items.php') 
            ]);

            const reportsData = await reportsResponse.json();
            const usersData = await usersResponse.json();
            const shopData = await shopResponse.json();

            if (usersData.success && usersData.counts) {
                renderDashboard(usersData.counts);
                if(pendingCountSpan) pendingCountSpan.textContent = usersData.counts.pending;
                if(reportedCountSpan) reportedCountSpan.textContent = usersData.counts.reported;
            }
            
            if (reportsData.success && reportsData.items) {
                allModerationItems = reportsData.items;
                const counts = usersData.success ? usersData.counts : {
                    pending: allModerationItems.filter(i => i.item_type === 'pending').length,
                    reported: allModerationItems.filter(i => i.item_type === 'reported').length
                };
                renderModerationList(allModerationItems, counts);
            } else {
                moderationListPending.innerHTML = '<p class="text-center text-red-500 py-8">İçerikler yüklenemedi.</p>';
            }
            
            if (usersData.success && usersData.users) {
                allUsers = usersData.users;
                renderUserList(allUsers);
            } else {
                userListContent.innerHTML = '<tr><td colspan="6" class="p-8 text-center text-red-500">Kullanıcılar yüklenemedi.</td></tr>';
            }
            
            if (shopData.success && shopData.items) {
                allShopItems = shopData.items;
                renderShopList(allShopItems);
            } else {
                shopListContent.innerHTML = '<tr><td colspan="6" class="p-8 text-center text-red-500">Mağaza ürünleri yüklenemedi.</td></tr>';
            }

        } catch (error) {
            console.error("Veri yüklenirken hata oluştu:", error);
        }
    }
    
    function renderDashboard(counts) {
        if(statTotalUsers) statTotalUsers.textContent = counts.users ?? '...';
        if(statPending) statPending.textContent = counts.pending ?? '...';
        if(statReported) statReported.textContent = counts.reported ?? '...';
    }

    function renderModerationList(items, counts) {
        moderationListPending.innerHTML = '';
        moderationListReported.innerHTML = '';
        
        const pendingItems = items.filter(item => item.item_type === 'pending');
        const reportedItems = items.filter(item => item.item_type === 'reported');
        
        if(pendingCountSpan) pendingCountSpan.textContent = counts.pending;
        if(reportedCountSpan) reportedCountSpan.textContent = counts.reported;

        if (pendingItems.length === 0) {
            if(emptyPendingDiv) emptyPendingDiv.classList.remove('hidden');
        } else {
            if(emptyPendingDiv) emptyPendingDiv.classList.add('hidden');
            pendingItems.forEach(item => {
                moderationListPending.appendChild(createModerationCard(item));
            });
        }
        
        if (reportedItems.length === 0) {
            if(emptyReportedDiv) emptyReportedDiv.classList.remove('hidden');
        } else {
            if(emptyReportedDiv) emptyReportedDiv.classList.add('hidden');
            reportedItems.forEach(item => {
                moderationListReported.appendChild(createModerationCard(item));
            });
        }
    }
    
    function createModerationCard(item) {
        const itemTypeTR = item.content_type === 'confession' ? 'İtiraf' : 'Yorum';
        const link = `view_confession.php?id=${item.content_type === 'confession' ? item.content_id : item.confession_id}` + (item.content_type === 'comment' ? '#comment-' + item.content_id : ''); 
        
        const card = document.createElement('div');
        card.className = "bg-white p-4 rounded-lg shadow-md border sensitive-data";
        card.dataset.contentType = item.content_type;
        card.dataset.contentId = item.content_id;
        if(item.item_type === 'reported') card.dataset.reportId = item.report_id;
        
        const authorKarma = item.author_karma || 0;
        let cardHTML = `
            <div class="flex justify-between items-start">
                <div>
                    <span class="text-xs font-bold uppercase px-2 py-1 rounded-full ${
                        item.item_type === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800'
                    }">${item.item_type === 'pending' ? 'Onay Bekliyor' : 'Bildirildi'} (${itemTypeTR})</span>
                    
                    <p class="text-slate-600 mt-2">İçerik Sahibi: <strong>${item.content_author}</strong> (Karma: ${authorKarma})</p>
                    ${item.item_type === 'reported' ? `<p class="text-slate-600 mt-1">Bildiren: <strong>${item.reporter_username}</strong></p>` : ''}
                    <p class="text-xs text-slate-400 mt-1">${item.item_date_formatted}</p>
                </div>
                <div class="flex-shrink-0 ml-4">
                    <a href="${link}" target="_blank" class="text-sm font-medium text-emerald-600 hover:text-emerald-800">İçeriği Gör</a>
                </div>
            </div>
            <div class="bg-slate-50 p-3 rounded-md mt-3 border border-slate-200">
                <p class="text-slate-700 whitespace-pre-wrap break-words">${item.content_text_short}</p>
            </div>
            <div class="flex justify-end space-x-2 mt-3">`;

        if (item.item_type === 'pending') {
            cardHTML += `
                <button class="moderate-btn text-sm bg-red-500 text-white px-3 py-1 rounded-md hover:bg-red-600" data-action="reject_content" data-content-id="${item.content_id}" data-content-type="${item.content_type}">Reddet (Sil)</button>
                <button class="moderate-btn text-sm bg-green-500 text-white px-3 py-1 rounded-md hover:bg-green-600" data-action="approve_content" data-content-id="${item.content_id}" data-content-type="${item.content_type}">Onayla</button>
            `;
        } else if (item.item_type === 'reported') {
            cardHTML += `
                <button class="moderate-btn text-sm bg-gray-200 text-gray-800 px-3 py-1 rounded-md hover:bg-gray-300" data-action="dismiss_report" data-report-id="${item.report_id}">Raporu Reddet</button>
                <button class="moderate-btn text-sm bg-red-500 text-white px-3 py-1 rounded-md hover:bg-red-600" data-action="delete_content" data-report-id="${item.report_id}">İçeriği Sil</button>
            `;
        }
        cardHTML += `</div>`;
        card.innerHTML = cardHTML;
        return card;
    }
    
    function maskIpAddress(ip) {
        if (!ip) return 'Bilinmiyor';
        return ip.replace(/\.\d{1,3}\.\d{1,3}$/, '.***.***');
    }

    // === Kullanıcı Listesini Doldurma (KVKK Uyumlu + Mesaj Gönder Butonu) ===
    function renderUserList(users) {
        userListContent.innerHTML = '';
        if (users.length === 0) {
            emptyUsersDiv.classList.remove('hidden');
            return;
        }
        emptyUsersDiv.classList.add('hidden');
        
        users.forEach(user => {
            const tr = document.createElement('tr');
            tr.id = `user-row-${user.id}`;
            tr.className = "sensitive-data";
            
            let isBanned = user.is_banned == 1;
            let banUntil = user.ban_until;
            let statusText = 'Aktif';
            let statusClass = 'bg-green-100 text-green-800';

            if (isBanned) {
                statusText = 'Yasaklı';
                statusClass = 'bg-red-100 text-red-800';
            } else if (banUntil) {
                const banDate = new Date(banUntil);
                if (banDate > new Date()) {
                    isBanned = true;
                    statusText = `Süreli (${banDate.toLocaleDateString()})`;
                    statusClass = 'bg-yellow-100 text-yellow-800';
                }
            }
            
            const roleClass = user.role === 'admin' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800';
            
            const realIp = user.last_ip || 'Yok';
            const maskedIp = maskIpAddress(realIp);
            
            let actionsHtml = '';
            if (isBanned) {
                actionsHtml += `<button class="user-action-btn text-sm text-green-600 hover:text-green-900" data-action="unban" data-user-id="${user.id}">Yasağı Kaldır</button>`;
            } else {
                actionsHtml += `<button class="user-action-btn text-sm text-red-600 hover:text-red-900" data-action="ban" data-user-id="${user.id}">Yasakla</button>`;
            }
            
            if (user.role === 'admin') {
                actionsHtml += `<button class="user-action-btn text-sm text-yellow-600 hover:text-yellow-900 ml-2" data-action="remove_admin" data-user-id="${user.id}">Adminliği Al</button>`;
            } else {
                actionsHtml += `<button class="user-action-btn text-sm text-blue-600 hover:text-blue-900 ml-2" data-action="make_admin" data-user-id="${user.id}">Admin Yap</button>`;
            }
            
            actionsHtml += `<button class="karma-action-btn text-sm text-yellow-600 hover:text-yellow-900 ml-2" data-user-id="${user.id}">Karma Düzenle</button>`;
            // YENİ: Mesaj Gönder Butonu
            actionsHtml += `<button class="notify-action-btn text-sm text-purple-600 hover:text-purple-900 ml-2" data-user-id="${user.id}" data-username="${user.username}">Mesaj Gönder</button>`;

            tr.innerHTML = `
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm font-medium text-gray-900">${user.username}</div>
                    <div class="text-sm text-gray-500">ID: ${user.id}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${roleClass}">
                        ${user.role}
                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${statusClass}">
                        ${statusText}
                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="karma-badge">
                        <svg class="w-4 h-4 text-yellow-600" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.08 3.32a1 1 0 00.95.69h3.498c.969 0 1.371 1.24.588 1.81l-2.83 2.05a1 1 0 00-.364 1.118l1.08 3.32c.3.922-.755 1.688-1.54 1.118l-2.83-2.05a1 1 0 00-1.175 0l-2.83 2.05c-.784.57-1.838-.196-1.54-1.118l1.08-3.32a1 1 0 00-.364-1.118L2.29 8.75c-.783-.57-.38-1.81.588-1.81h3.498a1 1 0 00.95-.69l1.08-3.32z"></path></svg>
                        <span>${user.karma}</span>
                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="text-sm text-gray-500 ip-masked" data-real="${realIp}" title="Tıklayarak göster">${maskedIp}</span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                    ${actionsHtml}
                </td>
            `;
            
            const ipSpan = tr.querySelector('.ip-masked');
            ipSpan.addEventListener('click', function() {
                if (this.textContent.includes('*')) {
                    if(confirm('IP adresini görüntülemek istediğinizden emin misiniz? Bu işlem güvenlik loglarına kaydedilebilir.')) {
                        this.textContent = this.dataset.real;
                        this.classList.remove('ip-masked');
                        this.classList.add('font-bold', 'text-red-600');
                    }
                } else {
                    this.textContent = maskIpAddress(this.dataset.real);
                    this.classList.add('ip-masked');
                    this.classList.remove('font-bold', 'text-red-600');
                }
            });

            userListContent.appendChild(tr);
        });
    }

    function renderShopList(items) {
        shopListContent.innerHTML = '';
        if (items.length === 0) {
            shopListContent.innerHTML = '<tr><td colspan="6" class="p-8 text-center text-gray-500">Mağazada hiç ürün yok.</td></tr>';
            return;
        }
        items.forEach(item => {
            const tr = document.createElement('tr');
            tr.id = `item-row-${item.id}`;
            let typeText = 'Hediye';
            if (item.type === 'badge') typeText = 'Rozet';
            if (item.type === 'feature') typeText = 'Özellik';

            tr.innerHTML = `
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="text-3xl">${item.icon_svg || '❓'}</span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm font-medium text-gray-900">${item.name}</div>
                    <div class="text-sm text-gray-500 truncate" style="max-width: 200px;">${item.description}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                        ${typeText}
                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-emerald-600">${item.price}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-yellow-600">${item.karma_value}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                    <button class="edit-item-btn text-sm text-blue-600 hover:text-blue-900" data-id="${item.id}">Düzenle</button>
                    <button class="delete-item-btn text-sm text-red-600 hover:text-red-900 ml-2" data-id="${item.id}">Sil</button>
                </td>
            `;
            shopListContent.appendChild(tr);
        });
    }

    // Kullanıcı Arama
    userSearchInput.addEventListener('input', (e) => {
        const query = e.target.value.toLowerCase();
        const filteredUsers = allUsers.filter(user => 
            user.username.toLowerCase().includes(query)
        );
        renderUserList(filteredUsers);
    });

    tabs.dashboard.addEventListener('click', () => handleModerationTabClick('dashboard'));
    tabs.pending.addEventListener('click', () => handleModerationTabClick('pending'));
    tabs.reported.addEventListener('click', () => handleModerationTabClick('reported'));
    tabs.users.addEventListener('click', () => handleModerationTabClick('users'));
    tabs.shop.addEventListener('click', () => handleModerationTabClick('shop'));
    tabs.logs.addEventListener('click', () => handleModerationTabClick('logs')); 
    
    // Modal Fonksiyonları
    function openShopModal(item = null) {
        shopForm.reset();
        document.getElementById('form-error-shop').classList.add('hidden');
        if (item) {
            document.getElementById('modal-title').textContent = "Ürünü Düzenle";
            document.getElementById('item-id').value = item.id;
            document.getElementById('item-name').value = item.name;
            document.getElementById('item-description').value = item.description;
            document.getElementById('item-price').value = item.price;
            document.getElementById('item-karma-value').value = item.karma_value;
            document.getElementById('item-type').value = item.type;
            document.getElementById('item-icon-svg').value = item.icon_svg;
        } else {
            document.getElementById('modal-title').textContent = "Yeni Ürün Ekle";
            document.getElementById('item-id').value = '';
        }
        shopModal.classList.remove('hidden');
        shopModal.classList.add('show');
    }
    
    function closeShopModal() {
        shopModal.classList.remove('show');
        setTimeout(() => { shopModal.classList.add('hidden'); }, 300);
    }

    openShopModalBtn.addEventListener('click', () => openShopModal());
    document.getElementById('modal-close-btn').addEventListener('click', closeShopModal);
    document.getElementById('modal-cancel-btn').addEventListener('click', closeShopModal);
    shopModal.addEventListener('click', (e) => { if(e.target === shopModal) closeShopModal(); });

    shopForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(shopForm);
        const data = Object.fromEntries(formData.entries());
        const action = data.id ? 'update' : 'create';
        
        try {
            const response = await fetch('api/manage_shop_item.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: action, ...data })
            });
            const result = await response.json();
            if (result.success) {
                showToast(action === 'create' ? 'Ürün oluşturuldu!' : 'Ürün güncellendi!', 'success');
                closeShopModal();
                const shopResponse = await fetch('api/get_shop_items.php');
                const shopData = await shopResponse.json();
                if (shopData.success) { allShopItems = shopData.items; renderShopList(allShopItems); }
            } else {
                const err = document.getElementById('form-error-shop');
                err.textContent = result.message; err.classList.remove('hidden');
            }
        } catch (error) { console.error(error); }
    });

    // --- Karma Modal İşlevleri ---
    function openKarmaModal(user) {
        karmaForm.reset();
        document.getElementById('form-error-karma').classList.add('hidden');
        document.getElementById('karma-modal-title').textContent = `${user.username} Karmasını Düzenle`;
        document.getElementById('karma-user-id').value = user.id;
        document.getElementById('karma-username').value = user.username;
        document.getElementById('karma-amount').value = user.karma;
        karmaModal.classList.remove('hidden');
        karmaModal.classList.add('show');
    }
    function closeKarmaModal() {
        karmaModal.classList.remove('show');
        setTimeout(() => { karmaModal.classList.add('hidden'); }, 300);
    }
    document.getElementById('karma-modal-close-btn').addEventListener('click', closeKarmaModal);
    document.getElementById('karma-modal-cancel-btn').addEventListener('click', closeKarmaModal);
    karmaModal.addEventListener('click', (e) => { if(e.target === karmaModal) closeKarmaModal(); });

    karmaForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(karmaForm);
        const data = Object.fromEntries(formData.entries());
        try {
            const response = await fetch('api/manage_user.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'update_karma', user_id: data.user_id, karma: data.karma })
            });
            const result = await response.json();
            if (result.success) {
                showToast('Karma güncellendi!', 'success');
                closeKarmaModal();
                const userIndex = allUsers.findIndex(u => u.id == data.user_id);
                if (userIndex > -1) { allUsers[userIndex].karma = data.karma; renderUserList(allUsers); }
            } else {
                const err = document.getElementById('form-error-karma');
                err.textContent = result.message; err.classList.remove('hidden');
            }
        } catch (error) { console.error(error); }
    });

    // --- YENİ: Bildirim Modalı İşlevleri ---
    function openNotifyModal(userId, username) {
        notifyForm.reset();
        document.getElementById('notify-user-id').value = userId;
        document.getElementById('notify-username').value = username;
        notifyModal.classList.remove('hidden');
        notifyModal.classList.add('show');
    }

    function closeNotifyModal() {
        notifyModal.classList.remove('show');
        setTimeout(() => { notifyModal.classList.add('hidden'); }, 300);
    }

    document.getElementById('notify-modal-close-btn').addEventListener('click', closeNotifyModal);
    document.getElementById('notify-modal-cancel-btn').addEventListener('click', closeNotifyModal);
    notifyModal.addEventListener('click', (e) => { if(e.target === notifyModal) closeNotifyModal(); });

    notifyForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(notifyForm);
        const data = Object.fromEntries(formData.entries());

        try {
            const response = await fetch('api/send_admin_notification.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });
            const result = await response.json();
            
            if (result.success) {
                showToast(result.message, 'success');
                closeNotifyModal();
            } else {
                showToast(result.message, 'error');
            }
        } catch (error) {
            console.error('Bildirim gönderme hatası:', error);
            showToast('Bir ağ hatası oluştu.', 'error');
        }
    });


    // Global Click Listener
    document.body.addEventListener('click', async function(event) {
        // Moderasyon
        const moderateBtn = event.target.closest('.moderate-btn');
        if (moderateBtn) {
            const action = moderateBtn.dataset.action;
            const payload = { 
                action: action, 
                report_id: moderateBtn.dataset.reportId, 
                content_id: moderateBtn.dataset.contentId,
                content_type: moderateBtn.dataset.contentType 
            };
            
            if (!confirm('Bu işlemi yapmak istediğinizden emin misiniz?')) return;
            moderateBtn.disabled = true; moderateBtn.textContent = '...';

            try {
                const response = await fetch('api/moderate_content.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });
                const result = await response.json();
                if (result.success) {
                    showToast('İşlem başarılı!', 'success');
                    moderateBtn.closest('div.bg-white').remove();
                } else {
                    showToast(result.message, 'error');
                    moderateBtn.disabled = false;
                }
            } catch (e) { showToast('Hata oluştu', 'error'); }
        }

        // Kullanıcı İşlemleri
        const userActionBtn = event.target.closest('.user-action-btn');
        if (userActionBtn) {
            const action = userActionBtn.dataset.action;
            const userId = userActionBtn.dataset.userId;
            // KVKK: Yasaklama Sebebi İsteme (Basit Prompt)
            let reason = "";
            if (action === 'ban') {
                reason = prompt("Lütfen yasaklama sebebini girin (KVKK kaydı için zorunludur):");
                if (reason === null) return; // İptal edildi
                if (reason.trim() === "") { alert("Sebep belirtmelisiniz!"); return; }
            } else {
                if (!confirm(`Bu kullanıcıyı '${action}' istediğinizden emin misiniz?`)) return;
            }

            try {
                const response = await fetch('api/manage_user.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: action, user_id: userId }) 
                });
                const result = await response.json();
                if (result.success) {
                    showToast('Kullanıcı güncellendi!', 'success');
                    const userIndex = allUsers.findIndex(u => u.id == userId);
                    if (userIndex > -1) {
                        if (action === 'ban') { allUsers[userIndex].is_banned = 1; allUsers[userIndex].ban_until = null; }
                        if (action === 'unban') { allUsers[userIndex].is_banned = 0; allUsers[userIndex].ban_until = null; }
                        if (action === 'make_admin') allUsers[userIndex].role = 'admin';
                        if (action === 'remove_admin') allUsers[userIndex].role = 'user';
                        renderUserList(allUsers);
                    }
                } else {
                    showToast(result.message, 'error');
                }
            } catch (e) { showToast('Hata oluştu', 'error'); }
        }

        // Karma Butonu
        const karmaActionBtn = event.target.closest('.karma-action-btn');
        if (karmaActionBtn) {
            const user = allUsers.find(u => u.id == karmaActionBtn.dataset.userId);
            if (user) openKarmaModal(user);
        }
        
        // YENİ: Mesaj Gönder Butonu
        const notifyActionBtn = event.target.closest('.notify-action-btn');
        if (notifyActionBtn) {
            const userId = notifyActionBtn.dataset.userId;
            const username = notifyActionBtn.dataset.username;
            openNotifyModal(userId, username);
        }

        // Mağaza Butonları
        const editItemBtn = event.target.closest('.edit-item-btn');
        if (editItemBtn) {
            const item = allShopItems.find(i => i.id == editItemBtn.dataset.id);
            if (item) openShopModal(item);
        }
        const deleteItemBtn = event.target.closest('.delete-item-btn');
        if (deleteItemBtn) {
            if(!confirm('Silmek istediğinize emin misiniz?')) return;
            try {
                 const response = await fetch('api/manage_shop_item.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'delete', id: deleteItemBtn.dataset.id })
                });
                const result = await response.json();
                if (result.success) {
                    showToast('Ürün silindi', 'success');
                    allShopItems = allShopItems.filter(i => i.id != deleteItemBtn.dataset.id);
                    renderShopList(allShopItems);
                } else { showToast(result.message, 'error'); }
            } catch(e) { showToast('Hata', 'error'); }
        }
    });

    loadInitialData();
});
</script>

<?php include 'templates/footer.php'; ?>