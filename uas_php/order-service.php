<?php
// order-service.php
require_once __DIR__ . '/supabase-config.php';

// Buat pesanan baru + item-itemnya
function createOrder(?string $namaPelanggan, array $items, float $total): ?int
{
    $resOrder = supabaseRequest('POST', 'orders', [
        'nama_pelanggan' => $namaPelanggan ?: null,
        'status_pesanan' => 'baru',
        'status_pembayaran' => 'menunggu',
        'total_harga' => $total
    ]);

    if ($resOrder['error'] !== null || empty($resOrder['data'][0]['id'])) {
        return null;
    }

    $orderId = (int) $resOrder['data'][0]['id'];
    $itemRows = [];

    foreach ($items as $item) {
        $namaLengkap = !empty($item['catatan'])
            ? $item['nama'] . ' (' . $item['catatan'] . ')'
            : $item['nama'];

        $itemRows[] = [
            'order_id' => $orderId,
            'nama_produk' => $namaLengkap,
            'jumlah' => (int) $item['jumlah'],
            'harga_satuan' => (float) $item['harga'],
            'subtotal' => (float) $item['harga'] * (int) $item['jumlah']
        ];
    }

    if (!empty($itemRows)) {
        supabaseRequest('POST', 'order_items', $itemRows);
    }

    return $orderId;
}

// Ambil semua pesanan beserta item-itemnya
function getAllOrders(): array
{
    $resOrders = supabaseRequest('GET', 'orders?select=*&order=id.desc');
    if ($resOrders['error'] !== null || !is_array($resOrders['data'])) {
        return [];
    }

    $resItems = supabaseRequest('GET', 'order_items?select=*');
    $items = ($resItems['error'] === null && is_array($resItems['data'])) ? $resItems['data'] : [];

    $itemsByOrder = [];
    foreach ($items as $item) {
        $itemsByOrder[$item['order_id']][] = $item;
    }

    $orders = $resOrders['data'];
    foreach ($orders as &$order) {
        $order['items'] = $itemsByOrder[$order['id']] ?? [];
    }

    return $orders;
}

// Update status pesanan
function updateOrderStatus(int $orderId, string $statusBaru): bool
{
    $res = supabaseRequest('PATCH', 'orders?id=eq.' . $orderId, [
        'status_pesanan' => $statusBaru
    ]);
    return $res['error'] === null;
}

// Update status pembayaran
function updatePaymentStatus(int $orderId, string $statusBaru): bool
{
    $res = supabaseRequest('PATCH', 'orders?id=eq.' . $orderId, [
        'status_pembayaran' => $statusBaru
    ]);
    return $res['error'] === null;
}

// AUTO-EXPIRE: Batalkan pesanan yang belum dibayar > 15 menit
function autoExpireOrders(): int
{
    $batasWaktu = gmdate('Y-m-d\TH:i:s\Z', time() - 15 * 60);
    $res = supabaseRequest(
        'PATCH',
        'orders?status_pembayaran=eq.menunggu&dibuat_pada=lt.' . rawurlencode($batasWaktu),
        ['status_pembayaran' => 'gagal']
    );

    if ($res['error'] !== null || !is_array($res['data'])) {
        return 0;
    }
    return count($res['data']);
}

// =====================================================
// ENDPOINT API AJAX (GET / POST / PATCH)
// =====================================================
if (basename($_SERVER['PHP_SELF']) === 'order-service.php') {
    header('Content-Type: application/json');
    $method = $_SERVER['REQUEST_METHOD'];

    // 1. GET: Ambil semua pesanan (untuk Lacak Pesanan & Dashboard)
    if ($method === 'GET') {
        if (isset($_GET['expire']) && $_GET['expire'] === '1') {
            autoExpireOrders();
        }
        echo json_encode(getAllOrders());
        exit;
    }

    // 2. POST: Buat pesanan baru dari products.php
    if ($method === 'POST') {
        $payload = json_decode(file_get_contents('php://input'), true);

        $nama = trim($payload['nama_pelanggan'] ?? '');
        $items = $payload['items'] ?? [];
        $total = (float) ($payload['total_harga'] ?? 0);

        if ($nama === '' || empty($items)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Data pesanan tidak lengkap.']);
            exit;
        }

        $orderId = createOrder($nama, $items, $total);
        if ($orderId === null) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Gagal menyimpan pesanan ke database.']);
            exit;
        }

        echo json_encode(['success' => true, 'order_id' => $orderId]);
        exit;
    }

    // 3. PATCH: Update status pembayaran / dapur dari dashboard.php
    if ($method === 'PATCH') {
        $payload = json_decode(file_get_contents('php://input'), true);
        $orderId = (int) ($payload['id'] ?? 0);
        $action = $payload['action'] ?? '';
        $status = $payload['status'] ?? '';

        if ($orderId <= 0 || $status === '') {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Parameter tidak valid.']);
            exit;
        }

        $ok = ($action === 'payment')
            ? updatePaymentStatus($orderId, $status)
            : updateOrderStatus($orderId, $status);

        echo json_encode(['success' => $ok]);
        exit;
    }
}