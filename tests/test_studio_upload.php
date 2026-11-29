<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

function makePng(string $path, int $w, int $h): void
{
    $im = imagecreatetruecolor($w, $h);
    $bg = imagecolorallocate($im, 242, 107, 69);
    imagefill($im, 0, 0, $bg);
    imagepng($im, $path);
}

$smallPng = sys_get_temp_dir() . '/test_small_ciptaloka.png';
$validPng = sys_get_temp_dir() . '/test_valid_ciptaloka.png';
makePng($smallPng, 100, 100);
makePng($validPng, 400, 400);

// 1. GET /studio/tote-bag-canvas?color=Natural&size=L
$getStudio = Illuminate\Http\Request::create('/studio/tote-bag-canvas?color=Natural&size=L', 'GET');
$studioRes = $kernel->handle($getStudio);
echo "GET Studio Tote: " . $studioRes->getStatusCode() . PHP_EOL;
$cookies = [];
foreach ($studioRes->headers->getCookies() as $cookie) {
    $cookies[$cookie->getName()] = $cookie->getValue();
}
preg_match('/name="_token"\s+value="([^"]+)"/', $studioRes->getContent(), $tokenMatch);
$token = $tokenMatch[1] ?? '';
$kernel->terminate($getStudio, $studioRes);

// 2. Undersized upload (100x100 < 300x300) should fail validation (302 back to studio)
$smallFile = new Illuminate\Http\UploadedFile($smallPng, 'small.png', 'image/png', null, true);
$badReq = Illuminate\Http\Request::create('/studio/simpan', 'POST', [
    '_token' => $token,
    'product' => 'tote-bag-canvas',
    'selected_color' => 'Natural',
], $cookies, ['uploaded_image' => $smallFile]);
$badRes = $kernel->handle($badReq);
$badLoc = $badRes->headers->get('Location') ?? '';
echo "Undersized Upload Rejected: " . ($badRes->getStatusCode() === 302 && ! str_contains($badLoc, 'pratinjau') ? 'YES' : 'NO') . PHP_EOL;
$kernel->terminate($badReq, $badRes);

// 3. Valid upload (400x400) + StudioAsset + Casing HP DeviceModel -> preview & cart_items snapshot
$asset = App\Models\StudioAsset::active()->first();
$device = App\Models\DeviceModel::active()->first();
$validFile = new Illuminate\Http\UploadedFile($validPng, 'valid_hires.png', 'image/png', null, true);

$postReq = Illuminate\Http\Request::create('/studio/simpan', 'POST', [
    '_token' => $token,
    'product' => 'casing-armor',
    'device_model_id' => $device->id,
    'selected_color' => 'Hitam',
    'custom_text' => 'CUSTOM CASE TEST',
    'text_color' => '#F26B45',
    'font_family' => 'Impact',
    'studio_asset_id' => $asset?->id,
    'pos_x' => 50,
    'pos_y' => 45,
    'rotation' => 45,
    'scale' => 1.2,
    'customization_notes' => 'Cetak glossy pinggir rapi',
    'preview_data_url' => 'data:image/png;base64,' . base64_encode(file_get_contents($validPng)),
], $cookies, ['uploaded_image' => $validFile]);

$postRes = $kernel->handle($postReq);
$location = $postRes->headers->get('Location') ?? '';
echo "POST Studio Casing Save: " . $postRes->getStatusCode() . " -> {$location}" . PHP_EOL;
$kernel->terminate($postReq, $postRes);

// 3b. Direct Simpan ke Keranjang (submit_action=cart) without uploaded image -> redirects straight to /keranjang
$cartSaveReq = Illuminate\Http\Request::create('/studio/simpan', 'POST', [
    '_token' => $token,
    'product' => 'tote-bag-canvas',
    'selected_color' => 'Natural',
    'selected_size' => 'L',
    'custom_text' => 'HALO CIPTA',
    'text_color' => '#f26b45',
    'font_family' => 'Inter',
    'pos_x' => 50,
    'pos_y' => 50,
    'rotation' => 0,
    'scale' => 1,
    'crop_ratio' => 'free',
    'submit_action' => 'cart',
    'preview_data_url' => '',
], $cookies);
$cartSaveRes = $kernel->handle($cartSaveReq);
$cartSaveLoc = $cartSaveRes->headers->get('Location') ?? '';
echo "Direct Save to Cart (submit_action=cart): " . ($cartSaveRes->getStatusCode() === 302 && str_contains($cartSaveLoc, '/keranjang') ? 'YES' : 'NO (' . $cartSaveRes->getStatusCode() . ' -> ' . $cartSaveLoc . ')') . PHP_EOL;
$kernel->terminate($cartSaveReq, $cartSaveRes);
$directCartItem = App\Models\CartItem::latest('id')->first();
if ($directCartItem && ($directCartItem->design_snapshot['custom_text'] ?? null) === 'HALO CIPTA') {
    $directCartItem->design?->delete();
    $directCartItem->delete();
}

$cartItem = App\Models\CartItem::latest('id')->first();
echo "CartItem Snapshot Created: " . ($cartItem ? 'YES' : 'NO') . PHP_EOL;
echo "Raw Path in user-designs/raw/: " . (str_starts_with((string) $cartItem?->raw_file_path, 'user-designs/raw/') ? 'YES' : 'NO') . PHP_EOL;
echo "Preview Path in user-designs/previews/: " . (str_starts_with((string) $cartItem?->preview_image_path, 'user-designs/previews/') ? 'YES' : 'NO') . PHP_EOL;
echo "Device Snapshot Saved: " . (($cartItem?->product_snapshot['device_model'] ?? null) === $device->model_name ? 'YES' : 'NO') . PHP_EOL;

// 4. Verify /keranjang renders the cart_item design & device model
if ($location) {
    parse_str(parse_url($location, PHP_URL_QUERY) ?? '', $q);
    $cartReq = Illuminate\Http\Request::create('/keranjang?design=' . ($q['design'] ?? ''), 'GET', [], $cookies);
    $cartRes = $kernel->handle($cartReq);
    $cartHtml = $cartRes->getContent();
    echo "GET /keranjang: " . $cartRes->getStatusCode() . PHP_EOL;
    echo "Cart shows phone-case mockup: " . (str_contains($cartHtml, 'data-cart-preview="phone-case"') ? 'YES' : 'NO') . PHP_EOL;
    echo "Cart shows device model: " . (str_contains($cartHtml, $device->model_name) ? 'YES' : 'NO') . PHP_EOL;
    echo "Cart shows uploaded image: " . (str_contains($cartHtml, 'data-cart-design-image') ? 'YES' : 'NO') . PHP_EOL;
    $kernel->terminate($cartReq, $cartRes);
}

// 5. Verify Checkout -> OrderItem Snapshot -> Admin Download Raw & Preview
$checkoutReq = Illuminate\Http\Request::create('/checkout/proses', 'POST', [
    '_token' => $token,
], $cookies);
$checkoutRes = $kernel->handle($checkoutReq);
$checkoutLoc = $checkoutRes->headers->get('Location') ?? '';
echo "POST /checkout/proses: " . $checkoutRes->getStatusCode() . " -> {$checkoutLoc}" . PHP_EOL;
$kernel->terminate($checkoutReq, $checkoutRes);

parse_str(parse_url($checkoutLoc, PHP_URL_QUERY) ?? '', $orderQuery);
$createdOrder = App\Models\Order::where('order_number', $orderQuery['order'] ?? '')->with('items')->first();
$createdOrderItem = $createdOrder?->items->first();
echo "OrderItem Snapshot Created: " . ($createdOrderItem && ($createdOrderItem->product_snapshot['device_model'] ?? null) === $device->model_name ? 'YES' : 'NO') . PHP_EOL;

if ($createdOrder && $createdOrderItem) {
    $admin = App\Models\User::where('email', 'admin@ciptaloka.com')->first();
    Illuminate\Support\Facades\Auth::login($admin);
    $dlRaw = $kernel->handle(Illuminate\Http\Request::create("/admin/orders/{$createdOrder->id}/items/{$createdOrderItem->id}/download/raw", 'GET'));
    $dlPrev = $kernel->handle(Illuminate\Http\Request::create("/admin/orders/{$createdOrder->id}/items/{$createdOrderItem->id}/download/preview", 'GET'));
    echo "Admin Download Raw File: " . ($dlRaw->getStatusCode() === 200 ? 'YES' : 'NO (' . $dlRaw->getStatusCode() . ')') . PHP_EOL;
    echo "Admin Download Preview File: " . ($dlPrev->getStatusCode() === 200 ? 'YES' : 'NO (' . $dlPrev->getStatusCode() . ')') . PHP_EOL;
}

// Cleanup test files and test records
if ($createdOrder) {
    $createdOrder->statusLogs()->delete();
    foreach ($createdOrder->items as $oi) {
        if ($oi->raw_file_path) {
            Illuminate\Support\Facades\Storage::disk('public')->delete($oi->raw_file_path);
        }
        if ($oi->preview_image_path) {
            Illuminate\Support\Facades\Storage::disk('public')->delete($oi->preview_image_path);
        }
        $oi->design?->delete();
        $oi->delete();
    }
    $createdOrder->delete();
}
if ($cartItem && $cartItem->exists) {
    if ($cartItem->raw_file_path) {
        Illuminate\Support\Facades\Storage::disk('public')->delete($cartItem->raw_file_path);
    }
    if ($cartItem->preview_image_path) {
        Illuminate\Support\Facades\Storage::disk('public')->delete($cartItem->preview_image_path);
    }
    $cartItem->design?->delete();
    $cart = $cartItem->cart;
    $cartItem->delete();
    if ($cart && $cart->items()->count() === 0) {
        $cart->delete();
    }
}
@unlink($smallPng);
@unlink($validPng);
