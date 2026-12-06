<?php
/*
 * @Description: 
 * @version: v1
 * @Author: youhujun youhu8888@163.com & xueer 
 * @Date: 2026-12-03 04:28:29
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-12-06 15:44:55
 * @FilePath: /wwwroot/Components/Laravel/youhujun/laravel-extra-base-youhujun/src/App/Console/Commands/PerfecrtEnvCommand.php
 * Copyright (C) 2026 youhujun & xueer . All rights reserved.
 */

namespace YouHuJun\LaravelExtraBase\App\Console\Commands;

use Illuminate\Console\Command;
use YouHuJun\LaravelExtraBase\App\Attributes\Common\DocNote;
use YouHuJun\LaravelExtraBase\App\Attributes\Common\DocParams;

#[DocNote('调用Resource命令')]
class PerfecrtEnvCommand extends Command
{
     /**
     * The name and signature of the console command.
     *
     * @var string
     */
    #[DocNote('命令签名')]
    protected $signature = 'laravel_extra_base:config';

    /**
     * The console command description.
     *
     * @var string
     */
    #[DocNote('命令描述')]
    protected $description = "Complete the configuration file of the environment and config";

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

		$configFile = config_path('help.php');

		if(is_file($configFile)) {
			$this->perfect_env();
			$this->perfect_config();
        }

    }

	#[DocParams('完善环境配置', ['return' => ['type' => 'void', 'note' => '']])]
	protected function perfect_env()
	{
		$envContent = file_get_contents(base_path('.env'));

		if (!str_contains($envContent, 'APP_VERSION=')){
				$append = <<<'ENV'

				#开始自定义配置

				#app版本号
				APP_VERSION=v1
				#手机端websocket通信端口号
				WEBSOCKET_PORT=8080
				ENV;

				file_put_contents(base_path('.env'), "\n", FILE_APPEND);
				file_put_contents(base_path('.env'), $append, FILE_APPEND);
				file_put_contents(base_path('.env'), "\n", FILE_APPEND);
				$this->info('es配置已追加');

		}else{
			$this->info('es配置已存在');
		}

		if (!str_contains($envContent, 'APP_TIMEZONE=')){
				$append = <<<'ENV'

				#app配置
				APP_TIMEZONE=Asia/Shanghai
				APP_FAKER_LOCALE=zh_CN
				ASSET_URL=
				ENV;

				file_put_contents(base_path('.env'), "\n", FILE_APPEND);
				file_put_contents(base_path('.env'), $append, FILE_APPEND);
				file_put_contents(base_path('.env'), "\n", FILE_APPEND);
				$this->info('es配置已追加');

		}else{
			$this->info('es配置已存在');
		}

		if (!str_contains($envContent, 'DATABASE_URL=')){
				$append = <<<'ENV'
				#database配置
				#mysql
				DATABASE_URL=null
				DB_SOCKET=''
				DB_PREFIX='yh_'
				DB_STRICT=false
				DB_ENGINE=InnoDB

				# ds_0配置（和mysql一致）
				DB_URL_DS_0=
				DB_HOST_DS_0=${DB_HOST}
				DB_PORT_DS_0=${DB_PORT}
				DB_DATABASE_DS_0=${DB_DATABASE}
				DB_USERNAME_DS_0=${DB_USERNAME}
				DB_PASSWORD_DS_0=${DB_PASSWORD}
				DB_SOCKET_DS_0=${DB_SOCKET}
				ENV;
				file_put_contents(base_path('.env'), "\n", FILE_APPEND);
				file_put_contents(base_path('.env'), $append, FILE_APPEND);
				file_put_contents(base_path('.env'), "\n", FILE_APPEND);
				$this->info('数据库配置已追加');

		}else{
			$this->info('数据库配置已存在');
		}

		if (!str_contains($envContent, 'REDIS_CLUSTER=')){
				$append = <<<'ENV'

				#redis
				REDIS_CLUSTER=redis
				REDIS_PREFIX=yh_
				REDIS_URL=
				REDIS_DB=0
				REDIS_CACHE_DB=1
				#redis客户端
				REDIS_CLIENT=phpredis
				#queue
				#这里对应的是database下面的redis 驱动
				REDIS_QUEUE_CONNECTION=queue
				#默认的redis队列名称
				REDIS_QUEUE=queue
				#默认的redis任务队列名称
				REDIS_QUEUE_JOB=job
				#这里对应的是database下面的redis 驱动
				REDIS_BROADCAST_CONNECTION=broadcast
				ENV;

				file_put_contents(base_path('.env'), "\n", FILE_APPEND);
				file_put_contents(base_path('.env'), $append, FILE_APPEND);
				file_put_contents(base_path('.env'), "\n", FILE_APPEND);
				$this->info('redis配置已追加');

		}else{
			$this->info('redis配置已存在');
		}

		if (!str_contains($envContent, 'ES_HOST=')){
				$append = <<<'ENV'

				# elasticsearch配置
				ES_HOST=http://172.17.0.1:9200
				ES_USER=elastic
				ES_PASSWORD=LHVXZRnTjssWHOV6LlCG
				ES_SHARD_NUMBER=1
				ES_REPLICAS_NUMBER=0
				ES_PREFIX=yh_
				#最大查询条数
				ES_MAX_RESULT_WINDOW=10000
				ENV;
				file_put_contents(base_path('.env'), "\n", FILE_APPEND);
				file_put_contents(base_path('.env'), $append, FILE_APPEND);
				file_put_contents(base_path('.env'), "\n", FILE_APPEND);
				$this->info('es配置已追加');

		}else{
			$this->info('es配置已存在');
		}

		if (!str_contains($envContent, 'AES_KEY=')){
				$append = <<<'ENV'

				#common配置
				#aes加密key
				AES_KEY=youhujun19880703
				#aes加密iv
				AES_IV=0123456789ABEDEF
				#aes加密盐值
				AES_SALT=youhujun19880703
				#分页大小
				CHUNK_SIZE=1000
				CHUNK_SIZE_ES_SYNC=1000
				CHUNK_SIZE_EXPORT=5000
				#否是开启熔断保护
				IS_SELF_PROTECTED=false
				#是否开启系统配置缓存
				IS_CACEH_SYSTEM_CONFIG=false
				#是否是开发模式
				IS_DEVELOP_MODE=true
				#微信公众号是否开发模式
				WECHAT_OFFICIAL_DEVELOP_MODE=true
				#redis&job
				#限流配置
				#抢不到限流令牌时，最多阻塞等待多久
				JOB_BLOCK_NUMBER=0
				#单位时间内，最多允许同时执行多少条同类任务
				JOB_ALLOW_NUMBER=10
				#限流统计周期，单位毫秒。
				JOB_EVERY_NUMBER=5
				#默认密码
				DEFAULT_PASSWORD=abc321
				ENV;
				file_put_contents(base_path('.env'), "\n", FILE_APPEND);
				file_put_contents(base_path('.env'), $append, FILE_APPEND);
				file_put_contents(base_path('.env'), "\n", FILE_APPEND);
				$this->info('common配置已追加');

		}else{
			$this->info('common配置已存在');
		}


		
		if (!str_contains($envContent, 'LARAVEL_EXTRA_BASE_PUBLISH=')){
				$append = <<<'ENV'

				#laravel_extra_base配置
				#源代码是否发布到项目中
				LARAVEL_EXTRA_BASE_PUBLISH=true
				#组件包是否运行
				LARAVEL_EXTRA_BASE_RUNING=true
				#是否是开发模式
				LARAVEL_EXTRA_BASE_DEVELOP_MODE = true
				#是否是微服务
				LARAVEL_EXTRA_BASE_MS=false
				#雪花id机器配置
				LARAVEL_EXTRA_BASE_SNOWFLAKE_MACHINE_I=1
				# 分片配置（对接ShardFacade的setConfig）
				LARAVEL_EXTRA_BASE_SHARD_DB_COUNT=1
				LARAVEL_EXTRA_BASE_SHARD_TABLE_COUNT=1
				LARAVEL_EXTRA_BASE_SHARD_DB_PREFIX=ds_
				LARAVEL_EXTRA_BASE_SHARD_DEFAULT_DB=ds_0
				ENV;
				file_put_contents(base_path('.env'), "\n", FILE_APPEND);
				file_put_contents(base_path('.env'), $append, FILE_APPEND);
				file_put_contents(base_path('.env'), "\n", FILE_APPEND);
				$this->info('LARAVEL_EXTRA_BASE配置已追加');

		}else{
			$this->info('LARAVEL_EXTRA_BASE配置已存在');
		}
	}

	#[DocParams('完善配置文件', ['return' => ['type' => 'void', 'note' => '']])]
	protected function perfect_config()
	{
		$added = append_config_item(
			config_path('help.php'),
			"\t'laravel_extra_base_publish'=>env('LARAVEL_EXTRA_BASE_PUBLISH', true),"
		);

		$this->info($added ? 'laravel_extra_base_publish 已追加到 help.php' : 'laravel_extra_base_publish 已存在');

	}
}
