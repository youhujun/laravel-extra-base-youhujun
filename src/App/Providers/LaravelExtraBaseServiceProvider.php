<?php

/*
 * @Descripttion:
 * @version: v1
 * @Author: youhujun 2900976495@qq.com
 * @Date: 2024-02-13 16:10:12
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-12-06 15:38:42
 * @FilePath: /wwwroot/Components/Laravel/youhujun/laravel-extra-base-youhujun/src/App/Providers/LaravelExtraBaseServiceProvider.php
 */

namespace YouHuJun\LaravelExtraBase\App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Config;
use YouHuJun\Tool\App\Facades\V1\Utils\Shard\ShardFacade;
use YouHuJun\Tool\App\Facades\V1\Es\EsFacade;
//注解
use YouHuJun\LaravelExtraBase\App\Attributes\Common\DocNote;
use YouHuJun\LaravelExtraBase\App\Attributes\Common\DocParams;

#[DocNote('Laravel快速API服务提供者，负责配置合并、中间件注册、数据库迁移、SQL日志等核心服务')]
class LaravelExtraBaseServiceProvider extends ServiceProvider
{
    #[DocParams('注册服务，合并配置文件与注册中间件别名', ['return' => ['type' => 'void', 'note' => '']])]
    public function register()
    {
		//合并配置
		$this->mergeConfig();
    }

    #[DocParams('启动服务，设置时间序列化格式、SQL日志、分片配置、中间件分组，执行数据库迁移与自定义命令', ['return' => ['type' => 'void', 'note' => '']])]
    public function boot()
    {
        // 全局设置时间序列化格式为 Y-m-d H:i:s
        Date::serializeUsing(function ($date) {
            return $date->format('Y-m-d H:i:s');
        });

        Schema::defaultStringLength(255);

        //记录sql日志
        $this->logSql();

		if(config('help.laravel_extra_base_publish')){
			 // 全局初始化ShardFacade配置（只执行一次，所有地方复用）
            ShardFacade::setMultiConfig('laravel_extra_base', [
                'db_count' => Config::get('laravel_extra_base.shard.db_count', 1),
                'table_count' => Config::get('laravel_extra_base.shard.table_count', 1),
                'db_prefix' => Config::get('laravel_extra_base.shard.db_prefix', 'ds_'),
                'default_db' => Config::get('laravel_extra_base.shard.default_db', 'ds_0'),
            ]);
		}


		if(config('laravel_extra_base.runing')){
			 // 全局初始化 es
            EsFacade::init(
                config('common_es.host'),
                config('common_es.user'),
                config('common_es.password')
            );

		}

		//注册自定义命令
		$this->registerCommand();

    }

    #[DocParams('记录SQL日志，监听QueryExecuted事件，将SQL语句与绑定参数写入日志文件', ['return' => ['type' => 'void', 'note' => '']])]
    protected function logSql()
    {
        //监听sql
        DB::listen(function (QueryExecuted $query) {
            $sql = $query->sql;
            $bindings = $query->bindings;

            foreach ($bindings as $binding) {
                $processedBinding = match (true) {
                    // 字符串用双引号包裹，避免单引号转义
                    is_string($binding) => "\"" . $binding . "\"",
                    is_bool($binding) => $binding ? '1' : '0',
                    is_null($binding) => 'NULL',
                    // 时间日期也用双引号包裹
                    $binding instanceof \DateTimeInterface => "\"" . $binding->format('Y-m-d H:i:s') . "\"",
                    is_array($binding) => implode(',', array_map(function ($item) {
                        // 数组中的字符串同样用双引号
                        return is_string($item) ? "\"" . $item . "\"" : $item;
                    }, $binding)),
                    default => $binding
                };

                // 替换 SQL 中的 ? 占位符
                $sql = preg_replace('/\?/', $processedBinding, $sql, 1);
            }

            $data = [
                'sql' => $sql,
                'param' => $bindings,
                'time' => $query->time
            ];

            plog(['sqldata' => $data], 'sql', 'sqllog');
        });
    }

	#[DocParams('合并自定义配置文件（custom、youhujun、common、admin、phone）', ['return' => ['type' => 'void', 'note' => '']])]
    protected function mergeConfig()
    {
		//自定义配置文件
		if(config('help.laravel_extra_base_publish')){
			
			$this->mergeConfigFrom(
				config_path('custom/custom.php'),
				'custom',
			);

			//youhujun配置文件
            $this->mergeConfigFrom(
                config_path('custom/laravel-extra-base/laravel_extra_base.php'),
                'laravel_extra_base'
            );

			$this->mergeCommonConfig();
			$this->mergeAdminConfig();
			$this->mergePhoneConfig();
		}

		
        
		
        
    }

	#[DocParams('合并通用配置文件（common、contract、es、redis、code、event等）', ['return' => ['type' => 'void', 'note' => '']])]
    protected function mergeCommonConfig()
    {
        //common配置文件
        $this->mergeConfigFrom(
            config_path('custom/common/common.php'),
            'common'
        );

        $this->mergeConfigFrom(
            config_path('custom/common/contract/common_contract.php'),
            'common_contract'
        );

		//es
		$this->mergeConfigFrom(
            config_path('custom/common/es/common_es.php'),
            'common_es'
        );

        //redis
        $this->mergeConfigFrom(
            config_path('custom/common/redis/common_redis.php'),
            'common_redis'
        );

        //错误码
        $this->mergeConfigFrom(
            config_path('custom/common/code/common_code.php'),
            'common_code'
        );

		//自定义验证规则错误码
        $this->mergeConfigFrom(
            config_path('custom/common/code/rule_code.php'),
            'rule_code'
        );


        //api的url
        $this->mergeCommonApiConfig();
    }

    #[DocParams('合并微服务API URL配置（youhubase、youhu、youhushop、xuehu）', ['return' => ['type' => 'void', 'note' => '']])]
    protected function mergeCommonApiConfig()
    {
        $this->mergeConfigFrom(
            config_path('custom/common/api/youhubase.php'),
            'youhubase_api_url'
        );

        $this->mergeConfigFrom(
            config_path('custom/common/api/youhu.php'),
            'youhu_api_url'
        );

        $this->mergeConfigFrom(
            config_path('custom/common/api/youhushop.php'),
            'youhushop_api_url'
        );

        $this->mergeConfigFrom(
            config_path('custom/common/api/xuehu.php'),
            'xuehu_api_url'
        );
    }

    #[DocParams('合并后台配置文件（code、event）', ['return' => ['type' => 'void', 'note' => '']])]
    protected function mergeAdminConfig()
    {
        //后台错误码
        //整合
        $this->mergeConfigFrom(
            config_path('custom/common/code/admin_code.php'),
            'admin_code'
        );
    }

    #[DocParams('合并手机端配置文件（code、event）', ['return' => ['type' => 'void', 'note' => '']])]
    protected function mergePhoneConfig()
    {
        //手机错误码
        $this->mergeConfigFrom(
            config_path('custom/common/code/phone_code.php'),
            'phone_code'
        );
    }


    #[DocParams('注册自定义Artisan命令（BuildFacade、BuildDTO等）', ['return' => ['type' => 'void', 'note' => '']])]
    protected function registerCommand()
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
				\YouHuJun\LaravelExtraBase\App\Console\Commands\Controller\BuildAdminControllerCommand::class,
				\YouHuJun\LaravelExtraBase\App\Console\Commands\Controller\BuildPhoneControllerCommand::class,
                \YouHuJun\LaravelExtraBase\App\Console\Commands\Facade\BuildFacadeCommand::class,
                \YouHuJun\LaravelExtraBase\App\Console\Commands\Facade\BuildFacadeServiceCommand::class,
                \YouHuJun\LaravelExtraBase\App\Console\Commands\Facade\CallFacadeServiceCommand::class,
				\YouHuJun\LaravelExtraBase\App\Console\Commands\Contract\BuildContractCommand::class,
                \YouHuJun\LaravelExtraBase\App\Console\Commands\Contract\BuildContractServiceCommand::class,
                \YouHuJun\LaravelExtraBase\App\Console\Commands\Contract\CallContractCommand::class,
				\YouHuJun\LaravelExtraBase\App\Console\Commands\DTO\BuildDTOCommand::class,
				\YouHuJun\LaravelExtraBase\App\Console\Commands\DTO\CallDtoCommand::class,
                \YouHuJun\LaravelExtraBase\App\Console\Commands\CallEventServiceCommand::class,
                \YouHuJun\LaravelExtraBase\App\Console\Commands\CallResourceCommand::class,
				\YouHuJun\LaravelExtraBase\App\Console\Commands\CallApiCommand::class,
				\YouHuJun\LaravelExtraBase\App\Console\Commands\PerfecrtEnvCommand::class,
            ]);
        }
    }
}
