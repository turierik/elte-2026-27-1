<?php declare(strict_types=1);

namespace App\GraphQL\Types\Pizza;

use App\Models\Pizza;

final readonly class Price
{
    /** @param  array{}  $args */
    public function __invoke(Pizza $_, array $args)
    {
        $sum = $_ -> size * 100;
        foreach($_ -> toppings as $t)
            $sum += $t -> price * $t -> pivot -> amount;
        return $sum;
    }
}
