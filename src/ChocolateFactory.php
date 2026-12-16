<?php

namespace Sweetworks\Candy;

require_once __DIR__ . '/Snack.php';
require_once __DIR__ . '/DarkChocolateSnack.php';
require_once __DIR__ . '/MilkChocolateSnack.php';
require_once __DIR__ . '/WhiteChocolateSnack.php';

class ChocolateFactory
{
    public function orderSnack(string $type): void
    {
        $snack = $this->createSnack($type);
        $snack->prepare();
        $snack->cut();
    }

    protected function createSnack(string $type): Snack
    {
        return match ($type) {
            'dark'  => new DarkChocolateSnack(),
            'milk'  => new MilkChocolateSnack(),
            'white' => new WhiteChocolateSnack(),
            default => throw new \InvalidArgumentException("Unknown snack type: {$type}"),
        };
    }
}
