<?php

namespace Sweetworks\Candy;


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
