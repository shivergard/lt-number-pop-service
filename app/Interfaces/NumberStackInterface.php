<?php
namespace App\Interfaces;

interface NumberStackInterface
{
    public function push(int $number): void;
    public function pop(): ?int;
    public function isAvaliable(): bool;
    public function name(): string;
}