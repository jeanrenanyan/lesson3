<?php

namespace App\Mcp\Tools;

use Auth;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description('Deletes a castle from the database.')]
class DeleteCastle extends Tool
{
    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response
    {
        $validated = $request->validate(([
            'id' => ['required', 'string'],
        ]));

        $castle = \App\Models\Castle::find($validated['id']);

        if (!$castle) {
            return Response::text("Castle with ID {$validated['id']} not found.");
        }

        Auth::onceUsingId(20);

        \App\Models\Castle::destroy($validated['id']);

        return Response::text("Castle with ID {$validated['id']} has been deleted.");

        }

    /**
     * Get the tool's input schema.
     *
     * @return array<string, Type>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'id'=> $schema->string()->description('The ID of the castle to delete.')->required(),
        ];
    }
}
