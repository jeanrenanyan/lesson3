<?php

namespace App\Mcp\Tools;

use App\Models\Castle;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description('Creates a new castle in the database.')]
class CreateCastle extends Tool
{
    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'name' => ['required', 'string'],
            'description' => ['required', 'string', 'min:10', 'max:200'],
            'type' => ['required', 'string'],
            'full_description' => ['required', 'string', 'min:10', 'max:500'],
        ]);

        $castle = Castle::create([...$validated, 'image' => 'images/narvskiy-zamok.jpg', 'user_id' => 20]);

        return Response::text("Castle created with ID {$castle->id}: {$castle->name}");
    }
    /**
     * Get the tool's input schema.
     *
     * @return array<string, Type>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'name' => $schema->string()->description('The name of the castle.')->required(),
            'description' => $schema->string()->description('A brief description of the castle.')->required(),
            'type' => $schema->string()->description('The type of the castle.')->required(),
            'full_description' => $schema->string()->description('A detailed description of the castle.')->required(),
        ];
    }
}
