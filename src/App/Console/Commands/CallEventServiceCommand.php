<?php
/*
 * @Description: 
 * @version: v1
 * @Author: youhujun youhu8888@163.com & xueer 
 * @Date: 2026-05-25 12:58:57
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-09-01 02:50:06
 * @FilePath: \youhu-laravel-api-13d:\wwwroot\PHP\Components\Laravel\youhujun\laravel-fast-api-private\src\App\Console\Commands\CallEventServiceCommand.php
 * Copyright (C) 2026 youhujun & xueer . All rights reserved.
 */
namespace YouHuJun\LaravelExtraBase\App\Console\Commands;

use Illuminate\Console\Command;
use YouHuJun\LaravelExtraBase\App\Attributes\Common\DocNote;
use YouHuJun\LaravelExtraBase\App\Attributes\Common\DocParams;

#[DocNote('调用Event命令')]
class CallEventServiceCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    #[DocNote('命令签名')]
    protected $signature = 'call:event {eventName}';

    /**
     * The console command description.
     *
     * @var string
     */
    #[DocNote('命令描述')]
    protected $description = "call create event and it's listener command ";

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
    #[DocParams('命令交互', ['return' => ['type' => 'void', 'note' => '无返回值']])]
    public function handle()
    {
        //php artisan make:event LaravelFastApi\V1\Admin\System\Permission\UpdateMenuEvent
        $eventName = $this->argument('eventName');

        //php artisan make:listen LaravelFastApi\V1\Admin\System\Permission\UpdateMenuEvent\UpdateMenuLisener

        // 1. 找到最后一个 \ 的位置
        $lastSlashPos = strrpos($eventName, '\\');

        // 2. 截取最后一段: UpdateMenuEvent
        $lastPart = substr($eventName, $lastSlashPos + 1);

        // 3. 原生函数替换: Event → Listener
        $listenerLastPart = str_replace('Event', 'Listener', $lastPart);

        // 4. 拼接最终路径
        $listenerName = $eventName . '\\' . $listenerLastPart;


        $this->call('make:event', [
            'name' => $eventName
        ]);

        $this->call('make:listen', [
            'name' => $listenerName
        ]);
    }
}
