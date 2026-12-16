<?php

namespace Sweetworks\Candy;

require_once __DIR__ . '/Snack.php';
class DarkChocolateSnack extends Snack
{
    public function __construct()
    {
        parent::__construct('Тёмный шоколадный снек', 'тёмный шоколад', ['орехи', 'карамель']);
    }

    public function cut(): void
    {
        echo "Тёмный шоколадный снек режется на кубики.\n";
    }
}
