<?php
// supabase-config.php
define('SUPABASE_URL', 'https://pyiaajkbrvarotodsvlm.supabase.co');
define('SUPABASE_ANON_KEY', 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6InB5aWFhamticnZhcm90b2RzdmxtIiwicm9sZSI6ImFub24iLCJpYXQiOjE3OTA1MTE3MDEsImV4cCI6MjEwNjA4NzcwMX0.ZN5jWyftLu9PxtN-nR_aFySMyy68wCRfcrnxyeYrigA');

/**
 * Helper untuk memanggil Supabase REST API menggunakan PHP cURL (PHP 8.0 - 8.5+)
 */
function supabaseRequest(string $method, string $endpoint, ?array $body = null, array $extraHeaders = []): array
{
    $url = rtrim(SUPABASE_URL, '/') . '/rest/v1/' . ltrim($endpoint, '/');

    $headers = array_merge([
        'apikey: ' . SUPABASE_ANON_KEY,
        'Authorization: Bearer ' . SUPABASE_ANON_KEY,
        'Content-Type: application/json',
        'Prefer: return=representation'
    ], $extraHeaders);

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, strtoupper($method));
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);

    if ($body !== null) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
    }

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);

    if ($curlError) {
        return ['data' => null, 'error' => $curlError, 'status' => 0];
    }

    $decoded = json_decode($response, true);
    if ($httpCode >= 400) {
        return ['data' => null, 'error' => $decoded['message'] ?? 'HTTP Error ' . $httpCode, 'status' => $httpCode];
    }

    return ['data' => $decoded, 'error' => null, 'status' => $httpCode];
}