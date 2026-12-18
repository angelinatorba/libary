<?php

namespace Sweetworks\Candy;

require_once __DIR__ . '/Snack.php';

abstract class ChocolateFactory
{
    public function orderSnack(string $type): void
    {
        $snack = $this->createSnack($type);
        $snack->prepare();
        $snack->cut();
    }

    abstract protected function createSnack(string $type): Snack;
}