<?php
/*
 * @Description:
 * @version: v1
 * @Author: youhujun youhu8888@163.com & xueer
 * @Date: 2026-05-27 23:50:08
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-12-03 22:42:57
 * @FilePath: /wwwroot/Components/Laravel/youhujun/laravel-extra-base-youhujun/src/Publish/app/bootstrap/app.php
 * Copyright (C) 2026 youhujun & xueer . All rights reserved.
 */

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Console\Scheduling\Schedule;

//注解
use App\Attributes\Common\DocParams;

if (!function_exists('mysqlBak')) {
    #[DocParams('数据库备份',['schedule'=>['type'=>'\Illuminate\Console\Scheduling\Schedule','note'=>'任务调度器实例'],'return'=>['type'=>'void']])]
    function mysqlBak(Schedule $schedule)
    {
        //测试用 每三分钟
        //$schedule->exec('source {$directiory}/cron/mysql_bak.sh')->everyThreeMinutes()->timezone('Asia/Shanghai');

        //每天凌晨零点40执行数据库备份
        // $schedule->exec('source {$directiory}/cron/mysql_bak.sh')->dailyAt('00:40')->timezone('Asia/Shanghai');
    }
}


if (!function_exists('makeLogAuth')) {
    #[DocParams('设置日志权限任务。每分钟执行一次chmod命令，修改Laravel日志文件的权限，使用Asia/Shanghai时区',['schedule'=>['type'=>'\Illuminate\Console\Scheduling\Schedule','note'=>'任务调度器实例'],'return'=>['type'=>'void']])]
    function makeLogAuth(Schedule $schedule)
    {
        $schedule->exec('chmod -R 777  {$directiory}/storage/')->cron('*/1 * * * *')->timezone('Asia/Shanghai');
    }
}


if (!function_exists('changeLogUserAndGroup')) {
    #[DocParams('设置日志用户和组任务。每分钟执行一次chown命令，修改Laravel日志文件的用户和组，使用Asia/Shanghai时区',['schedule'=>['type'=>'\Illuminate\Console\Scheduling\Schedule','note'=>'任务调度器实例'],'return'=>['type'=>'void']])]
    function changeLogUserAndGroup(Schedule $schedule)
    {

        $schedule->exec('chown root:root {$directiory}/storage/logs/*')->cron('*/1 * * * *')->timezone('Asia/Shanghai');
    }
}
return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withSchedule(function (Schedule $schedule): void {
        //数据库备份
        mysqlBak($schedule);
        //设置日志权限
        makeLogAuth($schedule);
        //修改日志的属主和属组
        changeLogUserAndGroup($schedule);
        
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );
    })->create();
