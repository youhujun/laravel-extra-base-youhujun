<?php

/*
 * @Description:
 * @version: v1
 * @Author: youhujun youhu8888@163.com & xueer
 * @Date: 2025-10-16 11:39:21
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-12-05 20:51:30
 * @FilePath: /wwwroot/Components/Laravel/youhujun/laravel-extra-base-youhujun/src/Publish/config/custom/laravel-extra-base/laravel_extra_base.php
 * Copyright (C) 2026 youhujun & xueer. All rights reserved.
 */

return [
    //是否是开发模式
    'develop_mode' => env('LARAVEL_EXTRA_BASE_DEVELOP_MODE', false),
    //组件包项目是否运行
    'runing' => env('LARAVEL_EXTRA_BASE_RUNING', false),
    //是否是微服务
    'is_ms' => env('LARAVEL_EXTRA_BASE_MS', false),
    //数据库连接
    'db_connection' => env('DB_CONNECTION', 'ds_0'),
    //雪花id机器配置
    'snowflake_machine_id' => env('LARAVEL_EXTRA_BASE_SNOWFLAKE_MACHINE_ID', 1),

    // 分片配置（和ShardFacade的setConfig规则完全对齐）
    'shard' => [
        'db_count' => env('LARAVEL_EXTRA_BASE_SHARD_DB_COUNT', 1),       // 分库数（工具包默认1）
        'table_count' => env('LARAVEL_EXTRA_BASE_SHARD_TABLE_COUNT', 1), // 分表数（工具包默认1）
        'db_prefix' => env('LARAVEL_EXTRA_BASE_SHARD_DB_PREFIX', 'ds_'), // 库前缀（工具包默认ds_）
        'default_db' => env('LARAVEL_EXTRA_BASE_SHARD_DEFAULT_DB', 'ds_0'), // 默认库
    ],

];
