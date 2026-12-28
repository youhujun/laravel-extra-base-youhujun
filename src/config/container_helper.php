<?php
/*
 * @Descripttion: 
 * @version: v1
 * @Author: youhujun youhu8888@163.com
 * @Date: 2026-01-03 14:27:54
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-12-28 11:33:11
 * @FilePath: \wwwroot\Components\Laravel\youhujun\laravel-extra-base-youhujun\src\config\container_helper.php
 * Copyright (C) 2026 youhujun. All rights reserved.
 */

use Illuminate\Contracts\Foundation\Application;
use YouHuJun\LaravelExtraBase\App\Attributes\Common\DocParams;

if (!function_exists('resolve_with_validation')) {
    #[DocParams('从容器中解析一个类，并验证它是否实现了指定的接口,主要是为了配合Contract实现组件包业务可插拔',['app'=>['type'=>'Application','note'=>'Laravel应用实例'],'concrete'=>['type'=>'string','note'=>'具体实现类，可为空'],'interface'=>['type'=>'string','note'=>'接口名称'],'default'=>['type'=>'string','note'=>'默认实现类，可为空'],'return'=>['type'=>'mixed','note'=>'解析和验证后的实例'],'throws'=>['type'=>'InvalidArgumentException','note'=>'如果解析的类不实现指定的接口，则抛出此异常']])]
    function resolve_with_validation(Application $app, ?string $concrete, string $interface, ?string $default = null)
    {
        // 1. 如果没有提供具体实现，或者提供的实现不存在，则使用默认实现
        if (empty($concrete) || !class_exists($concrete)) {
            // 如果连默认实现都没有，则无法继续，抛出异常
            if (empty($default) || !class_exists($default)) {
                throw new \InvalidArgumentException("No valid concrete class provided for interface [{$interface}].");
            }
            return $app->make($default);
        }

        // 2. 从容器中解析实例
        $instance = $app->make($concrete);

        // 3. 验证实例是否实现了指定的接口
        if (!$instance instanceof $interface) {
            throw new \InvalidArgumentException(
                "Class [{$concrete}] does not implement the required interface [{$interface}]."
            );
        }

        // 4. 验证通过，返回实例
        return $instance;
    }
}