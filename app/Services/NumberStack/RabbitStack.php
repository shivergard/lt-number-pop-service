<?php

namespace App\Services\NumberStack;

use App\Interfaces\NumberStackInterface;
use Throwable;

class RabbitStack implements NumberStackInterface {

    public function push(int $number) : void {

    }

    public function pop(): ?int {
        return 1;
    }

    public function isAvaliable(): bool {
        return false;
    }

    public function name(): string {
        return "rabbit";
    }
}