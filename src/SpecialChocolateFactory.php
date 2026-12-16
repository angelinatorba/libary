<?php

namespace Sweetworks\Candy;

require_once __DIR__ . '/ChocolateFactory.php';

class SpecialChocolateFactory extends ChocolateFactory
{
    protected function createSnack(string $type): Snack
    {
        if ($type === 'special-dark') {
            return new DarkChocolateSnack();
        }
        return parent::createSnack($type);
    }
}
