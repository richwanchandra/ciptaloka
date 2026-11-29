<?php

namespace App\Exceptions;

use RuntimeException;

class InsufficientStockException extends RuntimeException
{
    public function __construct(
        string $message,
        public readonly ?string $itemName = null,
        public readonly ?int $requested = null,
        public readonly ?int $available = null,
    ) {
        parent::__construct($message);
    }

    public static function forLine(string $name, int $requested, int $available): self
    {
        $message = $available <= 0
            ? "Stok \"{$name}\" sudah habis. Silakan pilih varian atau produk lain."
            : "Stok \"{$name}\" hanya tersisa {$available} pcs, sedangkan jumlah yang diminta {$requested} pcs.";

        return new self($message, $name, $requested, $available);
    }

    public static function variantUnavailable(string $productName): self
    {
        return new self(
            "Varian produk \"{$productName}\" tidak tersedia atau sudah dihapus. Silakan pilih ulang varian.",
            $productName,
            1,
            0,
        );
    }

    public static function deviceUnavailable(string $productName): self
    {
        return new self(
            "Tipe perangkat untuk \"{$productName}\" tidak tersedia atau sudah habis. Silakan pilih tipe HP lain.",
            $productName,
            1,
            0,
        );
    }
}
