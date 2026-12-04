<?php
/*
 * @Description: 
 * @version: v1
 * @Author: youhujun youhu8888@163.com & xueer 
 * @Date: 2026-12-03 04:28:29
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-12-03 04:34:57
 * @FilePath: /wwwroot/Components/Laravel/youhujun/laravel-extra-base-youhujun/src/App/Console/Commands/CallResourceCommand.php
 * Copyright (C) 2026 youhujun & xueer . All rights reserved.
 */

namespace YouHuJun\LaravelExtraBase\App\Console\Commands;

use Illuminate\Console\Command;
use YouHuJun\LaravelExtraBase\App\Attributes\Common\DocNote;
use YouHuJun\LaravelExtraBase\App\Attributes\Common\DocParams;
use Illuminate\Support\Str;

#[DocNote('调用Resource命令')]
class CallResourceCommand extends Command
{
     /**
     * The name and signature of the console command.
     *
     * @var string
     */
    #[DocNote('命令签名')]
    protected $signature = 'call:resource {resourceName}';

    /**
     * The console command description.
     *
     * @var string
     */
    #[DocNote('命令描述')]
    protected $description = "call create resource and it's collection command ";

    /**
     * Create a new command instance.
     *
     * @return void
     */
    #[DocParams('构造方法', ['return' => ['type' => 'void', 'note' => '无返回值']])]
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    #[DocParams('命令交互', ['return' => ['type' => 'int', 'note' => '失败返回 1，成功返回 0']])]
    public function handle()
    {
        //php artisan make:resource LaravelFastApi\V1\Admin\System\Permission\MenuResource
        $resourceName = $this->argument('resourceName');
		if (!Str::endsWith($resourceName, 'Resource')) {
			$this->error("Resource name must end with 'Resource', e.g. MenuResource");
			return 1; // FAILURE 常量在 Symfony < 4.4 不存在，用数字 1 最兼容
		}

        //php artisan make:resource LaravelFastApi\V1\Admin\System\Permission\MenuCollection

        $collectionName = preg_replace('/Resource$/', 'Collection', $resourceName);


        $this->call('make:resource', [
            'name' => $resourceName
        ]);

        $this->call('make:resource', [
            'name' => $collectionName
        ]);

		return 0;
    }
}
