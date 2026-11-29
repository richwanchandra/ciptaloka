<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Generates photorealistic, color-customizable SVG mockups.
 *
 * Technique: product body is rendered pure white (#FFFFFF). When the SVG is
 * displayed with CSS mix-blend-mode:multiply over a colored background div,
 * white → the chosen color while all shadows, wrinkles, and highlights
 * multiply correctly — exactly how professional mockup tools (Printify, etc.) work.
 *
 * The SVG itself contains:
 *  - A white product shape (the "colorizable" layer)
 *  - Multiply/screen gradients for 3D shading (edge darkness, top highlight)
 *  - Fabric-noise filter for tactile texture
 *  - Structural details: collar, seams, buttons, etc.
 */
class MockupSvgService
{
    public const TYPES = ['shirt', 'hoodie', 'mug', 'tote', 'phone-case', 'tumbler', 'photo-print'];

    public function generateForProduct(Product $product, bool $force = false): int
    {
        $product->loadMissing('variants');

        if ($product->variants->isEmpty()) {
            return 0;
        }

        $mockupType = $this->resolveMockupType($product);
        $generated  = 0;

        foreach ($product->variants->groupBy('color_name') as $colorName => $variants) {
            /** @var ProductVariant $first */
            $first        = $variants->first();
            $relativePath = $this->relativePath($product, $colorName);
            $absolutePath = public_path($relativePath);

            if ($force || ! File::exists($absolutePath)) {
                File::ensureDirectoryExists(dirname($absolutePath));
                File::put($absolutePath, $this->render($mockupType, $first->color_hex ?: '#FFFFFF'));
            }

            ProductVariant::whereIn('id', $variants->pluck('id'))
                ->update(['mockup_image_path' => $relativePath]);

            $generated++;
        }

        return $generated;
    }

    public function relativePath(Product $product, string $colorName): string
    {
        return 'images/mockups/' . $product->slug . '/' . (Str::slug($colorName) ?: 'warna') . '.svg';
    }

    public function resolveMockupType(Product $product): string
    {
        if (in_array($product->mockup_type, self::TYPES, true)) {
            return $product->mockup_type;
        }

        $slug = Str::lower($product->slug);

        return match (true) {
            str_contains($slug, 'mug')                                    => 'mug',
            str_contains($slug, 'tote')                                   => 'tote',
            str_contains($slug, 'hoodie')                                 => 'hoodie',
            str_contains($slug, 'casing') || str_contains($slug, 'case') => 'phone-case',
            str_contains($slug, 'tumbler')                                => 'tumbler',
            str_contains($slug, 'foto') || str_contains($slug, 'photo')   => 'photo-print',
            default                                                        => 'shirt',
        };
    }

    public function render(string $mockupType, string $colorHex): string
    {
        $color = preg_match('/^#[0-9A-Fa-f]{6}$/', $colorHex) ? strtoupper($colorHex) : '#FFFFFF';

        $svg = match ($mockupType) {
            'hoodie'      => $this->hoodieSvg($color),
            'mug'         => $this->mugSvg($color),
            'tote'        => $this->toteSvg($color),
            'phone-case'  => $this->phoneCaseSvg($color),
            'tumbler'     => $this->tumblerSvg($color),
            'photo-print' => $this->photoPrintSvg($color),
            default        => $this->shirtSvg($color),
        };

        return '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL . $svg;
    }

    // ─────────────────────────────────────────────────────────────────────────
    //  SHIRT  — photorealistic flat-lay with 3D collar, sleeve crease, shadow
    // ─────────────────────────────────────────────────────────────────────────
    private function shirtSvg(string $color): string
    {
        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 500 560" width="800" height="896" preserveAspectRatio="xMidYMid meet" role="img">
  <title>Mockup Kaos</title>
  <defs>
    <!-- Fabric noise texture -->
    <filter id="fabric" x="0%" y="0%" width="100%" height="100%">
      <feTurbulence type="fractalNoise" baseFrequency="0.65 0.65" numOctaves="4" seed="2" result="noise"/>
      <feColorMatrix type="saturate" values="0" in="noise" result="grayNoise"/>
      <feBlend in="SourceGraphic" in2="grayNoise" mode="soft-light" result="textured"/>
    </filter>
    <!-- Drop shadow -->
    <filter id="shadow" x="-10%" y="-5%" width="120%" height="120%">
      <feDropShadow dx="0" dy="8" stdDeviation="12" flood-color="#000000" flood-opacity="0.22"/>
    </filter>
    <!-- Left-to-right 3D shading: dark left edge, bright highlight center-left, dark right -->
    <linearGradient id="shadeH" x1="0" y1="0" x2="1" y2="0">
      <stop offset="0%"   stop-color="#000000" stop-opacity="0.26"/>
      <stop offset="12%"  stop-color="#000000" stop-opacity="0.08"/>
      <stop offset="30%"  stop-color="#ffffff" stop-opacity="0.18"/>
      <stop offset="52%"  stop-color="#000000" stop-opacity="0.00"/>
      <stop offset="78%"  stop-color="#000000" stop-opacity="0.07"/>
      <stop offset="100%" stop-color="#000000" stop-opacity="0.30"/>
    </linearGradient>
    <!-- Top-to-bottom body shading -->
    <linearGradient id="shadeV" x1="0" y1="0" x2="0" y2="1">
      <stop offset="0%"   stop-color="#ffffff" stop-opacity="0.08"/>
      <stop offset="40%"  stop-color="#000000" stop-opacity="0.00"/>
      <stop offset="100%" stop-color="#000000" stop-opacity="0.18"/>
    </linearGradient>
    <!-- Sleeve crease gradients -->
    <linearGradient id="sleeveL" x1="1" y1="0" x2="0" y2="1">
      <stop offset="0%"   stop-color="#000000" stop-opacity="0.18"/>
      <stop offset="50%"  stop-color="#ffffff" stop-opacity="0.12"/>
      <stop offset="100%" stop-color="#000000" stop-opacity="0.22"/>
    </linearGradient>
    <linearGradient id="sleeveR" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%"   stop-color="#000000" stop-opacity="0.18"/>
      <stop offset="50%"  stop-color="#ffffff" stop-opacity="0.12"/>
      <stop offset="100%" stop-color="#000000" stop-opacity="0.22"/>
    </linearGradient>
  </defs>

  <!-- Drop shadow layer -->
  <g filter="url(#shadow)">
    <!-- Main shirt body -->
    <path fill="{$color}"
          d="M177 68
             C163 72 128 78 72 118
             L44 162 L46 192 L102 160 L102 468
             Q102 482 118 482 L382 482
             Q398 482 398 468 L398 160 L454 192 L456 162 L428 118
             C372 78 337 72 323 68
             C313 110 282 128 250 128
             C218 128 187 110 177 68 Z"/>
  </g>

  <!-- Fabric texture overlay (multiply blend) -->
  <path fill="#888888" fill-opacity="0.04" filter="url(#fabric)"
        d="M177 68 C163 72 128 78 72 118 L44 162 L46 192 L102 160 L102 468 Q102 482 118 482 L382 482 Q398 482 398 468 L398 160 L454 192 L456 162 L428 118 C372 78 337 72 323 68 C313 110 282 128 250 128 C218 128 187 110 177 68 Z"/>

  <!-- Horizontal shading (3D form) -->
  <path fill="url(#shadeH)"
        d="M177 68 C163 72 128 78 72 118 L44 162 L46 192 L102 160 L102 468 Q102 482 118 482 L382 482 Q398 482 398 468 L398 160 L454 192 L456 162 L428 118 C372 78 337 72 323 68 C313 110 282 128 250 128 C218 128 187 110 177 68 Z"/>

  <!-- Vertical shading -->
  <path fill="url(#shadeV)"
        d="M177 68 C163 72 128 78 72 118 L44 162 L46 192 L102 160 L102 468 Q102 482 118 482 L382 482 Q398 482 398 468 L398 160 L454 192 L456 162 L428 118 C372 78 337 72 323 68 C313 110 282 128 250 128 C218 128 187 110 177 68 Z"/>

  <!-- Left sleeve crease shading -->
  <path fill="url(#sleeveL)" opacity="0.7"
        d="M177 68 L128 78 L72 118 L44 162 L46 192 L102 160 L102 200 L180 160 L177 68 Z"/>

  <!-- Right sleeve crease shading -->
  <path fill="url(#sleeveR)" opacity="0.7"
        d="M323 68 L372 78 L428 118 L456 162 L454 192 L398 160 L398 200 L320 160 L323 68 Z"/>

  <!-- Collar — rib-knit U-neck -->
  <path fill="{$color}" stroke="#00000030" stroke-width="1.5"
        d="M177 68 C187 110 218 128 250 128 C282 128 313 110 323 68
           C313 72 302 82 290 88 C276 96 262 100 250 100
           C238 100 224 96 210 88 C198 82 187 72 177 68 Z"/>
  <!-- Collar inner edge highlight -->
  <path fill="none" stroke="#ffffff" stroke-opacity="0.35" stroke-width="1.5"
        d="M182 72 C192 106 220 122 250 122 C280 122 308 106 318 72"/>
  <!-- Collar shadow -->
  <path fill="#000000" fill-opacity="0.08"
        d="M177 68 C187 100 220 118 250 118 C280 118 313 100 323 68
           C315 76 304 86 290 92 C275 100 263 104 250 104
           C237 104 225 100 210 92 C196 86 185 76 177 68 Z"/>

  <!-- Center seam (front placket ghost line) -->
  <line x1="250" y1="128" x2="250" y2="440" stroke="#ffffff" stroke-opacity="0.14" stroke-width="2" stroke-dasharray="4,8"/>

  <!-- Hem bottom stitch -->
  <path fill="none" stroke="#ffffff" stroke-opacity="0.22" stroke-width="1.5"
        d="M110 472 L390 472"/>
  <path fill="none" stroke="#000000" stroke-opacity="0.06" stroke-width="1"
        d="M110 476 L390 476"/>

  <!-- Left sleeve bottom hem -->
  <path fill="none" stroke="#ffffff" stroke-opacity="0.20" stroke-width="1.5"
        d="M46 185 L100 162"/>

  <!-- Right sleeve bottom hem -->
  <path fill="none" stroke="#ffffff" stroke-opacity="0.20" stroke-width="1.5"
        d="M400 162 L454 185"/>

  <!-- Side seam left subtle line -->
  <line x1="102" y1="165" x2="102" y2="470" stroke="#000000" stroke-opacity="0.09" stroke-width="1.5"/>
  <!-- Side seam right -->
  <line x1="398" y1="165" x2="398" y2="470" stroke="#000000" stroke-opacity="0.09" stroke-width="1.5"/>

  <!-- Shoulder highlight arc -->
  <path fill="none" stroke="#ffffff" stroke-opacity="0.28" stroke-width="3"
        d="M180 72 C190 108 220 124 250 124 C280 124 310 108 320 72"/>
</svg>
SVG;
    }

    // ─────────────────────────────────────────────────────────────────────────
    //  HOODIE — pullover with kangaroo pocket, drawstrings, ribbed cuffs
    // ─────────────────────────────────────────────────────────────────────────
    private function hoodieSvg(string $color): string
    {
        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 500 580" width="800" height="928" preserveAspectRatio="xMidYMid meet" role="img">
  <title>Mockup Hoodie</title>
  <defs>
    <filter id="fabric" x="0%" y="0%" width="100%" height="100%">
      <feTurbulence type="fractalNoise" baseFrequency="0.60 0.60" numOctaves="4" seed="5" result="noise"/>
      <feColorMatrix type="saturate" values="0" in="noise" result="g"/>
      <feBlend in="SourceGraphic" in2="g" mode="soft-light"/>
    </filter>
    <filter id="shadow">
      <feDropShadow dx="0" dy="10" stdDeviation="14" flood-color="#000" flood-opacity="0.24"/>
    </filter>
    <linearGradient id="hShade" x1="0" y1="0" x2="1" y2="0">
      <stop offset="0%"   stop-color="#000" stop-opacity="0.28"/>
      <stop offset="14%"  stop-color="#000" stop-opacity="0.07"/>
      <stop offset="32%"  stop-color="#fff" stop-opacity="0.16"/>
      <stop offset="55%"  stop-color="#000" stop-opacity="0.00"/>
      <stop offset="82%"  stop-color="#000" stop-opacity="0.08"/>
      <stop offset="100%" stop-color="#000" stop-opacity="0.32"/>
    </linearGradient>
    <linearGradient id="vShade" x1="0" y1="0" x2="0" y2="1">
      <stop offset="0%"   stop-color="#fff" stop-opacity="0.10"/>
      <stop offset="45%"  stop-color="#000" stop-opacity="0.00"/>
      <stop offset="100%" stop-color="#000" stop-opacity="0.20"/>
    </linearGradient>
    <linearGradient id="hoodGrad" x1="0" y1="1" x2="0" y2="0">
      <stop offset="0%"   stop-color="#000" stop-opacity="0.14"/>
      <stop offset="60%"  stop-color="#fff" stop-opacity="0.08"/>
      <stop offset="100%" stop-color="#000" stop-opacity="0.08"/>
    </linearGradient>
  </defs>

  <g filter="url(#shadow)">
    <!-- Body -->
    <path fill="{$color}"
          d="M176 110
             C160 70 100 56 62 86
             L46 110 L38 160 L52 196 L108 168 L108 480
             Q108 494 124 494 L376 494
             Q392 494 392 480 L392 168 L448 196 L462 160 L454 110 L438 86
             C400 56 340 70 324 110
             C316 148 288 162 250 162
             C212 162 184 148 176 110 Z"/>
  </g>

  <!-- Fabric texture -->
  <path fill="#777" fill-opacity="0.04" filter="url(#fabric)"
        d="M176 110 C160 70 100 56 62 86 L46 110 L38 160 L52 196 L108 168 L108 480 Q108 494 124 494 L376 494 Q392 494 392 480 L392 168 L448 196 L462 160 L454 110 L438 86 C400 56 340 70 324 110 C316 148 288 162 250 162 C212 162 184 148 176 110 Z"/>

  <!-- 3D form shading -->
  <path fill="url(#hShade)"
        d="M176 110 C160 70 100 56 62 86 L46 110 L38 160 L52 196 L108 168 L108 480 Q108 494 124 494 L376 494 Q392 494 392 480 L392 168 L448 196 L462 160 L454 110 L438 86 C400 56 340 70 324 110 C316 148 288 162 250 162 C212 162 184 148 176 110 Z"/>
  <path fill="url(#vShade)"
        d="M176 110 C160 70 100 56 62 86 L46 110 L38 160 L52 196 L108 168 L108 480 Q108 494 124 494 L376 494 Q392 494 392 480 L392 168 L448 196 L462 160 L454 110 L438 86 C400 56 340 70 324 110 C316 148 288 162 250 162 C212 162 184 148 176 110 Z"/>

  <!-- Hood rim -->
  <path fill="{$color}" stroke="#00000020" stroke-width="2"
        d="M176 110 C184 148 212 162 250 162 C288 162 316 148 324 110
           C310 60 290 44 250 44 C210 44 190 60 176 110 Z"/>
  <path fill="url(#hoodGrad)"
        d="M176 110 C184 148 212 162 250 162 C288 162 316 148 324 110
           C310 60 290 44 250 44 C210 44 190 60 176 110 Z"/>
  <!-- Hood inner shadow -->
  <path fill="#000000" fill-opacity="0.14"
        d="M190 115 C196 145 220 158 250 158 C280 158 304 145 310 115
           C304 76 280 58 250 58 C220 58 196 76 190 115 Z"/>
  <!-- Hood highlight -->
  <path fill="none" stroke="#ffffff" stroke-opacity="0.26" stroke-width="2.5"
        d="M182 108 C190 142 218 156 250 156 C282 156 310 142 318 108"/>

  <!-- Drawstring left -->
  <line x1="228" y1="162" x2="208" y2="310" stroke="#000000" stroke-opacity="0.22" stroke-width="3" stroke-linecap="round"/>
  <line x1="228" y1="162" x2="208" y2="310" stroke="#ffffff" stroke-opacity="0.14" stroke-width="1.5" stroke-linecap="round"/>
  <!-- Drawstring tip left -->
  <ellipse cx="206" cy="316" rx="5" ry="7" fill="#2a2a2a"/>
  <!-- Drawstring right -->
  <line x1="272" y1="162" x2="292" y2="310" stroke="#000000" stroke-opacity="0.22" stroke-width="3" stroke-linecap="round"/>
  <line x1="272" y1="162" x2="292" y2="310" stroke="#ffffff" stroke-opacity="0.14" stroke-width="1.5" stroke-linecap="round"/>
  <ellipse cx="294" cy="316" rx="5" ry="7" fill="#2a2a2a"/>

  <!-- Kangaroo pocket -->
  <path fill="#000000" fill-opacity="0.07" stroke="#000000" stroke-opacity="0.10" stroke-width="1.5"
        d="M168 348 Q250 338 332 348 L326 440 Q250 450 174 440 Z"/>
  <!-- Pocket seam highlight -->
  <path fill="none" stroke="#ffffff" stroke-opacity="0.18" stroke-width="1"
        d="M172 350 Q250 340 328 350"/>

  <!-- Ribbed bottom hem -->
  <path fill="#000000" fill-opacity="0.10" stroke="#000000" stroke-opacity="0.06" stroke-width="1"
        d="M108 472 Q250 488 392 472 L392 494 Q250 510 108 494 Z"/>
  <!-- Hem rib lines -->
  <path fill="none" stroke="#ffffff" stroke-opacity="0.16" stroke-width="1"
        d="M110 478 Q250 494 390 478 M110 484 Q250 500 390 484 M110 490 Q250 506 390 490"/>

  <!-- Left cuff -->
  <path fill="#000000" fill-opacity="0.10"
        d="M38 158 L52 196 L72 190 L60 148 Z"/>
  <!-- Right cuff -->
  <path fill="#000000" fill-opacity="0.10"
        d="M462 158 L448 196 L428 190 L440 148 Z"/>

  <!-- Side seams -->
  <line x1="108" y1="172" x2="108" y2="480" stroke="#000000" stroke-opacity="0.09" stroke-width="1.5"/>
  <line x1="392" y1="172" x2="392" y2="480" stroke="#000000" stroke-opacity="0.09" stroke-width="1.5"/>
</svg>
SVG;
    }

    // ─────────────────────────────────────────────────────────────────────────
    //  MUG — ceramic mug with handle, rim, coffee surface, shadow
    // ─────────────────────────────────────────────────────────────────────────
    private function mugSvg(string $color): string
    {
        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 500 500" width="800" height="800" preserveAspectRatio="xMidYMid meet" role="img">
  <title>Mockup Mug</title>
  <defs>
    <filter id="shadow">
      <feDropShadow dx="0" dy="12" stdDeviation="16" flood-color="#000" flood-opacity="0.26"/>
    </filter>
    <!-- Mug body: cylindrical shading left-to-right -->
    <linearGradient id="mugCyl" x1="0" y1="0" x2="1" y2="0">
      <stop offset="0%"   stop-color="#000" stop-opacity="0.32"/>
      <stop offset="12%"  stop-color="#fff" stop-opacity="0.22"/>
      <stop offset="30%"  stop-color="#fff" stop-opacity="0.08"/>
      <stop offset="68%"  stop-color="#000" stop-opacity="0.00"/>
      <stop offset="88%"  stop-color="#000" stop-opacity="0.14"/>
      <stop offset="100%" stop-color="#000" stop-opacity="0.36"/>
    </linearGradient>
    <!-- Top-to-bottom taper shading -->
    <linearGradient id="mugV" x1="0" y1="0" x2="0" y2="1">
      <stop offset="0%"   stop-color="#fff" stop-opacity="0.06"/>
      <stop offset="100%" stop-color="#000" stop-opacity="0.16"/>
    </linearGradient>
    <!-- Handle gradient -->
    <linearGradient id="handleGrad" x1="0" y1="0" x2="1" y2="0">
      <stop offset="0%"   stop-color="#fff" stop-opacity="0.18"/>
      <stop offset="50%"  stop-color="#000" stop-opacity="0.08"/>
      <stop offset="100%" stop-color="#000" stop-opacity="0.26"/>
    </linearGradient>
    <!-- Rim ellipse shading -->
    <radialGradient id="rimGrad" cx="50%" cy="50%" r="50%">
      <stop offset="0%"   stop-color="#000" stop-opacity="0.44"/>
      <stop offset="60%"  stop-color="#000" stop-opacity="0.26"/>
      <stop offset="100%" stop-color="#000" stop-opacity="0.08"/>
    </radialGradient>
    <!-- Floor shadow -->
    <radialGradient id="floorShad" cx="50%" cy="30%" r="50%">
      <stop offset="0%"   stop-color="#000" stop-opacity="0.18"/>
      <stop offset="100%" stop-color="#000" stop-opacity="0.00"/>
    </radialGradient>
  </defs>

  <!-- Floor ellipse shadow -->
  <ellipse cx="250" cy="440" rx="140" ry="22" fill="url(#floorShad)"/>

  <g filter="url(#shadow)">
    <!-- Mug body -->
    <path fill="{$color}"
          d="M110 118 C110 104 118 98 134 98 L366 98 C382 98 390 104 390 118
             L376 376 C374 406 342 420 250 420 C158 420 126 406 124 376 Z"/>
  </g>

  <!-- Body shading layers -->
  <path fill="url(#mugCyl)"
        d="M110 118 C110 104 118 98 134 98 L366 98 C382 98 390 104 390 118 L376 376 C374 406 342 420 250 420 C158 420 126 406 124 376 Z"/>
  <path fill="url(#mugV)"
        d="M110 118 C110 104 118 98 134 98 L366 98 C382 98 390 104 390 118 L376 376 C374 406 342 420 250 420 C158 420 126 406 124 376 Z"/>

  <!-- Handle outer shape -->
  <path fill="{$color}" stroke="#00000030" stroke-width="2"
        d="M386 158 C460 158 480 198 480 230 C480 262 460 310 386 310"/>
  <path fill="none" stroke="#00000030" stroke-width="18"
        d="M386 162 C452 162 468 196 468 228 C468 260 452 302 386 302"/>
  <path fill="none" stroke="{$color}" stroke-width="14"
        d="M386 162 C452 162 468 196 468 228 C468 260 452 302 386 302"/>
  <!-- Handle shading -->
  <path fill="none" stroke="#000000" stroke-opacity="0.14" stroke-width="6"
        d="M388 162 C454 162 470 198 470 228 C470 258 454 300 388 300"/>
  <path fill="none" stroke="#ffffff" stroke-opacity="0.20" stroke-width="4"
        d="M384 165 C446 165 462 198 462 228 C462 258 446 298 384 298"/>

  <!-- Rim top ellipse (darker top = depth of ceramic) -->
  <ellipse cx="250" cy="98" rx="140" ry="34" fill="#c0c8d2" stroke="#8899aa" stroke-opacity="0.5" stroke-width="3"/>
  <ellipse cx="250" cy="96" rx="118" ry="22" fill="#6b7a8a" fill-opacity="0.60"/>
  <!-- Coffee surface (liquid) -->
  <ellipse cx="250" cy="94" rx="102" ry="16" fill="#3b2008" fill-opacity="0.84"/>
  <!-- Coffee highlight -->
  <ellipse cx="232" cy="90" rx="28" ry="6" fill="#ffffff" fill-opacity="0.08" transform="rotate(-15 232 90)"/>

  <!-- Bottom ellipse (foot of mug) -->
  <ellipse cx="250" cy="412" rx="122" ry="12" fill="#000000" fill-opacity="0.10"/>

  <!-- Subtle horizontal label area guides (decorative) -->
  <path fill="none" stroke="#ffffff" stroke-opacity="0.08" stroke-width="1" d="M114 170 L384 162"/>
  <path fill="none" stroke="#ffffff" stroke-opacity="0.08" stroke-width="1" d="M118 350 L380 348"/>
</svg>
SVG;
    }

    // ─────────────────────────────────────────────────────────────────────────
    //  TOTE BAG — canvas tote with handles, bottom seam, bag depth
    // ─────────────────────────────────────────────────────────────────────────
    private function toteSvg(string $color): string
    {
        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 500 540" width="800" height="864" preserveAspectRatio="xMidYMid meet" role="img">
  <title>Mockup Tote Bag</title>
  <defs>
    <filter id="shadow">
      <feDropShadow dx="0" dy="10" stdDeviation="13" flood-color="#000" flood-opacity="0.22"/>
    </filter>
    <filter id="fabric">
      <feTurbulence type="fractalNoise" baseFrequency="0.80 0.80" numOctaves="3" seed="8" result="n"/>
      <feColorMatrix type="saturate" values="0" in="n" result="g"/>
      <feBlend in="SourceGraphic" in2="g" mode="soft-light"/>
    </filter>
    <linearGradient id="bagH" x1="0" y1="0" x2="1" y2="0">
      <stop offset="0%"   stop-color="#000" stop-opacity="0.24"/>
      <stop offset="16%"  stop-color="#fff" stop-opacity="0.14"/>
      <stop offset="50%"  stop-color="#000" stop-opacity="0.00"/>
      <stop offset="82%"  stop-color="#000" stop-opacity="0.08"/>
      <stop offset="100%" stop-color="#000" stop-opacity="0.26"/>
    </linearGradient>
    <linearGradient id="bagV" x1="0" y1="0" x2="0" y2="1">
      <stop offset="0%"   stop-color="#fff" stop-opacity="0.08"/>
      <stop offset="100%" stop-color="#000" stop-opacity="0.18"/>
    </linearGradient>
    <linearGradient id="handleGrad" x1="0" y1="0" x2="1" y2="0">
      <stop offset="0%"   stop-color="#fff" stop-opacity="0.20"/>
      <stop offset="100%" stop-color="#000" stop-opacity="0.18"/>
    </linearGradient>
  </defs>

  <g filter="url(#shadow)">
    <!-- Bag body -->
    <path fill="{$color}"
          d="M86 170 Q250 148 414 170 L396 450 Q250 468 104 450 Z"/>
  </g>

  <path fill="#777" fill-opacity="0.04" filter="url(#fabric)"
        d="M86 170 Q250 148 414 170 L396 450 Q250 468 104 450 Z"/>

  <path fill="url(#bagH)"
        d="M86 170 Q250 148 414 170 L396 450 Q250 468 104 450 Z"/>
  <path fill="url(#bagV)"
        d="M86 170 Q250 148 414 170 L396 450 Q250 468 104 450 Z"/>

  <!-- Handle left -->
  <path fill="none" stroke="{$color}" stroke-width="18" stroke-linecap="round"
        d="M148 170 C148 72 258 72 258 170"/>
  <path fill="none" stroke="#000000" stroke-opacity="0.22" stroke-width="18" stroke-linecap="round"
        d="M148 170 C148 72 258 72 258 170"/>
  <path fill="none" stroke="{$color}" stroke-width="14" stroke-linecap="round"
        d="M148 170 C148 72 258 72 258 170"/>
  <path fill="none" stroke="#000000" stroke-opacity="0.12" stroke-width="8" stroke-linecap="round"
        d="M148 170 C148 72 258 72 258 170"/>
  <path fill="none" stroke="#ffffff" stroke-opacity="0.22" stroke-width="4" stroke-linecap="round"
        d="M150 170 C150 76 256 76 256 170"/>

  <!-- Handle right -->
  <path fill="none" stroke="{$color}" stroke-width="18" stroke-linecap="round"
        d="M242 170 C242 72 352 72 352 170"/>
  <path fill="none" stroke="#000000" stroke-opacity="0.22" stroke-width="18" stroke-linecap="round"
        d="M242 170 C242 72 352 72 352 170"/>
  <path fill="none" stroke="{$color}" stroke-width="14" stroke-linecap="round"
        d="M242 170 C242 72 352 72 352 170"/>
  <path fill="none" stroke="#000000" stroke-opacity="0.12" stroke-width="8" stroke-linecap="round"
        d="M242 170 C242 72 352 72 352 170"/>
  <path fill="none" stroke="#ffffff" stroke-opacity="0.22" stroke-width="4" stroke-linecap="round"
        d="M244 170 C244 76 350 76 350 170"/>

  <!-- Bottom corner shadows (3D depth) -->
  <path fill="#000000" fill-opacity="0.14"
        d="M104 450 Q94 452 86 170 L110 174 Z"/>
  <path fill="#000000" fill-opacity="0.14"
        d="M396 450 Q406 452 414 170 L390 174 Z"/>

  <!-- Bottom seam -->
  <path fill="none" stroke="#000000" stroke-opacity="0.14" stroke-width="2"
        d="M104 450 Q250 468 396 450"/>
  <path fill="none" stroke="#ffffff" stroke-opacity="0.18" stroke-width="1.5"
        d="M106 446 Q250 464 394 446"/>

  <!-- Left side seam -->
  <path fill="none" stroke="#000000" stroke-opacity="0.10" stroke-width="1.5"
        d="M86 170 L104 450"/>
  <!-- Right side seam -->
  <path fill="none" stroke="#000000" stroke-opacity="0.10" stroke-width="1.5"
        d="M414 170 L396 450"/>

  <!-- Top fold crease highlight -->
  <path fill="none" stroke="#ffffff" stroke-opacity="0.20" stroke-width="2"
        d="M88 174 Q250 152 412 174"/>

  <!-- Floor shadow -->
  <ellipse cx="250" cy="470" rx="150" ry="14" fill="#000000" fill-opacity="0.08"/>
</svg>
SVG;
    }

    // ─────────────────────────────────────────────────────────────────────────
    //  PHONE CASE — slim case with camera cut-out, button, side rails
    // ─────────────────────────────────────────────────────────────────────────
    private function phoneCaseSvg(string $color): string
    {
        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 500 560" width="800" height="896" preserveAspectRatio="xMidYMid meet" role="img">
  <title>Mockup Casing HP</title>
  <defs>
    <filter id="shadow">
      <feDropShadow dx="0" dy="10" stdDeviation="14" flood-color="#000" flood-opacity="0.28"/>
    </filter>
    <linearGradient id="caseH" x1="0" y1="0" x2="1" y2="0">
      <stop offset="0%"   stop-color="#000" stop-opacity="0.30"/>
      <stop offset="10%"  stop-color="#fff" stop-opacity="0.24"/>
      <stop offset="30%"  stop-color="#fff" stop-opacity="0.08"/>
      <stop offset="68%"  stop-color="#000" stop-opacity="0.00"/>
      <stop offset="88%"  stop-color="#000" stop-opacity="0.12"/>
      <stop offset="100%" stop-color="#000" stop-opacity="0.32"/>
    </linearGradient>
    <linearGradient id="caseV" x1="0" y1="0" x2="0" y2="1">
      <stop offset="0%"   stop-color="#fff" stop-opacity="0.10"/>
      <stop offset="100%" stop-color="#000" stop-opacity="0.18"/>
    </linearGradient>
    <radialGradient id="camLens" cx="38%" cy="38%" r="62%">
      <stop offset="0%"   stop-color="#c8d8e8"/>
      <stop offset="40%"  stop-color="#2a3a4a"/>
      <stop offset="100%" stop-color="#0a1a2a"/>
    </radialGradient>
  </defs>

  <g filter="url(#shadow)">
    <!-- Case back -->
    <rect x="140" y="52" width="220" height="456" rx="44" fill="{$color}"/>
  </g>

  <!-- Case shading -->
  <rect x="140" y="52" width="220" height="456" rx="44" fill="url(#caseH)"/>
  <rect x="140" y="52" width="220" height="456" rx="44" fill="url(#caseV)"/>

  <!-- Case edge highlight -->
  <rect x="143" y="55" width="214" height="450" rx="41" fill="none" stroke="#ffffff" stroke-opacity="0.26" stroke-width="2"/>
  <!-- Case edge shadow -->
  <rect x="137" y="49" width="226" height="462" rx="47" fill="none" stroke="#000000" stroke-opacity="0.14" stroke-width="3"/>

  <!-- Inner surface (slight recess) -->
  <rect x="152" y="64" width="196" height="432" rx="34" fill="#000000" fill-opacity="0.05"/>

  <!-- Camera island (top-left bump) -->
  <rect x="156" y="70" width="94" height="104" rx="24" fill="#000000" fill-opacity="0.72"/>
  <!-- Camera lenses -->
  <circle cx="192" cy="104" r="22" fill="url(#camLens)" stroke="#ffffff" stroke-opacity="0.14" stroke-width="2"/>
  <circle cx="192" cy="104" r="14" fill="#0a1a2a"/>
  <circle cx="186" cy="98" r="4" fill="#ffffff" fill-opacity="0.22"/>
  <circle cx="230" cy="140" r="20" fill="url(#camLens)" stroke="#ffffff" stroke-opacity="0.14" stroke-width="2"/>
  <circle cx="230" cy="140" r="12" fill="#0a1a2a"/>
  <circle cx="224" cy="134" r="3.5" fill="#ffffff" fill-opacity="0.22"/>
  <!-- Camera flash -->
  <circle cx="236" cy="104" r="8" fill="#f0d060" fill-opacity="0.86"/>
  <circle cx="236" cy="104" r="4" fill="#ffffff" fill-opacity="0.60"/>

  <!-- Side volume buttons (left) -->
  <rect x="136" y="138" width="7" height="40" rx="3.5" fill="{$color}" stroke="#000000" stroke-opacity="0.22" stroke-width="1"/>
  <rect x="136" y="190" width="7" height="40" rx="3.5" fill="{$color}" stroke="#000000" stroke-opacity="0.22" stroke-width="1"/>
  <!-- Power button (right) -->
  <rect x="357" y="150" width="7" height="52" rx="3.5" fill="{$color}" stroke="#000000" stroke-opacity="0.22" stroke-width="1"/>

  <!-- Bottom port cut-out row -->
  <rect x="230" y="492" width="40" height="8" rx="4" fill="#000000" fill-opacity="0.44"/>
  <rect x="224" y="492" width="6" height="8" rx="3" fill="#000000" fill-opacity="0.30"/>
  <rect x="270" y="492" width="6" height="8" rx="3" fill="#000000" fill-opacity="0.30"/>

  <!-- Floor shadow -->
  <ellipse cx="250" cy="514" rx="100" ry="10" fill="#000000" fill-opacity="0.08"/>
</svg>
SVG;
    }

    // ─────────────────────────────────────────────────────────────────────────
    //  TUMBLER — stainless insulated tumbler, lid, straw hole, bottom ring
    // ─────────────────────────────────────────────────────────────────────────
    private function tumblerSvg(string $color): string
    {
        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 500 540" width="800" height="864" preserveAspectRatio="xMidYMid meet" role="img">
  <title>Mockup Tumbler</title>
  <defs>
    <filter id="shadow">
      <feDropShadow dx="0" dy="10" stdDeviation="14" flood-color="#000" flood-opacity="0.26"/>
    </filter>
    <linearGradient id="cylH" x1="0" y1="0" x2="1" y2="0">
      <stop offset="0%"   stop-color="#000" stop-opacity="0.36"/>
      <stop offset="12%"  stop-color="#fff" stop-opacity="0.26"/>
      <stop offset="28%"  stop-color="#fff" stop-opacity="0.08"/>
      <stop offset="62%"  stop-color="#000" stop-opacity="0.00"/>
      <stop offset="84%"  stop-color="#000" stop-opacity="0.12"/>
      <stop offset="100%" stop-color="#000" stop-opacity="0.40"/>
    </linearGradient>
    <linearGradient id="cylV" x1="0" y1="0" x2="0" y2="1">
      <stop offset="0%"   stop-color="#fff" stop-opacity="0.07"/>
      <stop offset="100%" stop-color="#000" stop-opacity="0.14"/>
    </linearGradient>
    <linearGradient id="lidGrad" x1="0" y1="0" x2="1" y2="0">
      <stop offset="0%"   stop-color="#000" stop-opacity="0.26"/>
      <stop offset="30%"  stop-color="#fff" stop-opacity="0.18"/>
      <stop offset="100%" stop-color="#000" stop-opacity="0.26"/>
    </linearGradient>
  </defs>

  <!-- Floor shadow -->
  <ellipse cx="250" cy="488" rx="122" ry="14" fill="#000000" fill-opacity="0.10"/>

  <g filter="url(#shadow)">
    <!-- Body: tapered cylinder -->
    <path fill="{$color}"
          d="M160 108 Q250 90 340 108 L326 428 Q320 462 250 464 Q180 462 174 428 Z"/>
  </g>

  <!-- Body shading -->
  <path fill="url(#cylH)"
        d="M160 108 Q250 90 340 108 L326 428 Q320 462 250 464 Q180 462 174 428 Z"/>
  <path fill="url(#cylV)"
        d="M160 108 Q250 90 340 108 L326 428 Q320 462 250 464 Q180 462 174 428 Z"/>

  <!-- Top ellipse (open top of body) -->
  <ellipse cx="250" cy="108" rx="90" ry="20" fill="{$color}" stroke="#00000030" stroke-width="2"/>
  <ellipse cx="250" cy="108" rx="90" ry="20" fill="url(#lidGrad)"/>
  <!-- Inner rim shadow -->
  <ellipse cx="250" cy="106" rx="74" ry="12" fill="#000000" fill-opacity="0.22"/>

  <!-- Lid (separate piece) -->
  <ellipse cx="250" cy="84" rx="82" ry="18" fill="#2d3748"/>
  <path fill="url(#lidGrad)" opacity="0.5"
        d="M168 84 Q250 66 332 84 Q332 102 250 102 Q168 102 168 84 Z"/>
  <ellipse cx="250" cy="84" rx="82" ry="18" fill="none" stroke="#ffffff" stroke-opacity="0.14" stroke-width="1.5"/>

  <!-- Lid top cap -->
  <rect x="186" y="50" width="128" height="38" rx="14" fill="#374151"/>
  <rect x="190" y="38" width="120" height="28" rx="10" fill="#1f2937"/>
  <path fill="url(#lidGrad)" opacity="0.4"
        d="M186 50 L314 50 Q322 50 322 64 L322 88 Q314 88 186 88 Q178 88 178 64 Q178 50 186 50 Z"/>
  <!-- Lid highlight -->
  <path fill="none" stroke="#ffffff" stroke-opacity="0.18" stroke-width="2"
        d="M192 55 L308 55"/>

  <!-- Straw hole -->
  <ellipse cx="250" cy="40" rx="8" ry="6" fill="#111827"/>
  <ellipse cx="250" cy="40" rx="5" ry="3.5" fill="#000000" fill-opacity="0.80"/>

  <!-- Bottom ring -->
  <ellipse cx="250" cy="452" rx="76" ry="12" fill="{$color}" stroke="#00000030" stroke-width="2"/>
  <ellipse cx="250" cy="452" rx="76" ry="12" fill="#000000" fill-opacity="0.14"/>
  <!-- Bottom label ring highlight -->
  <path fill="none" stroke="#ffffff" stroke-opacity="0.16" stroke-width="1.5"
        d="M174 452 Q250 440 326 452"/>

  <!-- Center vertical highlight (shiny metal look) -->
  <path fill="none" stroke="#ffffff" stroke-opacity="0.16" stroke-width="8" stroke-linecap="round"
        d="M210 115 L202 440"/>
</svg>
SVG;
    }

    // ─────────────────────────────────────────────────────────────────────────
    //  PHOTO PRINT — premium photo print with glossy surface, border, shadow
    // ─────────────────────────────────────────────────────────────────────────
    private function photoPrintSvg(string $color): string
    {
        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 500 560" width="800" height="896" preserveAspectRatio="xMidYMid meet" role="img">
  <title>Mockup Cetak Foto</title>
  <defs>
    <filter id="shadow">
      <feDropShadow dx="4" dy="8" stdDeviation="12" flood-color="#000" flood-opacity="0.26"/>
    </filter>
    <linearGradient id="glossy" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%"   stop-color="#ffffff" stop-opacity="0.42"/>
      <stop offset="30%"  stop-color="#ffffff" stop-opacity="0.08"/>
      <stop offset="100%" stop-color="#000000" stop-opacity="0.04"/>
    </linearGradient>
    <linearGradient id="photoV" x1="0" y1="0" x2="0" y2="1">
      <stop offset="0%"   stop-color="#fff" stop-opacity="0.06"/>
      <stop offset="100%" stop-color="#000" stop-opacity="0.10"/>
    </linearGradient>
  </defs>

  <g filter="url(#shadow)">
    <!-- White border (photo mount) -->
    <rect x="72" y="52" width="356" height="456" rx="6" fill="#f8fafc"/>
    <!-- Print area -->
    <rect x="92" y="72" width="316" height="376" fill="{$color}"/>
    <!-- Bottom caption area (white) -->
    <rect x="92" y="448" width="316" height="44" fill="#f4f6f8"/>
  </g>

  <!-- Photo surface glossy sheen -->
  <rect x="92" y="72" width="316" height="376" fill="url(#photoV)"/>
  <rect x="92" y="72" width="316" height="376" fill="url(#glossy)"/>

  <!-- Bottom caption text area lines (decorative) -->
  <line x1="112" y1="464" x2="234" y2="464" stroke="#c8cdd2" stroke-width="1.5" stroke-linecap="round"/>
  <line x1="112" y1="474" x2="196" y2="474" stroke="#c8cdd2" stroke-width="1.5" stroke-linecap="round"/>

  <!-- Mount border inner shadow -->
  <rect x="92" y="72" width="316" height="376" fill="none" stroke="#000000" stroke-opacity="0.06" stroke-width="2"/>

  <!-- Outer border -->
  <rect x="72" y="52" width="356" height="456" rx="6" fill="none" stroke="#d4d8dc" stroke-width="1.5"/>

  <!-- Corner crease left top -->
  <path fill="none" stroke="#ffffff" stroke-opacity="0.44" stroke-width="2"
        d="M72 80 L72 52 L100 52"/>
  <!-- Corner crease right bottom -->
  <path fill="none" stroke="#000000" stroke-opacity="0.08" stroke-width="2"
        d="M428 480 L428 508 L400 508"/>

  <!-- Floor shadow -->
  <ellipse cx="250" cy="514" rx="150" ry="12" fill="#000000" fill-opacity="0.07"/>
</svg>
SVG;
    }
}
