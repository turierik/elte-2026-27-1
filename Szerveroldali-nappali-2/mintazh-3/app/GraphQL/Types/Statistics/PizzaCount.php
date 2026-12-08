<?php declare(strict_types=1);

namespace App\GraphQL\Types\Statistics;

use App\Models\Pizza;

final readonly class PizzaCount
{
    /** @param  array{}  $args */
    public function __invoke(array $_, array $args)
    {
        return Pizza::count();
    }
}
