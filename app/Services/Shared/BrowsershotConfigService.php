<?php

namespace App\Services\Shared;

use Closure;
use Spatie\Browsershot\Browsershot;

class BrowsershotConfigService
{
    public function __invoke(): Closure
    {
        return function (Browsershot $browsershot) {
            $browsershot
                ->setNodeBinary(config('services.browsershot.node'))
                ->setNpmBinary(config('services.browsershot.npm'))
                ->setChromePath(config('services.browsershot.chrome'))
                ->setCustomTempPath(config('services.browsershot.tmp'))
                ->noSandbox();
        };
    }
}
