<?php
/*
 * @Description: 
 * @version: v1
 * @Author: youhujun youhu8888@163.com & xueer 
 * @Date: 2026-09-02 06:00:00
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-09-02 06:00:00
 * @FilePath: \youhu-laravel-api-13d:\wwwroot\PHP\Components\Laravel\youhujun\laravel-fast-api-private\src\App\Console\Commands\Contract\CallContractCommand.php
 * Copyright (C) 2026 youhujun & xueer . All rights reserved.
 */

namespace YouHuJun\LaravelExtraBase\App\Console\Commands\Contract;

use Illuminate\Console\Command;
use YouHuJun\LaravelExtraBase\App\Attributes\Common\DocNote;
use YouHuJun\LaravelExtraBase\App\Attributes\Common\DocParams;

#[DocNote('调用契约四命令串联命令')]
class CallContractCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    #[DocNote('命令签名')]
    protected $signature = 'call:contract {name} {--base=} {--business=}';

    /**
     * The console command description.
     *
     * @var string
     */
    #[DocNote('命令描述')]
    protected $description = 'call make:contract + make:contract-service(x2) + make:dto in one go (可插拔契约)';

    /**
     * Execute the console command.
     *
     * @return int
     */
    #[DocParams('命令交互', ['return' => ['type' => 'int|null', 'note' => '退出码']])]
    public function handle()
    {
        $name = $this->argument('name');
        $base = $this->option('base');
        $business = $this->option('business');

        // 统一拆分：Text\V1\Admin\SuperText\AddSuperTextHandleContrat -> contract-name=AddSuperTextHandleContrat / path-segments=Text\V1\Admin\SuperText
        $segments = explode('\\', str_replace('/', '\\', $name));
        $contractName = (string) array_pop($segments);
        $pathSegments = $segments;
        $path = implode('\\', $pathSegments);

        // 版本号定位（大小写不敏感）：path 中 V1 的位置
        $version = (string) config('custom.version');
        $versionIndex = false;
        if ($version !== '') {
            $lowerPath = array_map('strtolower', $pathSegments);
            $versionIndex = array_search(strtolower($version), $lowerPath, true);
        }

        // 版本号前段（路径基础模块）：Text\V1\Admin\SuperText -> Text
        $pathBaseModule = ($versionIndex !== false && $versionIndex > 0)
            ? $pathSegments[$versionIndex - 1]
            : ($pathSegments[0] ?? '');

        // base_module：--base 优先，否则取版本号前段
        $baseModule = ($base !== null && $base !== '') ? $base : $pathBaseModule;
        // business_module：--business 优先，否则默认 YouHuShop
        $businessModule = ($business !== null && $business !== '') ? $business : 'YouHuShop';

        // 1. 契约接口：make:contract
        $this->call('make:contract', [
            'name' => $name,
            '--base' => $baseModule,
            '--business' => $businessModule,
        ]);

        // 2. 契约服务（base 模块版，路径不变）：Text\V1\Admin\SuperText\TextAddSuperTextHandleContratService
        $this->call('make:contract-service', [
            'name' => $path.'\\'.$pathBaseModule.$contractName.'Service',
            '--base' => $baseModule,
        ]);

        // 3. 契约服务（business 模块版，路径版本号前段替换为 business 模块）：TextTwo\V1\Admin\SuperText\TextTwoAddSuperTextHandleContratService
        $businessPathSegments = $pathSegments;
        if ($versionIndex !== false && $versionIndex > 0) {
            $businessPathSegments[$versionIndex - 1] = $businessModule;
        } else {
            $businessPathSegments[0] = $businessModule;
        }
        $this->call('make:contract-service', [
            'name' => implode('\\', $businessPathSegments).'\\'.$businessModule.$contractName.'Service',
            '--base' => $baseModule,
        ]);

        // 4. 契约 DTO：路径版本号前段替换为 Contracts -> Contracts\V1\Admin\SuperText\AddSuperTextHandleContratDTO
        $dtoPathSegments = $pathSegments;
        if ($versionIndex !== false && $versionIndex > 0) {
            $dtoPathSegments[$versionIndex - 1] = 'Contracts';
        } else {
            $dtoPathSegments[0] = 'Contracts';
        }
        $this->call('make:dto', [
            'name' => implode('\\', $dtoPathSegments).'\\'.$contractName.'DTO',
        ]);

        return 0;
    }
}
