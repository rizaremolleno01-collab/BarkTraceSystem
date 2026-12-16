<?php

namespace App\Services;

use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\SvgWriter;

class DogQrCodeGenerator
{
    public function generate(string $data): string
    {
        return Builder::create()
            ->writer(new SvgWriter())
            ->data($data)
            ->size(240)
            ->margin(10)
            ->build()
            ->getString();
    }
}