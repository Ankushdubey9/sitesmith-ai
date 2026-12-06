<?php
namespace App\Services;

use App\Models\Business;
use App\Models\Source;
use Illuminate\Support\Facades\Http;

class SourceCollector
{
    public function collect(Business $business): array
    {
        $evidence = [];
        foreach ($business->sources()->get() as $source) {
            if ($source->extracted_text) $evidence[] = ['source'=>$source->url ?: $source->original_name, 'text'=>$source->extracted_text];
        }
        $urls = array_filter(array_merge([$business->website_url, $business->google_business_url], array_values($business->social_links ?? [])));
        foreach ($urls as $url) {
            if (!$this->safePublicUrl($url)) continue;
            try {
                $response = Http::timeout(8)->withHeaders(['User-Agent'=>'Mozilla/5.0 (compatible; BusinessWebsiteBuilder/1.0)'])->get($url);
                if (!$response->successful()) throw new \RuntimeException('HTTP '.$response->status());
                $html = substr($response->body(), 0, 500000);
                $text = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($html))));
                $text = mb_substr($text, 0, 12000);
                Source::firstOrCreate(['business_id'=>$business->id,'url'=>$url], ['type'=>'url','extracted_text'=>$text,'status'=>'read']);
                if ($text) $evidence[] = ['source'=>$url,'text'=>$text];
            } catch (\Throwable $e) {
                Source::firstOrCreate(['business_id'=>$business->id,'url'=>$url], ['type'=>'url','status'=>'blocked','error_message'=>'Could not read automatically. Ask owner to paste relevant details.']);
            }
        }
        if (config('services.serpapi.key')) {
            try {
                $r = Http::timeout(10)->get('https://serpapi.com/search.json', ['engine'=>'google','q'=>$business->name.' '.$business->city,'api_key'=>config('services.serpapi.key')]);
                foreach (array_slice($r->json('organic_results',[]),0,5) as $item) {
                    $evidence[] = ['source'=>$item['link'] ?? 'Search result','text'=>($item['title'] ?? '').' '.($item['snippet'] ?? '')];
                }
            } catch (\Throwable $e) { /* Search is optional; generation can proceed with owner evidence. */ }
        }
        return $evidence;
    }

    private function safePublicUrl(string $url): bool
    {
        if (!filter_var($url, FILTER_VALIDATE_URL) || !in_array(parse_url($url, PHP_URL_SCHEME), ['http','https'])) return false;
        $host = parse_url($url, PHP_URL_HOST);
        if (!$host) return false;
        $ip = gethostbyname($host);
        if (filter_var($ip, FILTER_VALIDATE_IP) && !filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) return false;
        return true;
    }
}
