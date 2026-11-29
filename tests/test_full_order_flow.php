<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

function makeTestPng(string $path, int $w = 400, int $h = 400): void
{
    $im = imagecreatetruecolor($w, $h);
    $bg = imagecolorallocate($im, 0, 136, 194);
    imagefill($im, 0, 0, $bg);
    imagepng($im, $path);
}

$designPng = sys_get_temp_dir() . '/e2e_design.png';
$proofPng = sys_get_temp_dir() . '/e2e_proof.png';
makeTestPng($designPng, 400, 400);
makeTestPng($proofPng, 400, 400);

// Get initial CSRF & session cookie
$initRes = $kernel->handle(Illuminate\Http\Request::create('/studio/kaos-redmango', 'GET'));
$cookies = [];
foreach ($initRes->headers->getCookies() as $c) {
    $cookies[$c->getName()] = $c->getValue();
}
preg_match('/name="_token"\s+value="([^"]+)"/', $initRes->getContent(), $tm);
$token = $tm[1] ?? '';

// 1. Save custom design to cart
$designUpload = new Illuminate\Http\UploadedFile($designPng, 'art.png', 'image/png', null, true);
$saveRes = $kernel->handle(Illuminate\Http\Request::create('/studio/simpan', 'POST', [
    '_token' => $token,
    'product' => 'kaos-redmango',
    'selected_color' => 'Putih',
    'selected_size' => 'L',
    'custom_text' => 'E2E ORDER TEST',
    'submit_action' => 'cart',
    'preview_data_url' => 'data:image/png;base64,' . base64_encode(file_get_contents($designPng)),
], $cookies, ['uploaded_image' => $designUpload]));
foreach ($saveRes->headers->getCookies() as $c) {
    $cookies[$c->getName()] = $c->getValue();
}
echo "1. Studio Save to Cart: " . ($saveRes->getStatusCode() === 302 ? 'PASS' : 'FAIL') . PHP_EOL;

// 2. Apply coupon CIPTAHEMAT
$couponRes = $kernel->handle(Illuminate\Http\Request::create('/keranjang/kupon', 'POST', [
    '_token' => $token,
    'coupon_code' => 'CIPTAHEMAT',
], $cookies));
echo "2. Apply Coupon: " . ($couponRes->getStatusCode() === 302 ? 'PASS' : 'FAIL') . PHP_EOL;

// 3. Create new address in database
$addrRes = $kernel->handle(Illuminate\Http\Request::create('/checkout/alamat/tambah', 'POST', [
    '_token' => $token,
    'label' => 'Alamat Uji E2E',
    'recipient_name' => 'Siti Aminah E2E',
    'phone' => '+62 812-0000-9999',
    'full_address' => 'Jl. Merdeka Barat No. 99',
    'city' => 'Kota Surabaya',
    'postal_code' => '60271',
    'is_primary' => 0,
], $cookies));
$newAddress = App\Models\Address::where('recipient_name', 'Siti Aminah E2E')->latest('id')->first();
echo "3. Address Saved to DB Columns: " . ($newAddress && $newAddress->city === 'Kota Surabaya' ? 'PASS' : 'FAIL') . PHP_EOL;

$kernel->handle(Illuminate\Http\Request::create('/checkout/alamat/pilih', 'POST', [
    '_token' => $token,
    'address_id' => $newAddress->id,
], $cookies));

// 4. Select shipping
$shipRes = $kernel->handle(Illuminate\Http\Request::create('/checkout/pengiriman', 'POST', [
    '_token' => $token,
    'courier' => 'SiCepat',
    'insurance_included' => 1,
    'delivery_note' => 'Titip satpam',
], $cookies));
echo "4. Select Shipping: " . ($shipRes->getStatusCode() === 302 ? 'PASS' : 'FAIL') . PHP_EOL;

// 5. Select payment method
$paySelRes = $kernel->handle(Illuminate\Http\Request::create('/checkout/pembayaran', 'POST', [
    '_token' => $token,
    'payment_method' => 'qris',
    'use_points' => 0,
], $cookies));
echo "5. Select Payment: " . ($paySelRes->getStatusCode() === 302 ? 'PASS' : 'FAIL') . PHP_EOL;

// 6. Place order
$orderRes = $kernel->handle(Illuminate\Http\Request::create('/checkout/proses', 'POST', [
    '_token' => $token,
], $cookies));
$orderLoc = $orderRes->headers->get('Location') ?? '';
parse_str(parse_url($orderLoc, PHP_URL_QUERY) ?? '', $oq);
$order = App\Models\Order::where('order_number', $oq['order'] ?? '')->with('items')->first();
echo "6. Order Saved with Address Columns: " . (
    $order
    && $order->shipping_recipient_name === 'Siti Aminah E2E'
    && $order->shipping_city === 'Kota Surabaya'
    && $order->shipping_postal_code === '60271'
    && $order->payment_status === 'pending'
    ? 'PASS' : 'FAIL'
) . PHP_EOL;

// 7. Customer uploads payment proof image (while still guest session matching CSRF cookie)
$proofUpload = new Illuminate\Http\UploadedFile($proofPng, 'bukti_tf.png', 'image/png', null, true);
$proofRes = $kernel->handle(Illuminate\Http\Request::create("/pembayaran/{$order->order_number}/upload-bukti", 'POST', [
    '_token' => $token,
    'payment_sender_bank' => 'BCA',
    'payment_sender_name' => 'Siti Aminah',
    'payment_transfer_amount' => $order->total_amount,
], $cookies, ['payment_proof' => $proofUpload]));
foreach ($proofRes->headers->getCookies() as $c) {
    $cookies[$c->getName()] = $c->getValue();
}
$order->refresh();
echo "7. Payment Proof Image Uploaded & Waiting Admin (HTTP {$proofRes->getStatusCode()}): " . (
    $order->payment_status === 'waiting_verification'
    && $order->payment_proof_path
    && Illuminate\Support\Facades\Storage::disk('public')->exists($order->payment_proof_path)
    ? 'PASS' : 'FAIL'
) . PHP_EOL;

// 8. Admin login via real admin session, CANNOT ship before verifying payment
$admin = App\Models\User::where('email', 'admin@ciptaloka.com')->first();
Illuminate\Support\Facades\Auth::login($admin);

$blockedShipRes = $kernel->handle(Illuminate\Http\Request::create("/admin/orders/{$order->id}/status", 'PATCH', [
    '_token' => $token,
    'status' => 'shipped',
    'tracking_number' => 'PREMATURE-RESI',
], $cookies));
$order->refresh();
echo "8. Shipping Blocked Before Payment Verification: " . ($order->status === 'pending_payment' ? 'PASS' : 'FAIL') . PHP_EOL;

// 9. Admin verifies payment
$verifyRes = $kernel->handle(Illuminate\Http\Request::create("/admin/orders/{$order->id}/verify-payment", 'POST', [
    '_token' => $token,
    'decision' => 'approve',
], $cookies));
$order->refresh();
echo "9. Admin Verified Payment (HTTP {$verifyRes->getStatusCode()}) -> Status in_production: " . ($order->payment_status === 'paid' && $order->status === 'in_production' ? 'PASS' : 'FAIL') . PHP_EOL;

// 10. Admin can now ship clothes with tracking number
$shipOrderRes = $kernel->handle(Illuminate\Http\Request::create("/admin/orders/{$order->id}/status", 'PATCH', [
    '_token' => $token,
    'status' => 'shipped',
    'courier' => 'SiCepat',
    'tracking_number' => 'SCP-99887766',
], $cookies));
$order->refresh();
echo "10. Admin Shipped After Verification (HTTP {$shipOrderRes->getStatusCode()}, Tracking Saved): " . ($order->status === 'shipped' && $order->tracking_number === 'SCP-99887766' ? 'PASS' : 'FAIL') . PHP_EOL;

// 11. Customer tracking page reflects DB tracking number & shipping address
$trackHtml = $kernel->handle(Illuminate\Http\Request::create("/pesanan/{$order->order_number}/lacak", 'GET'))->getContent();
echo "11. Customer Tracking Shows Resi & City: " . (str_contains($trackHtml, 'SCP-99887766') && str_contains($trackHtml, 'Kota Surabaya') ? 'PASS' : 'FAIL') . PHP_EOL;

// 12. Admin Order Show reflects proof + address
$adminOrderHtml = $kernel->handle(Illuminate\Http\Request::create("/admin/orders/{$order->id}", 'GET'))->getContent();
echo "12. Admin Order Detail Shows Proof & Address: " . (str_contains($adminOrderHtml, 'Siti Aminah E2E') && str_contains($adminOrderHtml, 'payments/proofs/') ? 'PASS' : 'FAIL') . PHP_EOL;

// Cleanup test files and test records
if ($order) {
    if ($order->payment_proof_path) {
        Illuminate\Support\Facades\Storage::disk('public')->delete($order->payment_proof_path);
    }
    $order->statusLogs()->delete();
    foreach ($order->items as $oi) {
        if ($oi->raw_file_path) {
            Illuminate\Support\Facades\Storage::disk('public')->delete($oi->raw_file_path);
        }
        if ($oi->preview_image_path) {
            Illuminate\Support\Facades\Storage::disk('public')->delete($oi->preview_image_path);
        }
        $oi->design?->delete();
        $oi->delete();
    }
    $order->delete();
}
$newAddress?->delete();
@unlink($designPng);
@unlink($proofPng);
