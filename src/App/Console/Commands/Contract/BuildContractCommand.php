<?php
/*
 * @Description: 
 * @version: v1
 * @Author: youhujun youhu8888@163.com & xueer 
 * @Date: 2026-05-25 12:58:57
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-09-02 06:00:00
 * @FilePath: \youhu-laravel-api-13d:\wwwroot\PHP\Components\Laravel\youhujun\laravel-fast-api-private\src\App\Console\Commands\Contract\BuildContractCommand.php
 * Copyright (C) 2026 youhujun & xueer . All rights reserved.
 */

namespace YouHuJun\LaravelExtraBase\App\Console\Commands\Contract;

use Illuminate\Support\Str;
use Illuminate\Console\GeneratorCommand as Command;
use Symfony\Component\Console\Input\InputOption;
use YouHuJun\LaravelExtraBase\App\Attributes\Common\DocNote;
use YouHuJun\LaravelExtraBase\App\Attributes\Common\DocParams;

#[DocNote('生成Contract命令')]
class BuildContractCommand extends Command
{
   /**
    * @var string
    */
   #[DocNote('命令名称')]
   protected $name = 'make:contract';

    /**
     * @var string
     */
    #[DocNote('命令描述')]
    protected $description = 'Create a new contarct interface';

    /**
     * @var string
     */
    #[DocNote('生成的类类型')]
    protected $type = 'Contract';

    /**
     * Get the stub file for the generator.
     *
     * @return string
     */
    #[DocParams('获取模版', ['return' => ['type' => 'string', 'note' => 'Contract模板文件路径']])]
    protected function getStub()
    {
        $stub = null;

        $stub = __DIR__.'/../stubs/contract/contract.stub';

        return $stub;
    }

    /**
     * 添加 --base / --business 可选参数
     *
     * @return array
     */
    #[DocParams('添加命令选项', ['return' => ['type' => 'array', 'note' => '命令选项配置']])]
    protected function getOptions()
    {
        return [
            ['base', null, InputOption::VALUE_OPTIONAL, 'Base module name (e.g. Text), auto from name before version if empty'],
            ['business', null, InputOption::VALUE_OPTIONAL, 'Business module name (e.g. TextTwo), default YouHuShop if empty'],
        ];
    }

    /**
     * 构建类：替换模板中的 base_module / business_module / business_path 占位符
     *
     * @param  string  $name
     * @return string
     */
    #[DocParams('构建类', ['name' => ['type' => 'string', 'note' => '类名'], 'return' => ['type' => 'string', 'note' => '替换后的类内容']])]
    protected function buildClass($name)
    {
        $stub = parent::buildClass($name);

        // Contract平铺结构解析：Text\V1\Admin\SuperText\AddSuperTextHandleContrat -> base-module=Text / business-module=--business或YouHuShop / business-path=Admin\SuperText
        return str_replace(
            ['{{ base_module }}', '{{ business_module }}', '{{ business_path }}'],
            [$this->resolveBaseModule(), $this->resolveBusinessModule(), $this->resolveBusinessPath()],
            $stub
        );
    }

    /**
     * 解析基础模块名（base_module）
     *
     * --base 优先；否则取版本号（config('custom.version')，大小写不敏感）前一段
     *
     * 示例：Text\V1\Admin\SuperText\AddSuperTextHandleContrat -> Text
     *
     * @return string
     */
    #[DocParams('解析基础模块名（base_module）', ['return' => ['type' => 'string', 'note' => '基础模块名']])]
    protected function resolveBaseModule(): string
    {
        $base = $this->option('base');

        if ($base !== null && $base !== '') {
            return $base;
        }

        // 去掉类名段：Text\V1\Admin\SuperText\AddSuperTextHandleContrat -> Text\V1\Admin\SuperText
        $segments = explode('\\', str_replace('/', '\\', $this->getNameInput()));
        array_pop($segments);

        $version = (string) config('custom.version');

        if ($version !== '') {
            $lowerParts = array_map('strtolower', $segments);
            $index = array_search(strtolower($version), $lowerParts, true);

            if ($index !== false && $index > 0) {
                return $segments[$index - 1];
            }
        }

        // 兜底：没有版本号时取第一段
        return $segments[0] ?? '';
    }

    /**
     * 解析业务模块名（business_module）
     *
     * --business 优先；否则默认 YouHuShop
     *
     * @return string
     */
    #[DocParams('解析业务模块名（business_module）', ['return' => ['type' => 'string', 'note' => '业务模块名']])]
    protected function resolveBusinessModule(): string
    {
        $business = $this->option('business');

        if ($business !== null && $business !== '') {
            return $business;
        }

        return 'YouHuShop';
    }

    /**
     * 解析业务路径（business_path）：去掉类名段后，版本号之后的路径段
     *
     * 示例：Text\V1\Admin\SuperText\AddSuperTextHandleContrat + config('custom.version')=V1 -> Admin\SuperText
     *
     * @return string
     */
    #[DocParams('解析业务路径（business_path）', ['return' => ['type' => 'string', 'note' => '业务路径']])]
    protected function resolveBusinessPath(): string
    {
        // 去掉类名段：Text\V1\Admin\SuperText\AddSuperTextHandleContrat -> Text\V1\Admin\SuperText
        $segments = explode('\\', str_replace('/', '\\', $this->getNameInput()));
        array_pop($segments);

        $version = (string) config('custom.version');

        if ($version !== '') {
            $lowerParts = array_map('strtolower', $segments);
            $index = array_search(strtolower($version), $lowerParts, true);

            if ($index !== false) {
                // 版本号之后的路径段：Admin\SuperText
                $after = array_slice($segments, $index + 1);

                if (count($after) > 0) {
                    return implode('\\', $after);
                }
            }
        }

        // 兜底：没有版本号时返回去掉类名段后的整段路径
        return implode('\\', $segments);
    }

    /**
     * Parse the class name and format according to the root namespace.
     *
     * @param  string  $name
     * @return string
     */
    #[DocParams('自定义Contract的命名空间', ['name' => ['type' => 'string', 'note' => '类名(带路径)'], 'return' => ['type' => 'string', 'note' => 'Contract的命名空间']])]
    protected function qualifyClass($name)
    {
        $name = ltrim($name, '\\/');

        $rootNamespace = $this->rootNamespace();

        if (Str::startsWith($name, $rootNamespace)) {
            return $name;
        }

        $name = str_replace('/', '\\', $name);
       
        return $this->qualifyClass(
            $this->getDefaultNamespace(trim($rootNamespace, '\\')).'\\'.'Contracts'.'\\'.$name
        );
        
    }
}
