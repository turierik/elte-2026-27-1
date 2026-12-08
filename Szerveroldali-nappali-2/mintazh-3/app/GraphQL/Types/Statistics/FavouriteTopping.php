<?php declare(strict_types=1);

namespace App\GraphQL\Types\Statistics;

use App\Models\Topping;

final readonly class FavouriteTopping
{
    /** @param  array{}  $args */
    public function __invoke(array $_, array $args)
    {
        return Topping::withSum('pizzas', 'pizza_topping.amount') -> orderByDesc('pizzas_sum_pizza_toppingamount') -> first();
    }
}
