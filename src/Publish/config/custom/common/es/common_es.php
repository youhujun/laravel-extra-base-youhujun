<?php

/*
 * @Description:
 * @version: v1
 * @Author: youhujun youhu8888@163.com & xueer
 * @Date: 2026-03-17 04:24:24
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-12-06 15:29:07
 * @FilePath: /wwwroot/youhujun.com/auth.youhujun.com/config/custom/common/es/common_es.php
 * Copyright (C) 2026 youhujun & xueer. All rights reserved.
 */

return [
    'host' => env('ES_HOST', 'http://127.0.0.1:9200'),
    'user' => env('ES_USER'),
    'password' => env('ES_PASSWORD'),
    'setting' => [
        'shard_number' => env('ES_SHARD_NUMBER', 1),
        'replicas_number' => env('ES_REPLICAS_NUMBER', 0),
    ],
    'max_result_window' => env('ES_MAX_RESULT_WINDOW', 10000),
    'query_keyword_field_array' => [
         'account_name','album_name','email', 'user_uid', 'admin_uid', 'biz_id', 'shard_key', 'shard_db', 'shard_table', 'status', 'real_auth_status', 'sex', 'user_type', 'is_real_auth', 'deleted_at',
		'created_time', 'updated_time', 'created_at', 'updated_at'
    ]
];
