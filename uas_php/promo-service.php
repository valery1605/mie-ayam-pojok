<?php
// promo-service.php
require_once __DIR__ . '/supabase-config.php';

// Ambil semua promo mingguan dari Supabase
function getAllPromos(): array
{
    $res = supabaseRequest('GET', 'promo_harian?select=*&order=hari_index.asc');
    return ($res['error'] === null && is_array($res['data'])) ? $res['data'] : [];
}

// Ambil promo berdasarkan hari ini (WIB) — DINONAKTIFKAN
function getTodayPromo(): ?array
{
    // Hapus baris "return null;" di bawah ini jika ingin mengaktifkan diskon kembali
    return null;

    date_default_timezone_set('Asia/Jakarta');
    $days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    $todayName = $days[(int) date('w')];

    $res = supabaseRequest('GET', 'promo_harian?select=*&hari=ilike.' . rawurlencode($todayName) . '&limit=1');
    if ($res['error'] === null && !empty($res['data'][0])) {
        return $res['data'][0];
    }
    return null;
}

// Update promo per hari dari halaman admin
function updatePromo($hariIndex, array $updatedData): bool
{
    $res = supabaseRequest(
        'PATCH',
        'promo_harian?hari_index=eq.' . urlencode((string) $hariIndex),
        $updatedData
    );
    return $res['error'] === null;
}

// Ambil semua produk dari Supabase
function getAllProducts(): array
{
    $res = supabaseRequest('GET', 'menu_produk?select=*&order=id.asc');
    return ($res['error'] === null && is_array($res['data'])) ? $res['data'] : [];
}