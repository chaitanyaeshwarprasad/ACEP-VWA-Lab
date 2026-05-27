<?php
/**
 * Local static assets (faster on XAMPP — no CDN wait when offline/slow internet).
 */
if (!defined('ACEP_ASSET_VER')) {
    define('ACEP_ASSET_VER', '1');
}

function acep_asset_url(string $path): string {
    return BASE_URL . 'assets/vendor/' . ltrim($path, '/');
}
