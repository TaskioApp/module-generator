<?php

namespace Taskio\ModuleGenerator\Console\Commands;

use Taskio\ModuleGenerator\Traits\Action;
use Taskio\ModuleGenerator\Traits\StructureCreator;
use Taskio\ModuleGenerator\Traits\Validation;
use Illuminate\Console\Command;

/**
 * Artisan command for generating or managing modules.
 *
 * Handles actions like creating module structures via `taskio:module` command.
 */
class ModuleGeneratorCommand extends Command
{
    use StructureCreator, Validation, Action;

    protected $signature = 'taskio:module {action?} {name?}';

    protected $description = 'Generate a new module structure in modules/Taskio';

    public function handle(): void
    {
        $action = $this->argument('action');
        $moduleName = $this->argument('name');

        $this->set($action, $moduleName);

        if ($this->validation($action, $moduleName)) {
            $this->apply($action, $moduleName);
        }
    }
}
