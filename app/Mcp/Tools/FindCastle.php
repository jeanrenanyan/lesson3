<?php

namespace App\Mcp\Tools;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description('Finds a castle in the database by its ID.')]
class FindCastle extends Tool
{
    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response
    {
        $validated = $request->validate([
            'id' => ['required', 'string'],
        ]);

        $castle = \App\Models\Castle::find($validated['id']);

        if (!$castle) {
            return Response::text("Castle with ID {$validated['id']} not found.");
        }

        return Response::text("Found castle: {$castle->name}, Description: {$castle->description}, Type: {$castle->type}, Full Description: {$castle->full_description}");
    }

    /**
     * Get the tool's input schema.
     *
     * @return array<string, Type>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'id'=> $schema->string()->description('The ID of the castle to find.')->required(),
        ];
    }
}
