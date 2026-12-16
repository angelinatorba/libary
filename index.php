
<?php

require_once __DIR__ . '/src/ChocolateFactory.php';
require_once __DIR__ . '/src/SpecialChocolateFactory.php';

use Sweetworks\Candy\ChocolateFactory;
use Sweetworks\Candy\SpecialChocolateFactory;

$factory = new ChocolateFactory();
$factory->orderSnack('dark');

echo "\n";

$special = new SpecialChocolateFactory();
$special->orderSnack('special-dark');