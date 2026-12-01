<?php declare(strict_types=1);

namespace App\GraphQL\Mutations;

use App\Models\Post;
use Illuminate\Support\Facades\Validator;

final readonly class CreatePostv1
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {
        $validated = Validator::make(
            [
                "args" => $args
            ], [
                "args.title" => "required|string|min:3|max:64",
                "args.content" => "required|string|min:3",
                "args.user_id" => "required|integer|exists:users,id"
            ]
        ) -> validate();
        return Post::create($validated["args"]);
    }
}
