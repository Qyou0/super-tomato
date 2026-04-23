<?php

namespace app\middleware;

use think\Response;

class Cors
{
    public function handle($request, \Closure $next)
    {
        if ($request->method() == 'OPTIONS') {
            $response = Response::create();
        } else {
            $response = $next($request);
        }

        $response->header([
            'Access-Control-Allow-Origin'      => '*',
            'Access-Control-Allow-Methods'     => 'GET, POST, PUT, DELETE, OPTIONS',
            'Access-Control-Allow-Headers'     => 'Content-Type, Authorization, X-Requested-With, token',
            'Access-Control-Max-Age'           => 86400,
            'Access-Control-Allow-Credentials' => 'true',
        ]);

        return $response;
    }
}
