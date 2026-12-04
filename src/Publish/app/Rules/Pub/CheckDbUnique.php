<?php
/*
 * @Description: 
 * @version: v1
 * @Author: youhujun youhu8888@163.com & xueer 
 * @Date: 2026-04-08 06:31:06
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-12-04 06:12:25
 * @FilePath: /wwwroot/Components/Laravel/youhujun/laravel-extra-base-youhujun/src/Publish/app/Rules/Pub/CheckDbUnique.php
 * Copyright (C) 2026 youhujun & xueer . All rights reserved.
 */

namespace App\Rules\Pub;

use Closure;
use Illuminate\Contracts\Validation\DataAwareRule;
use Illuminate\Contracts\Validation\ValidationRule;
use App\Attributes\Common\DocNote;
use App\Attributes\Common\DocParams;
use App\Exceptions\Common\RuleException;
use Illuminate\Support\Facades\DB;

#[DocNote('检查数据库唯一性规则')]
class CheckDbUnique implements DataAwareRule, ValidationRule
{
    #[DocNote('设置验证数据')]
    protected array $dataArray = [];

    #[DocNote('数据库表名')]
    protected string$tableName;

    #[DocNote('字段名')]
    protected string $field;

    #[DocNote('忽略的主键id')]
    protected int $ignore_id;

    public function __construct(string $tableName, string $field, ?int $ignore_id = 0)
    {
        $this->tableName = $tableName;

        $this->field = $field;

        $this->ignore_id = $ignore_id;
    }

	#[DocParams('设置正在被验证的数据', ['dataArray' => ['type' => 'array<string, mixed>', 'note' => '正在被验证的数据'], 'return' => ['type' => 'static', 'note' => '当前对象']])]
    public function setData(array $dataArray): static
    {
        $this->dataArray = $dataArray;

        return $this;
    }

	#[DocParams('验证数据库唯一性', ['attribute' => ['type' => 'string', 'note' => '字段名'], 'value' => ['type' => 'mixed', 'note' => '字段值'], 'fail' => ['type' => 'Closure', 'note' => '失败回调'], 'return' => ['type' => 'void']])]
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $result = true;

        $tableName = $this->tableName;

        $field = $this->field;

        $ignore_id = $this->ignore_id;

		$query = DB::table($tableName)->where($field, $value);

        //如果有忽略的UID，则是更新检查
        if ($ignore_id) {
            // 精确匹配搜索
            $totalNumber = $query->count();
            //超过1个肯定不对
            if ($totalNumber > 1) {
                $result = false;
            }
            //有一个的情况下，需要判断是否是当前的UID
            if ($totalNumber == 1) {
                $dataObject = $query->first();

                
                    if ($dataObject->id != $ignore_id) {
                        $result = false;
                    }
                
            }
        } else {

            $totalNumber = $query->count();

            if ($totalNumber) {
                $result = false;
            }
        }

        if (!$result) {
            throw new RuleException([ 'code'=>10000, 'msg'=>'数据唯一性校验失败','error'=>'RuleCheckUniqueError' ], $attribute);
        }
    }


}
