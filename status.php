<?php
// status.php - Sistem Durumu Sayfası
require_once 'includes/init.php';

$page_title = "Sistem Durumu - Aynenn.com";
$meta_description = "Aynenn.com sistemlerinin güncel durumu. API, Web Sitesi ve Veritabanı çalışma durumu.";

// Bileşenleri Çek
$components = [];
try {
    $stmt = $pdo->query("SELECT * FROM system_components ORDER BY id ASC");
    $components = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {}

// Aktif Olayları Çek (Son 5)
$incidents = [];
try {
    $stmt = $pdo->query("
        SELECT * FROM system_incidents 
        ORDER BY (CASE WHEN status != 'resolved' THEN 0 ELSE 1 END), created_at DESC 
        LIMIT 5
    ");
    $incidents = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Olay güncellemelerini çek
    foreach ($incidents as &$inc) {
        $stmtUp = $pdo->prepare("SELECT * FROM incident_updates WHERE incident_id = ? ORDER BY created_at DESC");
        $stmtUp->execute([$inc['id']]);
        $inc['updates'] = $stmtUp->fetchAll(PDO::FETCH_ASSOC);
    }
} catch (PDOException $e) {}

// Genel Durumu Belirle
$global_status = 'operational';
foreach ($components as $c) {
    if ($c['status'] === 'major_outage') { $global_status = 'major_outage'; break; }
    if ($c['status'] === 'partial_outage' && $global_status !== 'major_outage') { $global_status = 'partial_outage'; }
    if ($c['status'] === 'degraded' && $global_status === 'operational') { $global_status = 'degraded'; }
}

// Renk ve Metin Helperları
function getStatusColor($status) {
    switch ($status) {
        case 'operational': return 'bg-emerald-500';
        case 'degraded': return 'bg-yellow-500';
        case 'partial_outage': return 'bg-orange-500';
        case 'major_outage': return 'bg-red-600';
        default: return 'bg-gray-500';
    }
}
function getStatusText($status) {
    switch ($status) {
        case 'operational': return 'Tüm Sistemler Çalışıyor';
        case 'degraded': return 'Düşük Performans';
        case 'partial_outage': return 'Kısmi Kesinti';
        case 'major_outage': return 'Büyük Kesinti';
        default: return 'Bilinmiyor';
    }
}
function getComponentStatusText($status) {
    switch ($status) {
        case 'operational': return 'Çalışıyor';
        case 'degraded': return 'Yavaşlama';
        case 'partial_outage': return 'Kısmi Kesinti';
        case 'major_outage': return 'Hizmet Dışı';
        default: return 'Bilinmiyor';
    }
}

include 'templates/header.php';
?>

<!-- Özel Stil (Discord Status benzeri) -->
<style>
    .status-bar { height: 6px; border-radius: 3px; }
    .component-row { transition: background-color 0.2s; }
    .component-row:hover { background-color: #f8fafc; }
    .incident-timeline { border-left: 2px solid #e2e8f0; margin-left: 10px; padding-left: 20px; }
    .timeline-dot { width: 12px; height: 12px; background: #cbd5e1; border-radius: 50%; position: absolute; left: -7px; top: 5px; }
</style>

<div class="bg-gray-50 min-h-screen pb-12">
    
    <!-- Üst Banner -->
    <div class="<?php echo getStatusColor($global_status); ?> text-white py-12 text-center shadow-lg transition-colors duration-500">
        <div class="container mx-auto px-4">
            <?php if($global_status === 'operational'): ?>
                <svg class="w-16 h-16 mx-auto mb-4 opacity-90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <h1 class="text-3xl md:text-4xl font-bold">Tüm Sistemler Çalışıyor</h1>
            <?php else: ?>
                <svg class="w-16 h-16 mx-auto mb-4 opacity-90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                <h1 class="text-3xl md:text-4xl font-bold"><?php echo getStatusText($global_status); ?></h1>
            <?php endif; ?>
            <p class="mt-2 opacity-90">Son güncelleme: <?php echo date('H:i'); ?></p>
        </div>
    </div>

    <div class="container mx-auto px-4 max-w-4xl -mt-8">
        
        <!-- Bileşen Listesi -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden mb-8 border border-slate-200">
            <div class="p-6 border-b border-slate-100">
                <h2 class="text-xl font-bold text-slate-800">Sistem Bileşenleri</h2>
            </div>
            <div class="divide-y divide-slate-100">
                <?php foreach ($components as $comp): ?>
                <div class="component-row p-5 flex justify-between items-center">
                    <div>
                        <div class="font-medium text-slate-800 text-lg"><?php echo htmlspecialchars($comp['name']); ?></div>
                        <?php if(!empty($comp['description'])): ?>
                            <div class="text-sm text-slate-500"><?php echo htmlspecialchars($comp['description']); ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="flex items-center">
                        <span class="text-sm font-medium <?php 
                            if($comp['status']=='operational') echo 'text-emerald-600';
                            elseif($comp['status']=='degraded') echo 'text-yellow-600';
                            else echo 'text-red-600';
                        ?> mr-3">
                            <?php echo getComponentStatusText($comp['status']); ?>
                        </span>
                        <div class="w-3 h-3 rounded-full <?php echo getStatusColor($comp['status']); ?>"></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Aktif Olaylar / Geçmiş -->
        <div class="space-y-8">
            <h2 class="text-2xl font-bold text-slate-800 ml-2">Olay Geçmişi</h2>
            
            <?php if(empty($incidents)): ?>
                <div class="text-center py-12 bg-white rounded-xl shadow-sm border border-slate-200">
                    <p class="text-slate-500">Yakın zamanda rapor edilen bir olay yok.</p>
                </div>
            <?php else: ?>
                <?php foreach ($incidents as $incident): ?>
                    <div class="bg-white rounded-xl shadow-md border border-slate-200 overflow-hidden">
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-4">
                                <h3 class="text-lg font-bold text-slate-800"><?php echo htmlspecialchars($incident['title']); ?></h3>
                                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase
                                    <?php 
                                        if($incident['status']=='resolved') echo 'bg-green-100 text-green-800';
                                        elseif($incident['status']=='monitoring') echo 'bg-blue-100 text-blue-800';
                                        else echo 'bg-yellow-100 text-yellow-800';
                                    ?>">
                                    <?php 
                                        $statusMap = ['investigating'=>'İnceleniyor', 'identified'=>'Tespit Edildi', 'monitoring'=>'İzleniyor', 'resolved'=>'Çözüldü'];
                                        echo $statusMap[$incident['status']] ?? $incident['status']; 
                                    ?>
                                </span>
                            </div>
                            
                            <div class="space-y-6 mt-6">
                                <?php foreach ($incident['updates'] as $update): ?>
                                    <div class="relative incident-timeline">
                                        <div class="timeline-dot"></div>
                                        <div class="text-sm text-slate-500 mb-1"><?php echo date('d.m.Y H:i', strtotime($update['created_at'])); ?></div>
                                        <div class="text-slate-700 leading-relaxed"><?php echo nl2br(htmlspecialchars($update['message'])); ?></div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
            
            <div class="text-center text-sm text-slate-400 py-4">
                <a href="index.php" class="hover:text-emerald-500 transition-colors">&larr; Ana Sayfaya Dön</a>
            </div>
        </div>

    </div>
</div>

<?php require_once 'templates/footer.php'; ?>