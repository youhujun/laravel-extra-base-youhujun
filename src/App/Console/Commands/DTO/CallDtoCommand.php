<?php
/*
 * @Description: 
 * @version: v1
 * @Author: youhujun youhu8888@163.com & xueer 
 * @Date: 2026-08-31 15:25:01
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-09-07 02:59:23
 * @FilePath: \youhu-laravel-api-13d:\wwwroot\PHP\Components\Laravel\youhujun\laravel-fast-api-private\src\App\Console\Commands\DTO\CallDtoCommand.php
 * Copyright (C) 2026 youhujun & xueer . All rights reserved.
 */

namespace YouHuJun\LaravelExtraBase\App\Console\Commands\DTO;

use Illuminate\Console\Command;
use Illuminate\Support\Str;
use YouHuJun\LaravelExtraBase\App\Attributes\Common\DocNote;
use YouHuJun\LaravelExtraBase\App\Attributes\Common\DocParams;

#[DocNote('调用DTO全家桶命令')]
class CallDtoCommand extends Command
{
    /**
     * 命令名称
     *
     * @var string
     */
    #[DocNote('命令签名')]
    protected $signature = 'call:dto {dtoName} {--model=}';

    /**
     * 命令描述
     *
     * @var string
     */
    #[DocNote('命令描述')]
    protected $description = "call make:dto with all types (get|add|update|delete|mul_delete|disable|mul_disable|move|default|find)";

    /**
     * DTO 类型与类名前缀映射（贴合 make:dto 的 --type 参数）
     *
     * @var array
     */
    #[DocNote('DTO类型前缀映射表')]
    protected $typePrefixMap = [
        'get' => 'Get',
        'add' => 'Add',
        'update' => 'Update',
        'delete' => 'Delete',
        'mul_delete' => 'MultipleDelete',
		'disable'=>'Disable',
		'mul_disable'=>'MultipleDisabel',
		'move'=>'Move',
        'default' => 'Default',
        'find' => 'Find',
		'list'=>'List',
		'option'=>'Option'
    ];

    #[DocParams('命令交互', ['return' => ['type' => 'void', 'note' => '无返回值']])]
    public function handle()
    {
        $dtoName = $this->argument('dtoName');
        $model = $this->option('model');

        // 拆分为路径与模型名（Test\TestDTO -> path=Test / model-name=Test）
        $segments = explode('\\', str_replace('/', '\\', $dtoName));
        $last = array_pop($segments);
        $path = implode('\\', $segments);

        // model-name 优先取 --model（仅当模型名 != 路径末段时用），否则取末段去 DTO 后缀
        $baseName = $model ?: (Str::endsWith($last, 'DTO') ? substr($last, 0, -3) : $last);

        // 通用变量：模板直接用 {{ path }} / {{ model-name }}
        $commonOptions = ['--path' => $path, '--model-name' => $baseName];

        foreach ($this->typePrefixMap as $type => $prefix) {
            // 前缀只拼在类名前面，路径保持不动（AddTestDTO）
            $className = $prefix.$baseName.'DTO';
            $fullName = $path ? $path.'\\'.$className : $className;

            $this->call('make:dto', array_merge([
                'name' => $fullName,
                '--type' => $type,
            ], $commonOptions));
        }
    }
}
