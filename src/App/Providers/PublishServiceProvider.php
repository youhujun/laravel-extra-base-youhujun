<?php
/*
 * @Descripttion:
 * @version:
 * @Author: YouHuJun
 * @Date: 2022-02-12 10:43:36
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-12-13 17:51:01
 */

namespace YouHuJun\LaravelExtraBase\App\Providers;

use Illuminate\Support\ServiceProvider;
//注解
use YouHuJun\LaravelExtraBase\App\Attributes\Common\DocNote;
use YouHuJun\LaravelExtraBase\App\Attributes\Common\DocParams;

#[DocNote('文件发布服务提供者，负责将组件包文件发布到Laravel应用目录')]
class PublishServiceProvider extends ServiceProvider
{
    #[DocParams('Register services.', ['return' => ['type' => 'void', 'note' => '']])]
    public function register()
    {
		
    }

    #[DocParams('Bootstrap services，调用注册发布', ['return' => ['type' => 'void', 'note' => '']])]
    public function boot()
    {
        $this->registerPublish();
    }

    #[DocParams('注册发布所有文件（stub/init/config/seeders/attribute/middleware/route等）', ['return' => ['type' => 'void', 'note' => '']])]
    protected function registerPublish()
    {
        if ($this->app->runningInConsole()) {
            //发布开发模版
            //前提是执行了 php artisan
            $this->publishStub();

            //开发初始化发布
            $this->publishInit();

            //发布配置文件
            $this->publishConfig();

			//发布注解
			$this->publishAttribute();

            //发布自定义验证规则
            $this->publishRules();
            //发布DTO
            $this->publishDTO();
            //发布异常
            $this->publishException();
			//发布消息通知
            $this->publishNotification();
			//发布门面
			$this->publishFacade();
			//发布服务层
			$this->publishService();

        }
    }

    #[DocParams('发布开发模版stubs，tag: init / stub', ['return' => ['type' => 'void', 'note' => '']])]
    protected function publishStub()
    {
        $this->publishes([
            //发布任务
            __DIR__.'/../../Publish/stubs' => base_path('stubs'),
        ], 'laravel-extra-base-init');

        //二次安装单独发布
        $this->publishes([
            //发布任务
            __DIR__.'/../../Publish/stubs' => base_path('stubs'),
        ], 'laravel-extra-base-stub');
    }

    #[DocParams('发布初始化文件（laravel-echo-server/cron/Documents/extensions/.gitignore/.env.example等），tag: init / static', ['return' => ['type' => 'void', 'note' => '']])]
    protected function publishInit()
    {
        //初始化
		$this->publishes([
            //codebuddy的skill
            __DIR__.'/../../Publish/.codebuddy' => base_path('.codebuddy'),
           
        ], 'laravel-extra-base-init');

		$this->publishes([
           
            __DIR__.'/../../Publish/app/bootstrap/app.php' => base_path('app/bootstrap/app.php'),
           
        ], 'laravel-extra-base-init');
		
        //发布计划任务
        $this->publishes([
            __DIR__.'/../../Publish/cron/' => base_path('cron'),
        ], 'laravel-extra-base-init');

        $this->publishes([
            //发布基础使用文档
            __DIR__.'/../../Publish/Documents/' => base_path('Documents'),
        ], 'laravel-extra-base-init');

        //初始开发项目需要发布的
        $this->publishes([
            //发布基础使用文档
            __DIR__.'/../../Publish/.gitignore' => base_path('.gitignore'),
        ], 'laravel-extra-base-init');

        $this->publishes([
            //发布环境变量模板文件
            __DIR__.'/../../Publish/.env.example' => base_path('.env.example'),

        ], 'laravel-extra-base-init');

    }


    #[DocParams('发布配置文件到应用config目录（help.php/image.php/custom），tag: init / config', ['return' => ['type' => 'void', 'note' => '']])]
    protected function publishConfig()
    {
        //初始化
        $this->publishes([
            //发布配置文件
			__DIR__.'/../../Publish/config/help.php' => config_path('help.php'),

            __DIR__.'/../../Publish/config/image.php' => config_path('image.php'),
           
            __DIR__.'/../../Publish/config/custom' => config_path('custom'),
        ], 'laravel-extra-base-init');

        //覆盖
        $this->publishes([
			__DIR__.'/../../Publish/config/help.php' => config_path('help.php'),
            __DIR__.'/../../Publish/config/image.php' => config_path('image.php'),
            __DIR__.'/../../Publish/config/custom' => config_path('custom'),
        ], 'laravel-extra-base-config');
    }

	#[DocParams('发布注解Attributes，tag: init', ['return' => ['type' => 'void', 'note' => '']])]
	protected function publishAttribute()
	{
		 //单独发布 数据填充
        $this->publishes([
            __DIR__.'/../../Publish/app/Attributes' => app_path('Attributes'),
        ], 'laravel-extra-base-init');
	}

    #[DocParams('发布自定义验证规则Rules，tag: init', ['return' => ['type' => 'void', 'note' => '']])]
    protected function publishRules()
    {
        $this->publishes([
            //发布控制器需要的自定义验证规则
            __DIR__.'/../../Publish/app/Rules' => app_path('Rules'),
        ], 'laravel-extra-base-init');
    }

    

    #[DocParams('发布DTO，tag: init', ['return' => ['type' => 'void', 'note' => '']])]
    protected function publishDTO()
    {
        $this->publishes([
            //发布DTO
            __DIR__.'/../../Publish/app/DTOs/Pub' => app_path('DTOs/Pub'),
            __DIR__.'/../../Publish/app/DTOs/Traits' => app_path('DTOs/Traits'),

        ], 'laravel-extra-base-init');
    }

    #[DocParams('发布自定义异常Exceptions，tag: init', ['return' => ['type' => 'void', 'note' => '']])]
    protected function publishException()
    {
        $this->publishes([
            __DIR__.'/../../Publish/app/Exceptions' => app_path('Exceptions'),
        ], 'laravel-extra-base-init');
    }

	#[DocParams('发布消息通知Notifications，tag: init', ['return' => ['type' => 'void', 'note' => '']])]
    protected function publishNotification()
    {
        $this->publishes([
            __DIR__.'/../../Publish/app/Notifications' => app_path('Notifications'),
        ], 'laravel-extra-base-init');
    }

	 #[DocParams('发布门面代理Facades，tag: init', ['return' => ['type' => 'void', 'note' => '']])]
    protected function publishFacade()
    {
        //发布门面代理
        $this->publishes([
            //开发模板
            __DIR__.'/../../Publish/app/Facades/Pub' => app_path('Facades/Pub'),

        ], 'laravel-extra-base-init');
    }

	#[DocParams('发布服务层Services，tag: init', ['return' => ['type' => 'void', 'note' => '']])]
    protected function publishService()
    {
        $this->publishes([
            __DIR__.'/../../Publish/app/Services/Facade/Pub' => app_path('Services/Facade/Pub'),
        ], 'laravel-extra-base-init');

		$this->publishes([
            __DIR__.'/../../Publish/app/Services/Facade/Traits' => app_path('Services/Facade/Traits'),
        ], 'laravel-extra-base-init');
    }

	#[DocParams('发布对列job，tag: init', ['return' => ['type' => 'void', 'note' => '']])]
    protected function publishJob()
	{
		$this->publishes([
            __DIR__.'/../../Publish/app/Jobs/Middleware' => app_path('Jobs/Middleware'),
        ], 'laravel-extra-base-init');
	}

   

   

    
}
