<?php

/*
 * @Description:
 * @version: v1
 * @Author: youhujun youhu8888@163.com & xueer
 * @Date: 2026-03-23 17:50:42
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-12-04 07:27:28
 * @FilePath: /wwwroot/Components/Laravel/youhujun/laravel-extra-base-youhujun/src/Publish/config/custom/common/redis/common_redis.php
 * Copyright (C) 2026 youhujun & xueer. All rights reserved.
 *
 * 使用示例:
 *
 *  $redisAdminTokenKey = config('common_redis.admin_token.key');
    $redisAdminKey = config('common_redis.admin.key');
    $redisAdminInfoKey = config('common_redis.admin_info.key');
    $redisAdminRolesKey = config('common_redis.admin_roles.key');

    $redisAdminField = config('common_redis.admin.field');
    $redisAdminInfoField = config('common_redis.admin_info.field');
    $redisAdminRolesField = config('common_redis.admin_roles.field');

    $redisUserTokenKey = config('common_redis.user_token.key');
    $redisUserKey = config('common_redis.user.key');
    $redisUserInfoKey = config('common_redis.user_info.key');
    $redisUserRolesKey = config('common_redis.user_roles.key');

    $redisUserField = config('common_redis.user.field');
    $redisUserInfoField = config('common_redis.user_info.field');
    $redisUserRolesField = config('common_redis.user_roles.field');
 */
return [
    //redis存储时间
    'ttl' => [
        'login' => 12 * 60 * 60,
    ],
    'job' => [
		//#抢不到限流令牌时，最多阻塞等待多久
        'block_number' => env('JOB_BLOCK_NUMBER', 0),
		//#单位时间内，最多允许同时执行多少条同类任务
        'allow_number' => env('JOB_ALLOW_NUMBER', 5),
		//#限流统计周期，单位毫秒。
        'every_number' => env('JOB_EVERY_NUMBER', 2),
    ]
];
