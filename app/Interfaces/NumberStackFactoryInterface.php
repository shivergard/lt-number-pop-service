<?php

namespace App\Interfaces;

use App\Interfaces\NumberStackInterface;

interface NumberStackFactoryInterface
{
    public function resolve(): NumberStackInterface;
}