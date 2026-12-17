<?php
// Simple sitemap generator for Laravel RumahPeduli
// Save this file as public/sitemap.php and set up a cron job

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\PantiAsuhan;
use App\Models\Campaign;
use Carbon\Carbon;

function generateSitemap() {
    $baseUrl = env('APP_URL', 'https://rumahpeduli.rf.gd');
    
    $xml = '<?xml version="1.0" encoding="UTF-8"?>';
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
    
    // Static pages
    $staticPages = [
        '' => 'daily', // Homepage
        '/tentang' => 'monthly',
        '/kontak' => 'monthly',
        '/cara-kerja' => 'monthly',
        '/privacy-policy' => 'monthly',
        '/terms' => 'monthly',
    ];
    
    foreach ($staticPages as $page => $changefreq) {
        $xml .= '<url>';
        $xml .= '<loc>' . $baseUrl . $page . '</loc>';
        $xml .= '<lastmod>' . Carbon::now()->format('Y-m-d') . '</lastmod>';
        $xml .= '<changefreq>' . $changefreq . '</changefreq>';
        $xml .= '<priority>'.($page === '' ? '1.0' : '0.8').'</priority>';
        $xml .= '</url>';
    }
    
    // Dynamic pages - Panti Asuhan
    try {
        $pantis = PantiAsuhan::where('is_verified', true)->get();
        foreach ($pantis as $panti) {
            $xml .= '<url>';
            $xml .= '<loc>' . $baseUrl . '/panti/' . $panti->slug . '</loc>';
            $xml .= '<lastmod>' . $panti->updated_at->format('Y-m-d') . '</lastmod>';
            $xml .= '<changefreq>weekly</changefreq>';
            $xml .= '<priority>0.7</priority>';
            $xml .= '</url>';
        }
    } catch (Exception $e) {
        // Skip if error
    }
    
    // Dynamic pages - Campaigns
    try {
        $campaigns = Campaign::where('status', 'active')->get();
        foreach ($campaigns as $campaign) {
            $xml .= '<url>';
            $xml .= '<loc>' . $baseUrl . '/kampanye/' . $campaign->slug . '</loc>';
            $xml .= '<lastmod>' . $campaign->updated_at->format('Y-m-d') . '</lastmod>';
            $xml .= '<changefreq>weekly</changefreq>';
            $xml .= '<priority>0.7</priority>';
            $xml .= '</url>';
        }
    } catch (Exception $e) {
        // Skip if error
    }
    
    $xml .= '</urlset>';
    
    // Save to file
    file_put_contents(__DIR__ . '/public/sitemap.xml', $xml);
    
    return true;
}

// Run generation
if (php_sapi_name() === 'cli') {
    generateSitemap();
    echo "Sitemap generated successfully!\n";
}
?>