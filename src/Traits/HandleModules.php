<?php

namespace TomatoPHP\ConsoleHelpers\Traits;

use Illuminate\Support\Facades\File;

trait HandleModules
{
    /**
     * @param string $module
     * @param bool $stop
     * @return void
     * @throws \JsonException
     */
    public function activeModule(string $module, bool $stop=false): void
    {
        $check = File::exists(base_path('/modules_statuses.json'));
        if ($check) {
            $fileJson = @json_decode(File::get(base_path('/modules_statuses.json')), false, 512, JSON_THROW_ON_ERROR);
            // $stop = true switches the module off; `$stop ?: true` was true for both values.
            $fileJson->{$module} = !$stop;
            File::put(base_path('/modules_statuses.json'), @json_encode($fileJson, JSON_THROW_ON_ERROR|JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));
        }
    }

    /**
     * @return void
     * @throws \JsonException
     */
    public function stopAllModules(): void
    {
        $check = File::exists(base_path('/modules_statuses.json'));
        if ($check) {
            $fileJson = @json_decode(File::get(base_path('/modules_statuses.json')), false, 512, JSON_THROW_ON_ERROR);
            // Write through the object: assigning to the loop variable only changed a copy.
            foreach($fileJson as $name => $status){
                $fileJson->{$name} = false;
            }
            File::put(base_path('/modules_statuses.json'), @json_encode($fileJson, JSON_THROW_ON_ERROR|JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));
        }
    }


    /**
     * @return void
     * @throws \JsonException
     */
    public function activeAllModules(): void
    {
        $check = File::exists(base_path('/modules_statuses.json'));
        if ($check) {
            $fileJson = @json_decode(File::get(base_path('/modules_statuses.json')), false, 512, JSON_THROW_ON_ERROR);
            // Write through the object: assigning to the loop variable only changed a copy.
            foreach($fileJson as $name => $status){
                $fileJson->{$name} = true;
            }
            File::put(base_path('/modules_statuses.json'), @json_encode($fileJson, JSON_THROW_ON_ERROR|JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));
        }
    }
}
