<?php declare(strict_types=1);

namespace App\GraphQL\Types\Statistics;

use App\Models\Pizza;
use App\GraphQL\Types\Pizza\Price;

final readonly class AveragePizzaPrice
{
    /** @param  array{}  $args */
    public function __invoke(array $_, array $args)
    {
        $price = new Price;
        $pizzas = Pizza::all();
        $sum = 0;
        foreach ($pizzas as $pizza)
            $sum += $price($pizza, []);
        return $sum / $pizzas -> count();
    }
}
