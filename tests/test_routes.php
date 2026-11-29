<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$routes = [
    '/' => 'Home',
    '/katalog' => 'Catalog',
    '/produk/kaos-redmango' => 'Product Detail',
    '/studio' => 'Studio',
    '/studio/casing-armor' => 'Studio Casing HP',
    '/api/studio/assets' => 'Studio Active Assets JSON',
    '/studio/pratinjau/simpan' => 'Studio Preview',
    '/keranjang' => 'Cart',
    '/keranjang/kosong' => 'Cart Empty',
    '/checkout/alamat' => 'Checkout Address',
    '/checkout/pengiriman' => 'Checkout Shipping',
    '/checkout/pembayaran' => 'Checkout Payment',
    '/checkout/ringkasan' => 'Checkout Summary',
    '/pembayaran/menunggu' => 'Payment Pending',
    '/pembayaran/berhasil' => 'Payment Success',
    '/pembayaran/gagal' => 'Payment Failed',
    '/konfirmasi-pembayaran' => 'Payment Confirm',
    '/cek-pesanan' => 'Order Check',
    '/pesanan/CPT-2026-001/lacak' => 'Order Tracking',
    '/akun' => 'Account Dashboard',
    '/akun/pesanan' => 'Account Orders',
    '/notifikasi' => 'Notifications',
    '/poin' => 'Loyalty Points',
    '/komplain' => 'Support Complaint',
    '/komplain/ajukan' => 'Support Complaint Create',
    '/komplain/status/TKT-2026-992' => 'Support Return Status',
    '/hubungi-kami' => 'Support Contact',
    '/masuk' => 'Auth Login',
    '/akun/daftar' => 'Auth Register',
    '/admin/login' => 'Admin Login',
];

$passed = 0;
$failed = 0;

echo "========================================================\n";
echo "Testing Ciptaloka Public & Admin Routes\n";
echo "========================================================\n";

foreach ($routes as $uri => $name) {
    $request = Illuminate\Http\Request::create($uri, 'GET');
    try {
        $response = $kernel->handle($request);
        $status = $response->getStatusCode();
        if ($status === 200) {
            echo " [OK 200] {$name} ({$uri})\n";
            $passed++;
        } else {
            echo " [ERR {$status}] {$name} ({$uri})\n";
            $failed++;
        }
        $kernel->terminate($request, $response);
    } catch (\Throwable $e) {
        echo " [EXCEPTION] {$name} ({$uri}): " . $e->getMessage() . "\n";
        $failed++;
    }
}

// Guest redirect check on /admin
$guestAdminReq = Illuminate\Http\Request::create('/admin', 'GET');
$guestAdminRes = $kernel->handle($guestAdminReq);
if ($guestAdminRes->getStatusCode() === 302) {
    echo " [OK 302] Guest /admin redirects to login\n";
    $passed++;
} else {
    echo " [ERR {$guestAdminRes->getStatusCode()}] Guest /admin expected 302\n";
    $failed++;
}
$kernel->terminate($guestAdminReq, $guestAdminRes);

// Super Admin routes check
$superAdmin = App\Models\User::where('email', 'admin@ciptaloka.com')->first();
if ($superAdmin) {
    Illuminate\Support\Facades\Auth::login($superAdmin);
    $adminRoutes = [
        '/admin' => 'Admin Dashboard',
        '/admin/products' => 'Admin Products Index',
        '/admin/products/create' => 'Admin Products Create',
        '/admin/products/1/studio-config' => 'Admin Product Studio Config',
        '/admin/studio-assets' => 'Admin Studio Assets',
        '/admin/device-models' => 'Admin Device Models',
        '/admin/categories' => 'Admin Categories Index',
        '/admin/categories/create' => 'Admin Categories Create',
        '/admin/orders' => 'Admin Orders Index',
        '/admin/orders/1' => 'Admin Order Show',
        '/admin/users' => 'Admin Users Index',
        '/admin/users/1' => 'Admin User Show',
        '/admin/users/1/edit' => 'Admin User Edit',
        '/admin/support' => 'Admin Support Index',
        '/admin/support/1' => 'Admin Support Show',
    ];
    foreach ($adminRoutes as $uri => $name) {
        $req = Illuminate\Http\Request::create($uri, 'GET');
        try {
            $res = $kernel->handle($req);
            $st = $res->getStatusCode();
            if ($st === 200) {
                echo " [OK 200] {$name} ({$uri})\n";
                $passed++;
            } else {
                echo " [ERR {$st}] {$name} ({$uri})\n";
                $failed++;
            }
            $kernel->terminate($req, $res);
        } catch (\Throwable $e) {
            echo " [EXCEPTION] {$name} ({$uri}): " . $e->getMessage() . "\n";
            $failed++;
        }
    }
} else {
    echo " [ERR] Super Admin user not found!\n";
    $failed++;
}

// Staff RBAC checks
$staff = App\Models\User::where('email', 'staff@ciptaloka.com')->first();
if ($staff) {
    Illuminate\Support\Facades\Auth::login($staff);
    $staffChecks = [
        ['/admin', 200, 'Staff Dashboard allowed'],
        ['/admin/orders', 200, 'Staff Orders allowed'],
        ['/admin/products', 200, 'Staff Products list allowed'],
        ['/admin/products/create', 403, 'Staff Products create forbidden'],
        ['/admin/categories/create', 403, 'Staff Categories create forbidden'],
        ['/admin/users/1/edit', 403, 'Staff User role edit forbidden'],
    ];
    foreach ($staffChecks as [$uri, $expected, $label]) {
        $req = Illuminate\Http\Request::create($uri, 'GET');
        $res = $kernel->handle($req);
        $st = $res->getStatusCode();
        if ($st === $expected) {
            echo " [OK {$st}] {$label}\n";
            $passed++;
        } else {
            echo " [ERR {$st}] {$label} (expected {$expected})\n";
            $failed++;
        }
        $kernel->terminate($req, $res);
    }
}

// Customer RBAC check
$customer = App\Models\User::where('email', 'budi@ciptaloka.com')->first();
if ($customer) {
    Illuminate\Support\Facades\Auth::login($customer);
    $req = Illuminate\Http\Request::create('/admin', 'GET');
    $res = $kernel->handle($req);
    $st = $res->getStatusCode();
    if ($st === 403) {
        echo " [OK 403] Customer /admin forbidden\n";
        $passed++;
    } else {
        echo " [ERR {$st}] Customer /admin expected 403\n";
        $failed++;
    }
    $kernel->terminate($req, $res);
}

// Ciptaloka logo branding check (Frontend & Admin)
$brandingChecks = ['/', '/masuk', '/akun/daftar', '/admin/login'];
foreach ($brandingChecks as $uri) {
    $html = $kernel->handle(Illuminate\Http\Request::create($uri, 'GET'))->getContent();
    if (str_contains($html, 'images/ciptaloka-logo.png')) {
        echo " [OK LOGO] {$uri}\n";
        $passed++;
    } else {
        echo " [ERR LOGO] {$uri} missing ciptaloka-logo.png\n";
        $failed++;
    }
}
if ($superAdmin) {
    Illuminate\Support\Facades\Auth::login($superAdmin);
    $adminHtml = $kernel->handle(Illuminate\Http\Request::create('/admin', 'GET'))->getContent();
    if (str_contains($adminHtml, 'images/ciptaloka-logo.png')) {
        echo " [OK LOGO] /admin\n";
        $passed++;
    } else {
        echo " [ERR LOGO] /admin missing ciptaloka-logo.png\n";
        $failed++;
    }
}

echo "========================================================\n";
echo "Results: {$passed} PASSED, {$failed} FAILED\n";
echo "========================================================\n";

exit($failed > 0 ? 1 : 0);
