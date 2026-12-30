<?php

/*
 * @Description:
 * @version: v1
 * @Author: youhujun youhu8888@163.com & xueer
 * @Date: 2026-01-19 11:48:09
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-12-28 17:01:07
 * @FilePath: \wwwroot\Components\Laravel\youhujun\laravel-extra-base-youhujun\src\config\helper.php
 * Copyright (C) 2026 youhujun & xueer. All rights reserved.
 */

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
//注解
use YouHuJun\LaravelExtraBase\App\Attributes\Common\DocParams;

if (!function_exists('plog')) {

    #[DocParams('自定义日志记录函数，将数据以JSON格式记录到日志文件', ['data' => ['type' => 'mixed', 'note' => '要记录的数据，可以是任意类型'], 'typeDir' => ['type' => 'string', 'note' => '日志分类目录，默认为common'], 'logFileName' => ['type' => 'string', 'note' => '日志文件名(不含扩展名)，默认为common'], 'return' => ['type' => 'int|false', 'note' => '返回写入的字节数，失败时返回false']])]
    function plog(mixed $data, string $typeDir = 'common', string $logFileName = 'common')
    {
        $dir = storage_path('logs/custom'.DIRECTORY_SEPARATOR.$typeDir. DIRECTORY_SEPARATOR.date("Y-m-d")) . DIRECTORY_SEPARATOR;
        // 竞态安全版 mkdir：并发请求同时首次写日志时，只有一个成功创建目录，另一个 mkdir 会报 "File exists" 警告（被 Laravel 转成 ErrorException）
        if (!is_dir($dir) && !@mkdir($dir, 0777, true) && !is_dir($dir)) {
            throw new \RuntimeException("plog: 无法创建日志目录 {$dir}");
        }
        $file = $dir . $logFileName . ".log";
        // Throwable 不实现 JsonSerializable，直接 json_encode 会变成 {}，这里统一转成可读数组
        $normalize = static function ($value) use (&$normalize) {
            if ($value instanceof \Throwable) {
                return [
                    'class' => get_class($value),
                    'message' => $value->getMessage(),
                    'code' => $value->getCode(),
                    'file' => $value->getFile(),
                    'line' => $value->getLine(),
                    'trace' => $value->getTraceAsString(),
                ];
            }
            if (is_array($value)) {
                foreach ($value as $k => $v) {
                    $value[$k] = $normalize($v);
                }
                return $value;
            }
            return $value;
        };
        $data = $normalize($data);
        $content = date("H:i:s") . " " . json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\r\n";
        return file_put_contents($file, $content, FILE_APPEND);
    }
}

if (!function_exists('convert_to_string')) {

    #[DocParams('将数组、对象或Eloquent模型转换为字符串', ['data' => ['type' => 'mixed', 'note' => '要转换的数据，可以是数组、对象或Eloquent模型'], 'return' => ['type' => 'string', 'note' => '转换后的字符串表示']])]
    function convert_to_string(mixed $data):string
    {
        if ($data instanceof Model || $data instanceof Collection) {
            $data = \serialize($data);
        } else {
            if (\is_array($data) || \is_object($data)) {
                $data = \json_encode($data);
            }
        }

        return $data;
    }
}

if (!function_exists('append_config_item')) {
    #[DocParams('向 PHP 配置文件（return [...] 数组）末尾幂等追加一项配置', ['configFile' => ['type' => 'string', 'note' => '目标文件绝对路径，如 config_path(\'help.php\')'], 'item' => ['type' => 'string', 'note' => '待插入的完整一行，如 "\t\'youhu_publish\'=>env(\'YOUHU_PUBLISH\', true),"'], 'return' => ['type' => 'bool', 'note' => 'true=已插入；false=已存在 / 文件不存在 / 未找到插入点']])]
    function append_config_item(string $configFile, string $item): bool
    {
        if (!is_file($configFile)) {
            return false;
        }

        $content = file_get_contents($configFile);

        // 1. 从待插入项提取 key，用于幂等检测
        if (!preg_match("/['\"]?([A-Za-z0-9_]+)['\"]?\s*=>/", $item, $m)) {
            return false;
        }
        $key = $m[1];

        // 2. 已存在（单/双引号都认）则跳过
        if (str_contains($content, "'{$key}'") || str_contains($content, "\"{$key}\"")) {
            return false;
        }

        // 3. 定位 return 数组结束符 ];（锚定"行首整行就是 ];"，避开注释/字符串里的 ];）
        if (!preg_match('/^([ \t]*)\][ \t]*;[ \t]*\r?$/m', $content, $m, PREG_OFFSET_CAPTURE)) {
            return false;
        }

        // 4. 在 ]; 之前插入新项
        $pos = (int) $m[0][1];
        $content = substr($content, 0, $pos) . $item . "\n" . substr($content, $pos);

        file_put_contents($configFile, $content);
        return true;
    }
}

if (!function_exists('append_env_item')) {
    #[DocParams('向 .env 文件幂等追加配置项', ['detectKey' => ['type' => 'string', 'note' => '用于幂等检测的 key（可带可不带 =），如 APP_VERSION'], 'content' => ['type' => 'string', 'note' => '要追加的内容（可多行、可含注释），如 "#app版本号\nAPP_VERSION=v1"'], 'envFile' => ['type' => 'string', 'note' => 'env 文件路径，默认 base_path(\'.env\')'], 'return' => ['type' => 'bool', 'note' => 'true=已追加；false=已存在 / 文件不存在']])]
    function append_env_item(string $detectKey, string $content, string $envFile = ''): bool
    {
        $envFile = $envFile ?: base_path('.env');

        if (!is_file($envFile)) {
            return false;
        }

        $envContent = file_get_contents($envFile);

        // 容错：去掉可能传入的 =，统一用 key= 检测
        $detectKey = rtrim($detectKey, '=');

        // 检测 key 是否已存在（带 = 号，避开注释里的同名文本）
        if (str_contains($envContent, $detectKey . '=')) {
            return false;
        }

        // 追加：统一前后换行，去掉内容首尾多余换行
        $append = "\n" . trim($content, "\n") . "\n";
        file_put_contents($envFile, $append, FILE_APPEND);

        return true;
    }
}




