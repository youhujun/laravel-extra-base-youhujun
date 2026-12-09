<?
/*
 * @Description: 
 * @version: v1
 * @Author: youhujun youhu8888@163.com & xueer 
 * @Date: 2026-12-09 09:18:18
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-12-09 10:16:44
 * @FilePath: /wwwroot/Components/Laravel/youhujun/laravel-extra-base-youhujun/src/Publish/config/custom/laravel-extra-base/help_func.php
 * Copyright (C) 2026 youhujun & xueer . All rights reserved.
 */
//注解
use App\Attributes\Common\DocParams;
use YouHuJun\Tool\App\Facades\V1\Utils\Secret\AESFacade;

if (!function_exists('make_hash_pass')) {
	#[DocParams('哈希加密', ['originString' => ['type' => 'string|int', 'note' => '原始字符串'], 'return' => ['type' => 'string', 'note' => '哈希加密后的字符串']])]
	function make_hash_pass(string $originString): string
	{
		$hashSalt = config('common.hash.salt');
		// 加盐SHA256
		$rawStr = $originString . $hashSalt;
		$hashString = hash('sha256', $rawStr);

		return $hashString;
	}
}

if (!function_exists('get_mask_by_cipher')){
	#[DocParams('根据加密获取掩码', [
		'cipher' => ['type' => 'string', 'note' => '密文'], 
		'start' => ['type' => 'int', 'note' => '开始位置'], 
		'end' => ['type' => 'int', 'note' => '结束位置'], 
		'return' => ['type' => 'string', 'note' => 'mask掩码']])]
	function get_mask_by_cipher(string $cipher,int $start = 1,int $end = 0):string
	{
		$aesKey = config('common.aes.key');

		$origin = AESFacade::decrypt($cipher, $aesKey);

		if(strlen($origin) < 3){
			$mask = mask_string($origin,$start,0);
		}else{
			$mask = mask_string($origin,$start,$end);
		}

		return $mask;
	}

}


