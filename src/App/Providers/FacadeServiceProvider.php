<?php

/*
 * @Descripttion:
 * @version:
 * @Author: YouHuJun
 * @Date: 2021-05-30 23:14:35
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-12-28 16:44:15
 */

namespace YouHuJun\LaravelExtraBase\App\Providers;

use Illuminate\Support\ServiceProvider;
use YouHuJun\LaravelExtraBase\App\Attributes\Common\DocNote;
use YouHuJun\LaravelExtraBase\App\Attributes\Common\DocParams;

#[DocNote('门面服务提供者')]
class FacadeServiceProvider extends ServiceProvider
{
    #[DocParams('Register services.', [ 'return' => ['type' => 'void', 'note' => '']])]
    public function register()
    {
        if (\config('laravel_extra_base.runing')) {
            //助手门面
			$this->publishHelpFacade();
            //公共第三方门面
            $this->publishPubFacade();
        } 
		//不受影响的
		$this->publishFacade();
    }

    #[DocParams('Bootstrap services.', [ 'return' => ['type' => 'void', 'note' => '']])]
    public function boot()
    {
    }

	#[DocParams('助手门面', [ 'return' => ['type' => 'void', 'note' => '']])]
    protected function publishHelpFacade()
	{
		// API验签鉴权
        $this->app->bind('ApiAuthFacade', \App\Services\Facade\Tool\V1\Api\Auth\ApiAuthFacadeService::class);
        //API请求处理
        $this->app->bind('ApiRequestFacade', \App\Services\Facade\Tool\V1\Api\Request\ApiRequestFacadeService::class);
	}

	#[DocParams('公共的门面 第三方跟业务无关', [ 'return' => ['type' => 'void', 'note' => '']])]
    protected function publishPubFacade()
    {
        //地图位置
        $this->app->bind('TencentMapFacade', \App\Services\Facade\Pub\V1\Map\TencentMapFacadeService::class);

        //短信
        $this->app->bind('SmsFacade', \App\Services\Facade\Pub\V1\Sms\SmsFacadeService::class);
        //腾讯云短信
        $this->app->bind('TencentSmsFacade', \App\Services\Facade\Pub\V1\Sms\TencentSmsFacadeService::class);

        //七牛云
        $this->app->bind('QiNiuFacade', \App\Services\Facade\Pub\V1\Store\QiNiuFacadeService::class);

        //微信H5支付回调解密
        $this->app->bind('WechatJsPayDecryptFacade', \App\Services\Facade\Pub\V1\Wechat\Pay\WechatJsPayDecryptFacadeService::class);

    }



	#[DocParams('绑定发布的门面代理', [ 'return' => ['type' => 'void', 'note' => '']])]
    public function publishFacade()
    {
        //模板替换
        //$this->app->bind('Replace', \App\Services\Facade\ReplaceService::class);

		//前段type自动生成
        $this->app->bind('FrontEndTypeFacade', \App\Services\Facade\Tool\V1\Front\FrontEndTypeFacadeService::class);

		//通用帮助门面
		$this->app->bind('HelpFacade', \App\Services\Facade\Tool\V1\Help\HelpFacadeService::class);
    }


	
}
