<?php

namespace Sweetworks\Candy;

require_once __DIR__ . '/Snack.php';
class MilkChocolateSnack extends Snack
{
    public function __construct()
    {
        parent::__construct('Молочный шоколадный снек', 'молочный шоколад', ['изюм', 'печенье']);
    }

    public function cut(): void
    {
        echo "Молочный шоколадный снек режется плитками.\n";
    }
}
