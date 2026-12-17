<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SeoController extends Controller
{
    /**
     * Generate sitemap.xml
     */
    public function sitemap()
    {
        try {
            $baseUrl = config('app.url');
            
            $xml = '<?xml version="1.0" encoding="UTF-8"?>';
            $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
            
            // Static pages
            $staticPages = [
                '' => ['changefreq' => 'daily', 'priority' => '1.0'],
                '/tentang' => ['changefreq' => 'monthly', 'priority' => '0.8'],
                '/kontak' => ['changefreq' => 'monthly', 'priority' => '0.8'],
                '/cara-kerja' => ['changefreq' => 'monthly', 'priority' => '0.8'],
                '/privacy-policy' => ['changefreq' => 'monthly', 'priority' => '0.6'],
                '/terms' => ['changefreq' => 'monthly', 'priority' => '0.6'],
                '/login' => ['changefreq' => 'monthly', 'priority' => '0.4'],
                '/register' => ['changefreq' => 'monthly', 'priority' => '0.4'],
                '/panti' => ['changefreq' => 'weekly', 'priority' => '0.9'],
                '/kampanye' => ['changefreq' => 'weekly', 'priority' => '0.9'],
            ];
            
            $now = now()->format('Y-m-d');
            
            foreach ($staticPages as $page => $config) {
                $xml .= '<url>';
                $xml .= '<loc>' . $baseUrl . $page . '</loc>';
                $xml .= '<lastmod>' . $now . '</lastmod>';
                $xml .= '<changefreq>' . $config['changefreq'] . '</changefreq>';
                $xml .= '<priority>' . $config['priority'] . '</priority>';
                $xml .= '</url>';
            }
            
            // Try to add dynamic content if models exist
            try {
                // Panti Asuhan
                if (class_exists('\App\Models\PantiAsuhan')) {
                    $pantis = \App\Models\PantiAsuhan::where('is_verified', true)
                        ->select('slug', 'updated_at')
                        ->get();
                    
                    foreach ($pantis as $panti) {
                        $xml .= '<url>';
                        $xml .= '<loc>' . $baseUrl . '/panti/' . $panti->slug . '</loc>';
                        $xml .= '<lastmod>' . $panti->updated_at->format('Y-m-d') . '</lastmod>';
                        $xml .= '<changefreq>weekly</changefreq>';
                        $xml .= '<priority>0.7</priority>';
                        $xml .= '</url>';
                    }
                }
                
                // Campaigns
                if (class_exists('\App\Models\Campaign')) {
                    $campaigns = \App\Models\Campaign::where('status', 'active')
                        ->select('slug', 'updated_at')
                        ->get();
                    
                    foreach ($campaigns as $campaign) {
                        $xml .= '<url>';
                        $xml .= '<loc>' . $baseUrl . '/kampanye/' . $campaign->slug . '</loc>';
                        $xml .= '<lastmod>' . $campaign->updated_at->format('Y-m-d') . '</lastmod>';
                        $xml .= '<changefreq>weekly</changefreq>';
                        $xml .= '<priority>0.7</priority>';
                        $xml .= '</url>';
                    }
                }
            } catch (\Exception $e) {
                // Skip dynamic content if there's an error
            }
            
            $xml .= '</urlset>';
            
            return response($xml, 200)
                ->header('Content-Type', 'application/xml');
                
        } catch (\Exception $e) {
            // Fallback simple sitemap
            $baseUrl = config('app.url');
            $xml = '<?xml version="1.0" encoding="UTF-8"?>';
            $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
            $xml .= '<url><loc>' . $baseUrl . '</loc><changefreq>daily</changefreq><priority>1.0</priority></url>';
            $xml .= '<url><loc>' . $baseUrl . '/panti</loc><changefreq>weekly</changefreq><priority>0.9</priority></url>';
            $xml .= '<url><loc>' . $baseUrl . '/kampanye</loc><changefreq>weekly</changefreq><priority>0.9</priority></url>';
            $xml .= '</urlset>';
            
            return response($xml, 200)
                ->header('Content-Type', 'application/xml');
        }
    }
    
    /**
     * Show robots.txt
     */
    public function robots()
    {
        $robots = "User-agent: *\n";
        $robots .= "Allow: /\n";
        $robots .= "Disallow: /admin/\n";
        $robots .= "Disallow: /login\n";
        $robots .= "Disallow: /register\n";
        $robots .= "Disallow: /password/reset\n";
        $robots .= "Disallow: /storage/\n\n";
        $robots .= "Sitemap: " . config('app.url') . "/sitemap.xml\n";
        $robots .= "\n# Crawl delay\n";
        $robots .= "Crawl-delay: 2\n\n";
        $robots .= "# Googlebot specific\n";
        $robots .= "User-agent: Googlebot\n";
        $robots .= "Allow: /\n\n";
        $robots .= "# Bingbot\n";
        $robots .= "User-agent: Bingbot\n";
        $robots .= "Allow: /";
        
        return response($robots, 200)
            ->header('Content-Type', 'text/plain');
    }
    
    /**
     * Meta tags for SEO
     */
    public static function getMetaTags($page = 'home', $data = null)
    {
        $baseUrl = config('app.url');
        $siteName = config('app.name', 'Rumah Peduli');
        
        $defaultTags = [
            'title' => $siteName . ' - Platform Donasi Panti Asuhan',
            'description' => 'Platform donasi terpercaya untuk panti asuhan di Indonesia. Donasi mudah, transparan, dan berdampak langsung.',
            'keywords' => 'donasi, panti asuhan, yayasan, anak yatim, sedekah, zakat, sosial, Indonesia',
            'canonical' => $baseUrl,
            'og:title' => $siteName . ' - Platform Donasi Panti Asuhan',
            'og:description' => 'Platform donasi terpercaya untuk panti asuhan di Indonesia',
            'og:image' => $baseUrl . '/images/og-image.jpg',
            'og:url' => $baseUrl,
            'og:type' => 'website',
            'twitter:card' => 'summary_large_image',
        ];
        
        if ($page === 'panti' && $data) {
            $defaultTags['title'] = $data->nama . ' - Panti Asuhan | ' . $siteName;
            $defaultTags['description'] = substr(strip_tags($data->deskripsi), 0, 150) . '... Donasikan untuk ' . $data->nama;
            $defaultTags['og:title'] = $data->nama . ' - Panti Asuhan';
            $defaultTags['og:description'] = substr(strip_tags($data->deskripsi), 0, 150) . '...';
            $defaultTags['canonical'] = $baseUrl . '/panti/' . $data->slug;
            $defaultTags['og:url'] = $baseUrl . '/panti/' . $data->slug;
        }
        
        if ($page === 'kampanye' && $data) {
            $defaultTags['title'] = $data->judul . ' - Kampanye Donasi | ' . $siteName;
            $defaultTags['description'] = substr(strip_tags($data->deskripsi), 0, 150) . '... Bantu wujudkan ' . $data->judul;
            $defaultTags['og:title'] = $data->judul . ' - Kampanye Donasi';
            $defaultTags['og:description'] = substr(strip_tags($data->deskripsi), 0, 150) . '...';
            $defaultTags['canonical'] = $baseUrl . '/kampanye/' . $data->slug;
            $defaultTags['og:url'] = $baseUrl . '/kampanye/' . $data->slug;
        }
        
        return $defaultTags;
    }
}