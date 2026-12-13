<?php

use Laravel\Mcp\Facades\Mcp;

// Mcp::web('/mcp/demo', \App\Mcp\Servers\PublicServer::class);
Mcp::web('/mcp/app', \App\Mcp\Servers\AppServer::class);
Mcp::local('app', \App\Mcp\Servers\AppServer::class);