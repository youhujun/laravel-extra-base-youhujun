<?php
/*
 * @Description:
 * @version: v1
 * @Author: youhujun youhu8888@163.com & xueer
 * @Date: 2026-12-03 23:49:24
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-12-03 23:49:50
 * @FilePath: /wwwroot/youhujun.com/api.youhujun.com/app/Notifications/Common/V1/SendExceptionMessageNoification.php
 * Copyright (C) 2026 youhujun & xueer . All rights reserved.
 */


namespace App\Notifications\Common\V1;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
//注解
use App\Attributes\Common\DocNote;
use App\Attributes\Common\DocParams;

#[DocNote('发送消息通知')]
class SendExceptionMessageNoification extends Notification
{
    use Queueable;

	#[DocParams("instance.",['invoice'=>['type'=>'mixed','note'=>'初始化数据']])]
    protected mixed $invoice;

	#[DocParams("Create a new notification instance.",['invoice'=>['type'=>'mixed','note'=>'初始化数据'],'return'=>['type'=>'void','note'=>'返回数据']])]
    public function __construct(mixed $invoice)
    {
        $this->invoice = $invoice;
    }


	#[DocParams("Get the notification's delivery channels",['notifiable'=>['type'=>'object','note'=>'请求对象'],'return'=>['type'=>'array<int, string>','note'=>'返回数据']])]
    public function via(object $notifiable): array
    {
        return ['mail'];
    }


	#[DocParams("Get the mail representation of the notification.",['notifiable'=>['type'=>'object','note'=>'请求对象'],'return'=>['type'=>'vodi','note'=>'返回数据']])]
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                   /*  ->line('The introduction to the notification.')
                    ->action('Notification Action', url('/'))
                    ->line('Thank you for using our application!'); */
                    ->subject('异常通知')
                    ->greeting('伟大的主人,我有bug了')
                    ->salutation('委屈的程序')
                    ->with($this->invoice)
                    ->action('api接口地址', url('/api/v1/替换路由'))
                    ->line('请主人快点修复我的bug吧!');
    }

	#[DocParams("Get the array representation of the notification.",['notifiable'=>['type'=>'object','note'=>'请求对象'],'return'=>['type'=>'array<string, mixed>','note'=>'返回数据']])]
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
