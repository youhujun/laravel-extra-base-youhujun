<?php
/*
 * @Descripttion: 
 * @version: 
 * @Author: YouHuJun
 * @Date: 2022-02-09 13:42:27
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-12-03 04:33:40
 */

namespace YouHuJun\LaravelExtraBase\App\Console\Commands\Facade;

use Illuminate\Support\Str;
use Illuminate\Console\GeneratorCommand as Command;
use Symfony\Component\Console\Input\InputOption;
use YouHuJun\LaravelExtraBase\App\Attributes\Common\DocNote;
use YouHuJun\LaravelExtraBase\App\Attributes\Common\DocParams;

//use Illuminate\Console\Command;

#[DocNote('生成Facade命令')]
class BuildFacadeCommand extends Command
{

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    #[DocNote('命令名称')]
    protected $name = 'make:facade';

    /**
     * The console command description.
     *
     * @var string
     */
    #[DocNote('命令描述')]
    protected $description = 'Create a new facade class';

    /**
     * The type of class being generated.
     *
     * @var string
     */
    #[DocNote('生成的类类型')]
    protected $type = 'Facade';

    
    #[DocParams('获取模版', ['return' => ['type' => 'string', 'note' => 'Facade模板文件路径']])]
    protected function getStub()
    {
		$type = $this->option('type');
		// 根据 --type 可选参数选择对应模板（贴合 admin-list/admin-tree/phone-list 模板体系）

        if ($type === 'admin-list') {
            return __DIR__.'/../stubs/facade/admin_list_facade.stub';
        }

        if ($type === 'admin-tree') {
            return __DIR__.'/../stubs/facade/admin_tree_facade.stub';
        }

        if ($type === 'phone-list') {
            return __DIR__.'/../stubs/facade/phone_list_facade.stub';
        }

        return __DIR__.'/../stubs/facade.stub';
    }


    #[DocParams('添加命令选项', ['return' => ['type' => 'array', 'note' => '命令选项配置']])]
    protected function getOptions()
    {
        return [
			 ['type', null, InputOption::VALUE_OPTIONAL, 'The facade template type: admin-list|admin-tree|phone-list (default: base)'],
            ['path', null, InputOption::VALUE_OPTIONAL, 'Business path (e.g. Text\V1\Admin), auto from name if empty'],
            ['model-name', null, InputOption::VALUE_OPTIONAL, 'Business model name (e.g. SuperText), auto from name if empty'],
        ];
    }


    #[DocParams('构建类', ['name' => ['type' => 'string', 'note' => '类名'], 'return' => ['type' => 'string', 'note' => '替换后的类内容']])]
    protected function buildClass($name)
    {
        $stub = parent::buildClass($name);

        // Facade平铺结构解析：Tool/V1/Help/LaravelShardEs/ShardEsHelpFacade -> path=Tool/V1/Help/LaravelShardEs / file-name=ShardEsHelp
        return str_replace(
            ['{{ path }}', '{{ file-name }}', '{{ model-name }}'],
            [$this->resolveFacadePath(), $this->resolveFacadeFileName(), $this->resolveFacadeModelName()],
            $stub
        );
    }

    /**
     * 解析业务路径（Facade平铺结构）
     *
     * @return string
     */
    #[DocParams('解析业务路径（Facade平铺结构）', ['return' => ['type' => 'string', 'note' => '业务路径']])]
    protected function resolveFacadePath(): string
    {
        $path = $this->option('path');

        if ($path !== null && $path !== '') {
            return $path;
        }

        // Tool/V1/Help/LaravelShardEs/ShardEsHelpFacade -> Tool/V1/Help/LaravelShardEs（只去掉类名段）
        $segments = explode('\\', str_replace('/', '\\', $this->getNameInput()));
        array_pop($segments);

        return implode('\\', $segments);
    }

    /**
     * 解析文件名（Facade平铺结构）
     *
     * @return string
     */
    #[DocParams('解析文件名（Facade平铺结构）', ['return' => ['type' => 'string', 'note' => '文件名']])]
    protected function resolveFacadeFileName(): string
    {
        // 末段类名：ShardEsHelpFacade / AdminSuperTextFacade
        $segments = explode('\\', str_replace('/', '\\', $this->getNameInput()));
        $className = end($segments);

        // 剥掉 Facade / FacadeService 后缀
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
     * 解析模型名（Facade平铺结构）
     *
     * @return string
     */
    #[DocParams('解析模型名（Facade平铺结构）', ['return' => ['type' => 'string', 'note' => '模型名']])]
    protected function resolveFacadeModelName(): string
    {
        $modelName = $this->option('model-name');

        if ($modelName !== null && $modelName !== '') {
            return $modelName;
        }

        // 未指定 --model-name 时，默认取 file-name
        return $this->resolveFacadeFileName();
    }


    #[DocParams('自定义Facade的命名空间', ['name' => ['type' => 'string', 'note' => '类名(带路径)'], 'return' => ['type' => 'string', 'note' => 'Facade的命名空间']])]
    protected function qualifyClass($name)
    {
        $name = ltrim($name, '\\/');

        $rootNamespace = $this->rootNamespace();

        if (Str::startsWith($name, $rootNamespace)) {
            return $name;
        }

        $name = str_replace('/', '\\', $name);
       
        return $this->qualifyClass(
            $this->getDefaultNamespace(trim($rootNamespace, '\\')).'\\'.'Facades'.'\\'.$name
        );
        
    }

}
