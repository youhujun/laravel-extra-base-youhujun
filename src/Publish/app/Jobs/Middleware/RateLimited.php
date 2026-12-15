<?php

/*
 * @Descripttion:
 * @version: v1
 * @Author: youhujun 2900976495@qq.com
 * @Date: 2024-05-05 16:00:47
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-07-14 13:52:27
 * @FilePath: \youhu-laravel-api-13\app\Jobs\Middleware\RateLimited.php
 */

namespace App\Jobs\Middleware;

use Illuminate\Support\Facades\Redis;
//注解
use App\Attributes\Common\DocNote;
use App\Attributes\Common\DocParams;

#[DocNote('redis中间件')]
class RateLimited
{
	#[DocParams('让队列任务慢慢执行', ['job' => ['type' => 'mixed','note'=>'队列任务'],'next' => ['type' => 'callable','note'=>'下一个任务'],'return' => ['type' => 'mixed']])]
    public function handle(mixed $job, callable $next)
    {
        $key = 'rate_limit_' . get_class($job);

		
		//抢不到限流令牌时，最多阻塞等待多久，超时直接 release 延迟重试
        $block_number = (int)config('common_redis.job.block_number');
		//单位时间内，最多允许同时执行多少条同类任务
        $allow_number = (int)config('common_redis.job.allow_number');
		//限流统计周期，单位毫秒。比如 every (60000) = 1 分钟一个周期
        $every_number = (int)config('common_redis.job.every_number');

        Redis::throttle($key)
            ->block($block_number)->allow($allow_number)->every($every_number)
            ->then(function () use ($job, $next) {
                // 获取锁 ...
                $next($job);
            }, function () use ($job) {
                // 无法获取锁 ...

                $job->release(2);
            });
    }
}
