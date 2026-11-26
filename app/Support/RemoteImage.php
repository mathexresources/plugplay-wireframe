<?php

namespace App\Support;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Downloads an image from a public URL for the admin ("paste image address").
 * Guards against SSRF: only http(s), only public IP addresses, no redirects to elsewhere, size and type limits.
 */
class RemoteImage
{
    private const MAX_BYTES = 5 * 1024 * 1024;
    private const TYPES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];

    public static function download(string $url, string $dir): ?string
    {
        $parts = parse_url($url);
        if (! $parts || ! in_array(strtolower($parts['scheme'] ?? ''), ['http', 'https'], true) || empty($parts['host'])) return null;
        if (isset($parts['user']) || isset($parts['pass'])) return null;

        $host = trim($parts['host'], '[]');
        $ips = filter_var($host, FILTER_VALIDATE_IP) ? [$host] : array_merge(
            array_column(@dns_get_record($host, DNS_A) ?: [], 'ip'),
            array_column(@dns_get_record($host, DNS_AAAA) ?: [], 'ipv6'),
        );
        if (! $ips) $ips = array_filter([gethostbyname($host)], fn ($ip) => $ip !== $host);
        if (! $ips) return null;
        foreach ($ips as $ip) {
            if (! filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) return null;
        }

        try {
            // pin the connection to the checked address so DNS cannot change between check and request
            $port = $parts['port'] ?? (strtolower($parts['scheme']) === 'https' ? 443 : 80);
            $res = Http::timeout(10)->connectTimeout(5)->withoutRedirecting()
                ->withOptions(['curl' => [CURLOPT_RESOLVE => ["{$host}:{$port}:".(str_contains($ips[0], ':') ? "[{$ips[0]}]" : $ips[0])]]])
                ->withHeaders(['User-Agent' => 'PlugPlay-admin/1.0', 'Accept' => 'image/*'])
                ->get($url);
        } catch (\Throwable) {
            return null;
        }
        if (! $res->successful()) return null;

        $body = $res->body();
        if ($body === '' || strlen($body) > self::MAX_BYTES) return null;
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->buffer($body);
        if (! isset(self::TYPES[$mime]) || @getimagesizefromstring($body) === false) return null;

        $path = trim($dir, '/').'/'.Str::random(40).'.'.self::TYPES[$mime];
        Storage::disk('public')->put($path, $body);
        return $path;
    }
}
