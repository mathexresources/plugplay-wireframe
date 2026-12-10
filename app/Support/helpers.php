<?php

if (! function_exists('czk')) {
    function czk(int|float|null $v): string
    {
        return number_format((int) $v, 0, ',', ' ').' Kč';
    }
}

if (! function_exists('plural')) {
    /** Czech plural: plural(3, 'upgrade', 'upgrady', 'upgradů') */
    function plural(int $n, string $one, string $few, string $many): string
    {
        return $n === 1 ? $one : ($n >= 2 && $n <= 4 ? $few : $many);
    }
}

if (! function_exists('youtube_id')) {
    /** Video id from any common YouTube URL (watch, youtu.be, shorts, embed), else null. */
    function youtube_id(?string $url): ?string
    {
        if (! $url) return null;
        if (preg_match('~(?:youtube(?:-nocookie)?\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/)|youtu\.be/)([A-Za-z0-9_-]{11})~', $url, $m)) return $m[1];
        return null;
    }
}
