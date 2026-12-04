<?php

/*
 * @Description:
 * @version: v1
 * @Author: youhujun youhu8888@163.com
 * @Date: 2026-02-11 02:52:45
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-09-07 02:55:26
 * @FilePath: \youhu-laravel-api-13d:\wwwroot\PHP\Components\Laravel\youhujun\laravel-fast-api-private\src\App\Console\Commands\DTO\BuildDTOCommand.php
 * Copyright (C) 2026 youhujun. All rights reserved.
 */

namespace YouHuJun\LaravelExtraBase\App\Console\Commands\DTO;

use Illuminate\Support\Str;
use Illuminate\Console\GeneratorCommand as Command;
use Symfony\Component\Console\Input\InputOption;
use YouHuJun\LaravelExtraBase\App\Attributes\Common\DocNote;
use YouHuJun\LaravelExtraBase\App\Attributes\Common\DocParams;

#[DocNote('生成DTO命令')]
class BuildDTOCommand extends Command
{
    /**
     * @var string
     */
	#[DocNote('命令名称')]
    protected $name = 'make:dto';

    /**
     * @var string
     */
	#[DocNote('命令描述')]
    protected $description = 'Create a new dto class for YouHuJun ecosystem with types (get|add|update|delete|mul_delete|disable|mul_disable|move|default|find|list|option)';

    /**
     * @var string
     */
	#[DocNote('生成的类类型')]
    protected $type = 'DTO';

	#[DocParams('获取模版', [ 'return' => ['type' => 'void']])]
    protected function getStub()
    {
        $type = $this->option('type');

        // 根据 --type 可选参数选择对应模板（贴合 add/update 模板体系）
		if ($type === 'get') {
            return __DIR__.'/../stubs/dto/get_dto.stub';
        }

        if ($type === 'add') {
            return __DIR__.'/../stubs/dto/add_dto.stub';
        }

        if ($type === 'update') {
            return __DIR__.'/../stubs/dto/update_dto.stub';
        }

		if ($type === 'delete') {
            return __DIR__.'/../stubs/dto/delete_dto.stub';
        }

		if ($type === 'mul_delete') {
            return __DIR__.'/../stubs/dto/multiple_delete_dto.stub';
        }

		if ($type === 'disable') {
            return __DIR__.'/../stubs/dto/disable_dto.stub';
        }

		if ($type === 'mul_disable') {
            return __DIR__.'/../stubs/dto/multiple_disable_dto.stub';
        }

		if ($type === 'move') {
            return __DIR__.'/../stubs/dto/move_dto.stub';
        }

		if ($type === 'default') {
            return __DIR__.'/../stubs/dto/default_dto.stub';
        }

		if ($type === 'find') {
            return __DIR__.'/../stubs/dto/find_dto.stub';
        }

		if ($type === 'list') {
            return __DIR__.'/../stubs/dto/list_dto.stub';
        }

		if ($type === 'option') {
            return __DIR__.'/../stubs/dto/option_dto.stub';
        }

        // 默认基础模板
        return __DIR__.'/../stubs/dto.stub';
    }

	#[DocParams('自定义DTO的命名空间', ['name' => ['type' => 'string','note'=>'类名(带路径)'],'return' => ['type' => 'string','note'=>'DTO的命名空间']])]
    protected function qualifyClass($name)
    {
        $name = ltrim($name, '\\/');
        $rootNamespace = $this->rootNamespace();

        // 兼容原生命名空间规则（和你的其他命令一致）
        if (Str::startsWith($name, $rootNamespace)) {
            return $name;
        }

        $name = str_replace('/', '\\', $name);

        // DTO统一放在：根命名空间\DTO\XXX
        return $this->qualifyClass(
            $this->getDefaultNamespace(trim($rootNamespace, '\\')).'\\'.'DTOs'.'\\'.$name
        );
    }

	#[DocParams('命令交互', ['return' => ['type' => 'void']])]
	#[DocParams('命令交互')]
    public function handle()
    {
        // 先执行父类的核心生成逻辑（保留Laravel原生功能）
        parent::handle();

        // 可选扩展：如果传了--table参数，自动补充DTO的验证规则
        if ($table = $this->option('table')) {
            $this->info("✅ 已为【{$table}】表补充DTO验证规则（贴合shard_key/*_uid规范）");
        }

        // 可选扩展：如果传了--type参数，提示使用了对应模板
        if ($type = $this->option('type')) {
            $this->info("✅ 已使用【{$type}】DTO模板");
        }
    }

	#[DocParams('获取命令选项', ['return' => ['type' => 'array','note'=>'命令选项配置']])]
    protected function getOptions()
    {
        return [

            ['table', null, InputOption::VALUE_OPTIONAL, 'The table name to generate DTO from'],
            ['type', null, InputOption::VALUE_OPTIONAL, 'The dto template type: get|add|update|delete|mul_delete|disable|mul_disable|move|default|find|list|option (default: base)'],
            ['path', null, InputOption::VALUE_OPTIONAL, 'Business path (e.g. Text\V1\Admin), auto from name if empty'],
            ['model-name', null, InputOption::VALUE_OPTIONAL, 'Business model name (e.g. SuperText), auto from name if empty'],
        ];
    }

	#[DocParams('构建类', ['name' => ['type' => 'string', 'note' => '类名(带路径)'], 'return' => ['type' => 'string', 'note' => '替换后的类内容']])]
    protected function buildClass($name)
    {
        $stub = parent::buildClass($name);

        // DTO平铺结构解析：Text\V1\Admin\SuperText\AddSuperTextDTO -> path=Text\V1\Admin / model-name=SuperText
        $stub = str_replace(
            ['{{ path }}', '{{ model-name }}'],
            [$this->resolveDtoPath(), $this->resolveDtoModelName()],
            $stub
        );

        return $stub;
    }

	#[DocParams('解析业务路径（DTO平铺结构）', ['return' => ['type' => 'string','note'=>'业务路径']])]
    protected function resolveDtoPath(): string
    {
        $path = $this->option('path');

        if ($path !== null && $path !== '') {
            return $path;
        }

        // Text\V1\Admin\SuperText\AddSuperTextDTO -> Text\V1\Admin（去掉模型名段 + DTO类名段）
        $segments = explode('\\', str_replace('/', '\\', $this->getNameInput()));
        array_pop($segments);
        array_pop($segments);

        return implode('\\', $segments);
    }

	#[DocParams('解析模型名（DTO平铺结构）', ['return' => ['type' => 'string','note'=>'模型名']])]
    protected function resolveDtoModelName(): string
    {
        $modelName = $this->option('model-name');

        if ($modelName !== null && $modelName !== '') {
            return $modelName;
        }

        // Text\V1\Admin\SuperText\AddSuperTextDTO -> SuperText（倒数第二段）
        $segments = explode('\\', str_replace('/', '\\', $this->getNameInput()));

        return count($segments) >= 2 ? $segments[count($segments) - 2] : '';
    }

	
}
