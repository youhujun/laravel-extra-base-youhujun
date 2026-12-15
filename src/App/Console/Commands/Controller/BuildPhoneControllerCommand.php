<?php

namespace YouHuJun\LaravelExtraBase\App\Console\Commands\Controller;

use Illuminate\Support\Str;
use Illuminate\Console\GeneratorCommand as Command;
use Symfony\Component\Console\Input\InputOption;
use YouHuJun\LaravelExtraBase\App\Attributes\Common\DocNote;
use YouHuJun\LaravelExtraBase\App\Attributes\Common\DocParams;

#[DocNote('生成Phone控制器命令')]
class BuildPhoneControllerCommand extends Command
{

    /**
     * 命令名称
     *
     * @var string
     */
    #[DocNote('命令名称')]
    protected $name = 'make:phone-controller';

    /**
     * 命令描述
     *
     * @var string
     */
    #[DocNote('命令描述')]
    protected $description = 'Build phone controller command';

    /**
     * 生成的类类型
     *
     * @var string
     */
    #[DocNote('生成的类类型')]
    protected $type = 'Controller';

    /**
     * 获取控制器模板文件（phone 端专用）
     *
     * @return string
     */
    #[DocParams('获取模版', ['return' => ['type' => 'string', 'note' => 'Phone控制器模板文件路径']])]
    protected function getStub()
    {
        return __DIR__.'/../stubs/controller/phone_controller.stub';
    }

    /**
     * 自定义控制器的命名空间（贴合你的分层规范）
     *
     * @param  string  $name
     * @return string
     */
    #[DocParams('自定义Phone控制器的命名空间', ['name' => ['type' => 'string', 'note' => '类名(带路径)'], 'return' => ['type' => 'string', 'note' => 'Phone控制器的命名空间']])]
    protected function qualifyClass($name)
    {
        $name = ltrim($name, '\\/');
        $rootNamespace = $this->rootNamespace();

        // 兼容原生命名空间规则（和你的其他命令一致）
        if (Str::startsWith($name, $rootNamespace)) {
            return $name;
        }

        $name = str_replace('/', '\\', $name);

        // 控制器统一放在：根命名空间\Http\Controllers\XXX
        return $this->qualifyClass(
            $this->getDefaultNamespace(trim($rootNamespace, '\\')).'\\'.'Http'.'\\'.'Controllers'.'\\'.$name
        );
    }

    /**
     * 添加 --dto-namespace / --dto-base-class 可选参数（由 call:api 传入，用于模板 DTO use 段替换）
     *
     * @return array
     */
    #[DocParams('添加命令选项', ['return' => ['type' => 'array', 'note' => '命令选项配置']])]
    protected function getOptions()
    {
        return [
            ['path', null, InputOption::VALUE_OPTIONAL, 'Business path (e.g. Text\V1\Phone), auto from name if empty'],
            ['model-name', null, InputOption::VALUE_OPTIONAL, 'Business model name (e.g. SuperText), auto from name if empty'],
        ];
    }

    /**
     * 构建类：替换模板中的 path / model-name 占位符（平铺结构内联解析）
     *
     * @param  string  $name
     * @return string
     */
    #[DocParams('构建类', ['name' => ['type' => 'string', 'note' => '类名'], 'return' => ['type' => 'string', 'note' => '替换后的类内容']])]
    protected function buildClass($name)
    {
        $stub = parent::buildClass($name);

        // Phone控制器平铺结构解析：Text\V1\Phone\SuperText\SuperTextController -> path=Text\V1\Phone / model-name=SuperText

        return str_replace(
            ['{{ path }}', '{{ model-name }}',],
            [$this->resolveControllerPath(), $this->resolveControllerModelName()],
            $stub
        );
    }

    /**
     * 解析业务路径（Controller平铺结构）
     *
     * @return string
     */
    #[DocParams('解析业务路径（Controller平铺结构）', ['return' => ['type' => 'string', 'note' => '业务路径']])]
    protected function resolveControllerPath(): string
    {
        $path = $this->option('path');

        if ($path !== null && $path !== '') {
            return $path;
        }

        // Text\V1\Phone\SuperText\SuperTextController -> Text\V1\Phone（去掉模型名段 + Controller类名段）
        $segments = explode('\\', str_replace('/', '\\', $this->getNameInput()));
        array_pop($segments);
        array_pop($segments);

        return implode('\\', $segments);
    }

    /**
     * 解析模型名（Controller平铺结构）
     *
     * @return string
     */
    #[DocParams('解析模型名（Controller平铺结构）', ['return' => ['type' => 'string', 'note' => '模型名']])]
    protected function resolveControllerModelName(): string
    {
        $modelName = $this->option('model-name');

        if ($modelName !== null && $modelName !== '') {
            return $modelName;
        }

        // Text\V1\Phone\SuperText\SuperTextController -> SuperText（倒数第二段）
        $segments = explode('\\', str_replace('/', '\\', $this->getNameInput()));

        return count($segments) >= 2 ? $segments[count($segments) - 2] : '';
    }
}
