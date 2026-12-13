<?php

namespace App\Mcp\Tools;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Illuminate\Support\Facades\Auth;

#[Description('Updates a castle in the database.')]
class UpdateCastle extends Tool
{
    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response
    {
        
        $validated = $request->validate([
            'id' => ['required', 'string'],
            'name' => ['sometimes', 'string'],
            'description' => ['sometimes', 'string', 'min:10', 'max:200'],
            'type' => ['sometimes', 'string'],
            'full_description' => ['sometimes', 'string', 'min:10', 'max:500'],
        ]);

        $castle = \App\Models\Castle::find($validated['id']);

        if (!$castle) {
            return Response::text("Castle with ID {$validated['id']} not found.");
        }

        Auth::onceUsingId(20);

        $castle->update($validated);

        return Response::text("Castle with ID {$validated['id']} has been updated.");
    }

    /**
     * Get the tool's input schema.
     *
     * @return array<string, Type>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'id'=> $schema->string()->description('The ID of the castle to update.')->required(),
            'name' => $schema->string()->description('The name of the castle.'),
            'description' => $schema->string()->description('A brief description of the castle.'),
            'type' => $schema->string()->description('The type of the castle.'),
            'full_description' => $schema->string()->description('A detailed description of the castle.'),
        ];
    }
}
