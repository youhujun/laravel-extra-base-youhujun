<?php
/*
 * @Descripttion:
 * @version:
 * @Author: YouHuJun
 * @Date: 2022-03-11 10:53:49
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-12-07 12:00:33
 */

namespace App\Services\Facade\Traits\V1;

use Illuminate\Database\Eloquent\Model;

//注解
use App\Attributes\Common\DocNote;
use App\Attributes\Common\DocParams;

#[DocNote('查询trait')]
Trait QueryService
{

    #[DocParams('where 查询条件')]
    public array $where = [];
    #[DocParams('orWhere 查询条件')]
    public array $orWhere = [];

    #[DocParams('范围查询条件')]
    public array $whereBetween = [];

    #[DocParams('关联查询条件')]
    public array $withWhere = [];
    #[DocParams('关联查询判断条件')]
    public array $orWithWhere = [];

    #[DocParams('每页条数')]
    public int $perPage=10;
    #[DocParams('当前页码')]
    public int $page=1;
    #[DocParams('分页参数名')]
    public string $pageName = 'page';

    #[DocParams('查询字段')]
    public array $columns = ['*'];

    #[DocParams('处理分页选项',['validated'=>['type'=>'array','note'=>'校验后的数据'],'return'=>['type'=>'void']])]
    protected function setQueryOptions(array $validated)
    {
        $this->setPaginate($validated);
    }

    #[DocParams('设置分页',['validated'=>['type'=>'array','note'=>'校验后的数据'],'return'=>['type'=>'void']])]
    protected function setPaginate(array $validated)
    {
       if(isset($validated['pageSize']) && !empty($validated['pageSize']))
       {
            $this->perPage = $validated['pageSize'];
       }

       if(isset($validated['currentPage']) && !empty($validated['currentPage']))
       {
            $this->page = $validated['currentPage'];
       }
    }

    #[DocParams('处理 orWhere 选项',['query'=>['type'=>'mixed','note'=>'查询构造器'],'orWhere'=>['type'=>'array','note'=>'orWhere 条件数组'],'return'=>['type'=>'mixed','note'=>'查询构造器']])]
    protected function setOrWhere(mixed $query,array $orWhere)
    {
        // 仅处理有效的非空数组
    if (is_array($orWhere) && !empty($orWhere)) {
        foreach ($orWhere as $condition) {
            // 跳过无效条件（非数组或元素数量不足）
            if (!is_array($condition) || count($condition) < 2) {
                continue;
            }

            // 解析字段、操作符、值
            $field = $condition[0]; // 字段名（必选）
            $value = $condition[count($condition) - 1]; // 值（必选，始终取最后一个元素）

            // 添加orWhere条件
            $query->orWhere($field,$value);
        }
    }

        return $query;
    }

	#[DocParams('检测值是否唯一',['model'=>['type'=>'\Illuminate\Database\Eloquent\Model','note'=>'模型'],'property_name'=>['type'=>'string','note'=>'字段名'],'property_value'=>['type'=>'string','note'=>'字段值'],'id'=>['type'=>'int','note'=>'排除的ID'],'return'=>['type'=>'bool','note'=>'true=唯一，false=已存在']])]
	protected function checkIsUnique(Model $model,string $property_name,string $property_value,int $id)
	{
		$checkResult = true;

		$checObject = $model::where($property_name,$property_value)->first();

		if($checObject)
		{
			if($checObject->id !== $id)
			{
				$checkResult = false;
			}
		}

		return $checkResult;

	}

}
