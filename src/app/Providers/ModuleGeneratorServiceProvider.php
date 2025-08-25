<?php

namespace Taskio\ModuleGenerator\Providers;

use Taskio\ModuleGenerator\Console\Commands\ModuleGeneratorCommand;
use Illuminate\Support\ServiceProvider;

class ModuleGeneratorServiceProvider extends ServiceProvider
{
    /**
     * Register bindings in the container.
     */
    public function register(): void
    {
        $this->commands([
            ModuleGeneratorCommand::class
        ]);
    }
}
