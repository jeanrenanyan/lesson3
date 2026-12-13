<?php

namespace App\Mcp\Servers;

use Laravel\Mcp\Server;
use Laravel\Mcp\Server\Attributes\Instructions;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Attributes\Version;

use App\Mcp\Tools\PingTool;
use App\Mcp\Tools\ListCastles;
use App\Mcp\Tools\CreateCastle;
use App\Mcp\Tools\DeleteCastle;
use App\Mcp\Tools\UpdateCastle;
use App\Mcp\Tools\FindCastle;

#[Name('App Server')]
#[Version('0.0.1')]
#[Instructions('Checks connection to Laravel app and returns a greeting.')]
class AppServer extends Server
{
    protected array $tools = [
        PingTool::class,
        ListCastles::class,
        CreateCastle::class,
        DeleteCastle::class,
        UpdateCastle::class,
        FindCastle::class,
    ];

    protected array $resources = [
        //
    ];

    protected array $prompts = [
        //
    ];
}
