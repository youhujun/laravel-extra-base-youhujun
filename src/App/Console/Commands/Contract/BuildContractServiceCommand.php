<?php
/*
 * @Description: 
 * @version: v1
 * @Author: youhujun youhu8888@163.com & xueer 
 * @Date: 2026-05-25 12:58:57
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-09-02 06:00:21
 * @FilePath: \youhu-laravel-api-13d:\wwwroot\PHP\Components\Laravel\youhujun\laravel-fast-api-private\src\App\Console\Commands\Contract\BuildContractServiceCommand.php
 * Copyright (C) 2026 youhujun & xueer . All rights reserved.
 */

namespace YouHuJun\LaravelExtraBase\App\Console\Commands\Contract;

use Illuminate\Support\Str;
use Illuminate\Console\GeneratorCommand as Command;
use Symfony\Component\Console\Input\InputOption;
use YouHuJun\LaravelExtraBase\App\Attributes\Common\DocNote;
use YouHuJun\LaravelExtraBase\App\Attributes\Common\DocParams;

//use Illuminate\Console\Command;

#[DocNote('生成ContractService命令')]
class BuildContractServiceCommand extends Command
{
    /**
     *
     * @var string
     */
    #[DocNote('命令名称')]
    protected $name = 'make:contract-service';

    /**
     * @var string
     */
    #[DocNote('命令描述')]
    protected $description = 'Create a new service class implent interface';

    /**
     *
     * @var string
     */
    #[DocNote('生成的类类型')]
    protected $type = 'ContractService';

	
    #[DocParams('获取模版', ['return' => ['type' => 'string', 'note' => 'ContractService模板文件路径']])]
    protected function getStub()
    {
        $stub = null;

        $stub = __DIR__.'/../stubs/contract/contract-service.stub';

        return $stub;
    }

    /**
     * 添加 --base 可选参数
     *
     * @return array
     */
    #[DocParams('添加命令选项', ['return' => ['type' => 'array', 'note' => '命令选项配置']])]
    protected function getOptions()
    {
        return [
            ['base', null, InputOption::VALUE_OPTIONAL, 'Base module name (e.g. Text), auto from name before version if empty'],
        ];
    }

    /**
     * 构建类：替换模板中的 base_module / business_path / contract_name 占位符
     *
     * @param  string  $name
     * @return string
     */
    #[DocParams('构建类', ['name' => ['type' => 'string', 'note' => '类名'], 'return' => ['type' => 'string', 'note' => '替换后的类内容']])]
    protected function buildClass($name)
    {
        $stub = parent::buildClass($name);

        // ContractService平铺结构解析：Text\V1\Admin\SuperText\TextAddSuperTextHandleContratService -> base-module=Text / business-path=Admin\SuperText / contract-name=AddSuperTextHandleContrat
        return str_replace(
            ['{{ base_module }}', '{{ business_path }}', '{{ contract_name }}'],
            [$this->resolveBaseModule(), $this->resolveBusinessPath(), $this->resolveContractName()],
            $stub
        );
    }

    /**
     * 解析基础模块名（base_module）
     *
     * --base 优先；否则取版本号（config('custom.version')，大小写不敏感）前一段
     *
     * 示例：Text\V1\Admin\SuperText\TextAddSuperTextHandleContratService -> Text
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

        // 去掉类名段：Text\V1\Admin\SuperText\TextAddSuperTextHandleContratService -> Text\V1\Admin\SuperText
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
     * 解析业务路径（business_path）：去掉类名段后，版本号之后的路径段
     *
     * 示例：Text\V1\Admin\SuperText\TextAddSuperTextHandleContratService + config('custom.version')=V1 -> Admin\SuperText
     *
     * @return string
     */
    #[DocParams('解析业务路径（business_path）', ['return' => ['type' => 'string', 'note' => '业务路径']])]
    protected function resolveBusinessPath(): string
    {
        // 去掉类名段：Text\V1\Admin\SuperText\TextAddSuperTextHandleContratService -> Text\V1\Admin\SuperText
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
     * 解析路径基础模块（path_base_module）：版本号（config('custom.version')，大小写不敏感）前一段
     *
     * 用于契约名置换：类名自带的模块前缀与路径基础模块一致（不受 --base 影响）
     *
     * 示例：TextTwo\V1\Admin\SuperText\TextTwoAddSuperTextHandleContratService -> TextTwo
     *
     * @return string
     */
    #[DocParams('解析路径基础模块（path_base_module）', ['return' => ['type' => 'string', 'note' => '路径基础模块']])]
    protected function resolvePathBaseModule(): string
    {
        // 去掉类名段：TextTwo\V1\Admin\SuperText\TextTwoAddSuperTextHandleContratService -> TextTwo\V1\Admin\SuperText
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
     * 解析契约名（contract_name）：类名去 Service 后缀后，置换掉路径基础模块前缀
     *
     * 检测：类名必须以路径基础模块开头，否则停止并报错（防止路径与类名前缀不一致）
     *
     * 示例：TextTwoAddSuperTextHandleContratService + path-base-module=TextTwo -> AddSuperTextHandleContrat
     *
     * @return string
     */
    #[DocParams('解析契约名（contract_name）', ['return' => ['type' => 'string', 'note' => '契约名']])]
    protected function resolveContractName(): string
    {
        // 类名末段：TextTwoAddSuperTextHandleContratService
        $segments = explode('\\', str_replace('/', '\\', $this->getNameInput()));
        $className = (string) end($segments);

        // 去掉 Service 后缀：TextTwoAddSuperTextHandleContratService -> TextTwoAddSuperTextHandleContrat
        $className = Str::endsWith($className, 'Service') ? Str::substr($className, 0, -7) : $className;

        // 置换变量：路径基础模块（类名自带前缀，与 --base 无关）
        $pathBaseModule = $this->resolvePathBaseModule();

        // 检测：类名前缀必须与路径基础模块相同，否则停止
        if (!Str::startsWith($className, $pathBaseModule)) {
            $this->error("Contract class [{$className}] does not start with path base module [{$pathBaseModule}], generation stopped.");
            exit(1);
        }

        // 置换：去掉路径基础模块前缀：TextTwoAddSuperTextHandleContrat -> AddSuperTextHandleContrat
        return Str::substr($className, strlen($pathBaseModule));
    }

    #[DocParams('自定义ContractService的命名空间', ['name' => ['type' => 'string', 'note' => '类名(带路径)'], 'return' => ['type' => 'string', 'note' => 'ContractService的命名空间']])]
    protected function qualifyClass($name)
    {
        $name = ltrim($name, '\\/');

        $rootNamespace = $this->rootNamespace();

        if (Str::startsWith($name, $rootNamespace)) {
            return $name;
        }

        $name = str_replace('/', '\\', $name);

        // 兼容已带 Service 后缀的全名（如 TextAddSuperTextHandleContratService），避免重复拼接
        if (!Str::endsWith($name, 'Service')) {
            $name .= 'Service';
        }

        return $this->qualifyClass(
            $this->getDefaultNamespace(trim($rootNamespace, '\\')).'\\'.'Services'.'\\'.'Contract'.'\\'.$name
        );
    }
}
