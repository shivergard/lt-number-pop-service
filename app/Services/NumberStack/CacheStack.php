<?php

namespace App\Services\NumberStack;

use App\Interfaces\NumberStackInterface;
use Throwable;

class CacheStack implements NumberStackInterface {
    private string $key = "stack:numbers";

    public function push(int $number) : void {

    }

    public function pop(): ?int {
        // get value + return 
        return "";
    }

    public function isAvaliable(): bool {
        return true;
    }

    public function name(): string {
        return 'cache';
    }
}