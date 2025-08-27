<?php

namespace App\Helpers;

class ProductHelper
{
    public static function generateProductCode(): string
    {
        return 'PRD-' . date('Y') . '-' . strtoupper(uniqid());
    }
}
