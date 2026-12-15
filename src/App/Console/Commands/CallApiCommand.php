<?php

/*
 * @Descripttion:
 * @version:
 * @Author: YouHuJun
 * @Date: 2026-08-31 18:00:00
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-09-01 11:14:23
 */

namespace YouHuJun\LaravelExtraBase\App\Console\Commands;

use Illuminate\Console\Command;
use YouHuJun\LaravelExtraBase\App\Attributes\Common\DocNote;
use YouHuJun\LaravelExtraBase\App\Attributes\Common\DocParams;

#[DocNote('调用API四层串联命令')]
class CallApiCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    #[DocNote('命令签名')]
    protected $signature = 'call:api {name} {--type=admin-list} {--dto=false} {--resource=false} {--model=}';

    /**
     * The console command description.
     *
     * @var string
     */
    #[DocNote('命令描述')]
    protected $description = "call make:dto(--dto=true) / make:facade / make:facade-service / make:controller(--resource=true also call:resource) in one go";

    /**
     * --type 与 端前缀、控制器命令 的映射
     *
     * @var array
     */
    #[DocNote('类型映射表')]
    protected $typeMap = [
        'admin-list' => ['prefix' => 'Admin', 'controller' => 'make:admin-controller'],
        'admin-tree' => ['prefix' => 'Admin', 'controller' => 'make:admin-controller'],
        'phone-list' => ['prefix' => 'Phone', 'controller' => 'make:phone-controller'],
    ];

    /**
     * DTO 类型与类名前缀映射（与 call:dto 保持一致）
     *
     * @var array
     */
    #[DocNote('DTO类型前缀映射表')]
    protected $dtoTypePrefixMap = [
        'get' => 'Get',
        'add' => 'Add',
        'update' => 'Update',
        'delete' => 'Delete',
        'mul_delete' => 'MultipleDelete',
		'disable'=>'Disable',
		'mul_disable'=>'MultipleDisable',
		'move'=>'Move',
        'default' => 'Default',
        'find' => 'Find',
    ];


    #[DocParams('命令交互', ['return' => ['type' => 'int|null', 'note' => '退出码']])]
    public function handle()
    {
        $name = $this->argument('name');
        $type = $this->option('type');
        $model = $this->option('model');

        if (!isset($this->typeMap[$type])) {
            $this->error("Invalid --type: [{$type}], available: admin-list|admin-tree|phone-list");
            return 1;
        }

        $endPrefix = $this->typeMap[$type]['prefix'];
        $controllerCommand = $this->typeMap[$type]['controller'];

        // 统一拆分：path 永远从 name 取（如 Text\V1\Admin\SuperText -> path=Text\V1\Admin）
        // model-name 优先取 --model（仅当模型名 != 路径末段时用），否则取 name 末段并首字母转大写（SuperText）
        $segments = explode('\\', str_replace('/', '\\', $name));
        $last = array_pop($segments);
        $path = implode('\\', $segments);
        $modelName = $model ?: ucfirst($last);

        // 派生类名（平铺结构：模型名也是目录段；Controller 不带端前缀、端由路径区分；Facade 带端前缀；Resource 走版本号后插 Es 的路径）
        $controllerName = $path ? $path.'\\'.$modelName.'\\'.$modelName.'Controller' : $modelName.'\\'.$modelName.'Controller';
        $facadeName = $path ? $path.'\\'.$modelName.'\\'.$endPrefix.$modelName.'Facade' : $modelName.'\\'.$endPrefix.$modelName.'Facade';

        // 1. DTO 全家桶（--dto=true 才生成；call:dto 内部按平铺结构生成 Add/Get/... 全套 DTO）
        if (filter_var($this->option('dto'), FILTER_VALIDATE_BOOLEAN)) {
            $dtoName = $path ? $path.'\\'.$modelName.'\\'.$modelName.'DTO' : $modelName.'\\'.$modelName.'DTO';
            $this->call('call:dto', array_merge([
                'dtoName' => $dtoName,
            ], $model ? ['--model' => $model] : []));
        }

        // 2. Resource + Collection（--resource=true 才生成；路径在版本号后插 Es，类名 Es 前缀 + Resource 后缀）
        if (filter_var($this->option('resource'), FILTER_VALIDATE_BOOLEAN)) {
            $this->call('call:resource', [
                'resourceName' => $this->buildResourceName($path, $modelName),
            ]);
        }

        // 3. Facade 代理 + Facade Service（call:facade 内部串联 make:facade + make:facade-service）
        $facadeParams = [
            'facadeName' => $facadeName,
            '--type' => $type,
        ];
        if ($model) {
            $facadeParams['--model'] = $model;
        }
        $this->call('call:facade', $facadeParams);

        // 4. Controller（不带端前缀：SuperTextController，端由路径区分）
        $this->call($controllerCommand, [
            'name' => $controllerName,
            '--path' => $path,
            '--model-name' => $modelName,
        ]);
    }

    /**
     * 构建资源类全名（版本号后插 Es 段）
     *
     * 示例：Text\V1\Admin\SuperText + config('custom.version')=V1 -> Text\V1\Es\Admin\SuperText\EsSuperTextResource
     *
     * @param  string  $path
     * @param  string  $modelName
     * @return string
     */
    #[DocParams('构建资源类全名', ['path' => ['type' => 'string', 'note' => '业务路径'], 'modelName' => ['type' => 'string', 'note' => '模型名'], 'return' => ['type' => 'string', 'note' => '资源类全名']])]
    protected function buildResourceName(string $path, string $modelName): string
    {
        // 含模型名段的完整业务路径：Text\V1\Admin\SuperText
        $base = $path ? $path.'\\'.$modelName : $modelName;

        $version = (string) config('custom.version');

        if ($version !== '') {
            $parts = explode('\\', $base);

            // 大小写不敏感匹配版本段（path 中为 V1，config 可能为 v1），找到后在其后插入 Es 段
            $lowerParts = array_map('strtolower', $parts);
            $index = array_search(strtolower($version), $lowerParts, true);

            if ($index !== false) {
                array_splice($parts, $index + 1, 0, 'Es');
                $base = implode('\\', $parts);
            }
        }

        return $base.'\\Es'.$modelName.'Resource';
    }
}
