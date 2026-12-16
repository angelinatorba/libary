<?php

namespace Sweetworks\Candy;

require_once __DIR__ . '/Snack.php';

class WhiteChocolateSnack extends Snack
{
    public function __construct()
    {
        parent::__construct('Белый шоколадный снек', 'белый шоколад', ['кокос', 'миндаль']);
    }

    public function cut(): void
    {
        echo "Белый шоколадный снек режется тонкими ломтиками.\n";
    }
}
