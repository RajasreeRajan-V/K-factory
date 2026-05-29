<?php


if (!function_exists('cloudAssets')) {

    /**
     * Generate full URL for cloud-hosted assets.
     *
     * @param string $path
     * @return string
     */
    function cloudAssets($path)
    {
        // Base URL from config or .env
        $baseUrl = config('app.cloud_asset_url', '/');

        // Combine base URL and path
        return rtrim($baseUrl, '/') . '/' . ltrim($path, '/');
    }
}
