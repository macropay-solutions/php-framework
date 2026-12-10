<?php

namespace App\Http\Middleware;

use MacropaySolutions\Kernel\Http\Middleware\TrustProxies as Middleware;
use MacropaySolutions\Kernel\Http\Request;

class TrustProxies extends Middleware
{
    /**
     * @inheritdoc
     */
    protected $proxies;

    /**
     * The headers that should be used to detect proxies.
     *
     * @var int
     */
    protected $headers =
        Request::HEADER_X_FORWARDED_FOR |
        // no X-Forwarded-Host: an ALB passes the client's value, so url() could point to another host
//        Request::HEADER_X_FORWARDED_HOST |
        Request::HEADER_X_FORWARDED_PORT |
        Request::HEADER_X_FORWARDED_PROTO |
        Request::HEADER_X_FORWARDED_AWS_ELB;
}
