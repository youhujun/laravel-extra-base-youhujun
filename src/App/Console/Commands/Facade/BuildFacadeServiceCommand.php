<?php

/*
 * @Descripttion:
 * @version:
 * @Author: YouHuJun
 * @Date: 2022-02-09 13:42:27
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-09-01 15:58:24
 */

namespace YouHuJun\LaravelExtraBase\App\Console\Commands\Facade;

use Illuminate\Support\Str;
use Illuminate\Console\GeneratorCommand as Command;
use Symfony\Component\Console\Input\InputOption;
use YouHuJun\LaravelExtraBase\App\Attributes\Common\DocNote;
use YouHuJun\LaravelExtraBase\App\Attributes\Common\DocParams;

//use Illuminate\Console\Command;

#[DocNote('生成FacadeService命令')]
class BuildFacadeServiceCommand extends Command
{

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    #[DocNote('命令名称')]
    protected $name = 'make:facade-service';

    /**
     * The console command description.
     *
     * @var string
     */
    #[DocNote('命令描述')]
    protected $description = 'Create a new service class';

    /**
     * The type of class being generated.
     *
     * @var string
     */
    #[DocNote('生成的类类型')]
    protected $type = 'FacadeService';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    /* public function __construct()
    {
        parent::__construct();
    } */

    /**
     * Execute the console command.
     *
     * @return mixed
     */



    #[DocParams('获取模版', ['return' => ['type' => 'string', 'note' => 'FacadeService模板文件路径']])]
    protected function getStub()
    {
        $type = $this->option('type');

        // 根据 --type 可选参数选择对应模板（贴合 admin-list/admin-tree/phone-list 模板体系）
        if ($type === 'admin-list') {
            return __DIR__.'/../stubs/service/admin_list_service.stub';
        }

        if ($type === 'admin-tree') {
            return __DIR__.'/../stubs/service/admin_tree_service.stub';
        }

        if ($type === 'phone-list') {
            return __DIR__.'/../stubs/service/phone_list_service.stub';
        }

        // 默认基础模板
        return __DIR__.'/../stubs/service.stub';
    }


    #[DocParams('添加命令选项', ['return' => ['type' => 'array', 'note' => '命令选项配置']])]
    protected function getOptions()
    {
        return [
            ['type', null, InputOption::VALUE_OPTIONAL, 'The service template type: admin-list|admin-tree|phone-list (default: base)'],
            ['path', null, InputOption::VALUE_OPTIONAL, 'Business path (e.g. Text\V1\Admin), auto from name if empty'],
            ['model-name', null, InputOption::VALUE_OPTIONAL, 'Business model name (e.g. SuperText), auto from name if empty'],
        ];
    }


    #[DocParams('构建类', ['name' => ['type' => 'string', 'note' => '类名'], 'return' => ['type' => 'string', 'note' => '替换后的类内容']])]
    protected function buildClass($name)
    {
        $stub = parent::buildClass($name);

        // FacadeService平铺结构解析：Tool/V1/Help/LaravelShardEs/ShardEsHelpFacadeService -> path=Tool/V1/Help/LaravelShardEs / file-name=ShardEsHelp
        return str_replace(
            ['{{ path }}', '{{ file-name }}', '{{ model-name }}', '{{ resource-path }}', '{{ lower-case-model }}'],
            [
                $this->resolveFacadeServicePath(),
                $this->resolveFacadeServiceFileName(),
                $this->resolveFacadeServiceModelName(),
                $this->resolveResourcePath(),
                $this->resolveLowerCaseModel(),
            ],
            $stub
        );
    }

    /**
     * 解析业务路径（FacadeService平铺结构）
     *
     * @return string
     */
    #[DocParams('解析业务路径（FacadeService平铺结构）', ['return' => ['type' => 'string', 'note' => '业务路径']])]
    protected function resolveFacadeServicePath(): string
    {
        $path = $this->option('path');

        if ($path !== null && $path !== '') {
            return $path;
        }

        // Tool/V1/Help/LaravelShardEs/ShardEsHelpFacadeService -> Tool/V1/Help/LaravelShardEs（只去掉类名段）
        $segments = explode('\\', str_replace('/', '\\', $this->getNameInput()));
        array_pop($segments);

        return implode('\\', $segments);
    }

    /**
     * 解析文件名（FacadeService平铺结构）
     *
     * @return string
     */
    #[DocParams('解析文件名（FacadeService平铺结构）', ['return' => ['type' => 'string', 'note' => '文件名']])]
    protected function resolveFacadeServiceFileName(): string
    {
        // 末段类名：ShardEsHelpFacadeService / AdminSuperTextFacadeService
        $segments = explode('\\', str_replace('/', '\\', $this->getNameInput()));
        $className = end($segments);

        // 剥掉 FacadeService / Facade 后缀
        $fileName = $className;
        foreach (['FacadeService', 'Facade'] as $suffix) {
            if (Str::endsWith($fileName, $suffix)) {
                $fileName = substr($fileName, 0, -strlen($suffix));
                break;
            }
        }

        // 剥掉 Admin / Phone 前缀
        foreach (['Admin', 'Phone'] as $prefix) {
            if (Str::startsWith($fileName, $prefix)) {
                $fileName = substr($fileName, strlen($prefix));
                break;
            }
        }

        return $fileName;
    }

    /**
     * 解析模型名（FacadeService平铺结构）
     *
     * @return string
     */
    #[DocParams('解析模型名（FacadeService平铺结构）', ['return' => ['type' => 'string', 'note' => '模型名']])]
    protected function resolveFacadeServiceModelName(): string
    {
        $modelName = $this->option('model-name');

        if ($modelName !== null && $modelName !== '') {
            return $modelName;
        }

        // 未指定 --model-name 时，默认取 file-name
        return $this->resolveFacadeServiceFileName();
    }

    /**
     * 解析资源路径（resource-path）：基于 path + model-name，在版本号段后插入 Es
     *
     * 示例：Text\V1\Admin\SuperText + config('custom.version')=V1 -> Text\V1\Es\Admin\SuperText
     *
     * @return string
     */
    #[DocParams('解析资源路径（resource-path）', ['return' => ['type' => 'string', 'note' => '资源路径']])]
    protected function resolveResourcePath(): string
    {
        // 含模型名段的完整业务路径：Text\V1\Admin\SuperText
        $base = $this->resolveFacadeServicePath().'\\'.$this->resolveFacadeServiceModelName();

        $version = (string) config('custom.version');

        if ($version !== '') {
            $parts = explode('\\', $base);

            // 大小写不敏感匹配版本段（path 中为 V1，config 可能为 v1），找到后在其后插入 Es 段
            $lowerParts = array_map('strtolower', $parts);
            $index = array_search(strtolower($version), $lowerParts, true);

            if ($index !== false) {
                array_splice($parts, $index + 1, 0, 'Es');

                return implode('\\', $parts);
            }
        }

        return $base;
    }

    /**
     * 解析首字母小写的模型名（lower-case-model）
     *
     * 示例：SuperText -> superText（用于模板中变量/路由等首字母小写的场景）
     *
     * @return string
     */
    #[DocParams('解析首字母小写的模型名（lower-case-model）', ['return' => ['type' => 'string', 'note' => '首字母小写的模型名']])]
    protected function resolveLowerCaseModel(): string
    {
        return lcfirst($this->resolveFacadeServiceModelName());
    }


    #[DocParams('自定义FacadeService的命名空间', ['name' => ['type' => 'string', 'note' => '类名(带路径)'], 'return' => ['type' => 'string', 'note' => 'FacadeService的命名空间']])]
    protected function qualifyClass($name)
    {
        $name = ltrim($name, '\\/');

        $rootNamespace = $this->rootNamespace();

        if (Str::startsWith($name, $rootNamespace)) {
            return $name;
        }

        $name = str_replace('/', '\\', $name);

        // 兼容已带 Service 后缀的全名（如 AdminSuperTextFacadeService），避免重复拼接
        if (!Str::endsWith($name, 'Service')) {
            $name .= 'Service';
        }

        return $this->qualifyClass(
            $this->getDefaultNamespace(trim($rootNamespace, '\\')).'\\'.'Services'.'\\'.'Facade'.'\\'.$name
        );
    }

}
