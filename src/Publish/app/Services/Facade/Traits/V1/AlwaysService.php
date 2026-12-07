<?php

/*
 * @Description:
 * @version: v1
 * @Author: youhujun youhu8888@163.com & xueer
 * @Date: 2025-10-16 11:39:21
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-12-07 11:04:47
 * @FilePath: /wwwroot/youhujun.com/api.youhujun.com/app/Services/Facade/Traits/V1/AlwaysService.php
 * Copyright (C) 2026 youhujun & xueer . All rights reserved.
 */

namespace App\Services\Facade\Traits\V1;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

//注解
use App\Attributes\Common\DocNote;
use App\Attributes\Common\DocParams;

#[DocNote('树形trait')]
trait AlwaysService
{
    #[DocParams('移动类型映射数组')]
    protected static $dropType = ['inner' => 10, 'before' => 20, 'after' => 30];

    #[DocParams('定义模型')]
    protected Model $model;

    #[DocParams('定义字段')]
    protected string $field;

    #[DocParams('返回结果要显示的字段')]
    protected array|string $selectField;

    #[DocParams('排序字段')]
    protected string $sortField;

    #[DocParams('排序方式')]
    protected string $sortOrder;

    #[DocParams('所有不同等级数据容器（存储集合）')]
    protected array $treeData = [];

    #[DocParams('提前查询所有数据（可在 init 时缓存）')]
    protected mixed $allNodes;


    #[DocParams('初始化，用来在继承的子类构造函数中执行',['Model'=>['type'=>'\Illuminate\Database\Eloquent\Model','note'=>'模型'],'field'=>['type'=>'string','note'=>'层级深度字段'],'selectField'=>['type'=>'array|string','note'=>'返回结果要显示的字段'],'sortField'=>['type'=>'string','note'=>'排序字段'],'sortOrder'=>['type'=>'string','note'=>'排序方式'],'return'=>['type'=>'void']])]
    public function init(Model $Model, string $field = 'deep', array|string $selectField = '*', string $sortField = 'id', string $sortOrder = 'asc'):void
    {
        $this->model = $Model;
        $this->field = $field;
        $this->selectField = $selectField;
        $this->sortField = $sortField;
        $this->sortOrder = $sortOrder;
    }

    #[DocParams('获取所有的等级',['with'=>['type'=>'array','note'=>'关联关系'],'return'=>['type'=>'array','note'=>'去重排序后的层级字段值数组']])]
    private function getAllTree(array $with = [])
    {
        // 查询所有的等级（保留模型对象，但只提取层级字段）
        $query = $this->model::select($this->field)->orderBy($this->sortField, $this->sortOrder);
        if (!empty($with)) {
            $query->with($with);
        }
        $allTreeCollection = $query->get();

        // 提取层级字段值并去重排序
        $allTree = $allTreeCollection->pluck($this->field)->unique()->sort()->values()->all();

        return $allTree;
    }


    #[DocParams('递归查找子级（返回模型集合）',['idArray'=>['type'=>'array','note'=>'父级ID数组'],'idData'=>['type'=>'array','note'=>'子级ID容器（引用）'],'data'=>['type'=>'mixed','note'=>'子级数据容器（集合，引用）'],'return'=>['type'=>'array','note'=>'idData 子级ID数组 与 data 子级模型集合']])]
    public function getRecursionChildren(array $idArray = [], array &$idData = [], mixed &$data = null): array
    {
        //先提前查出所有数据
        $this->getAllNodesData();

        foreach ($this->allNodes as $node) {
            if (in_array($node->parent_id, $idArray)) {  // 这里将数组访问改为对象访问
                $idData[] = $node->id;  // 这里将数组访问改为对象访问
                $data->push($node);  // 使用集合的push方法添加元素
                $this->getRecursionChildren([$node->id], $idData, $data);  // 这里将数组访问改为对象访问
            }
        }
        return ['idData' => $idData, 'data' => $data];
    }

    #[DocParams('提前查询所有数据，降低对数据库查询压力')]
    final protected function getAllNodesData()
    {
        // 关键修复：去掉toArray()，保持模型对象集合而不是转换为数组
        $this->allNodes = $this->model::select($this->selectField)->get()->keyBy('id');
    }

    #[DocParams('获取等级树形数据（返回模型集合）',['with'=>['type'=>'array','note'=>'关联关系'],'return'=>['type'=>'Collection','note'=>'根节点模型集合']])]
    public function getTreeData(array $with = [])
    {
        $tree = $this->getAllTree();
        $data = new Collection();

        if (!empty($tree)) {
            // 将不同等级数据分别装入容器（存储集合）
            for ($i = 0; $i < count($tree); $i++) {
                $query = $this->model::select($this->selectField)
                    ->where($this->field, $tree[$i])
                    ->orderBy($this->sortField, $this->sortOrder)
                    ->orderBy('sort', 'desc');

                if (!empty($with)) {
                    $query->with($with);
                }

                $this->treeData[$i] = $query->get(); // 存储集合而非数组
            }

            // 从倒数第二级开始绑定子节点
            for ($i = count($tree); $i > 1; $i--) {
                // 遍历上一级节点（集合）
                $this->treeData[$i - 2]->each(function ($parent) use ($i) {
                    // 初始化children属性为集合
                    $parent->children = new Collection();
                    // 遍历下一级节点，匹配父ID
                    $this->treeData[$i - 1]->each(function ($child) use ($parent) {
                        if ($child->parent_id == $parent->id) {
                            $parent->children->push($child);
                        }
                    });
                });
            }

            $data = $this->treeData[0]; // 根节点集合
        }

        return $data;
    }

    #[DocParams('获取所有数据（返回模型集合）',['return'=>['type'=>'Collection','note'=>'模型集合']])]
    public function getAllData()
    {
        return $this->model::select($this->selectField)->get();
    }

    #[DocParams('根据ID查找所有子级数据（非树形，用于批量修改）',['id'=>['type'=>'int','note'=>'父级ID'],'return'=>['type'=>'array','note'=>'idData 子级ID数组 与 data 子级模型集合']])]
    public function getAllChildren(int $id): array
    {
        $idArray = [$id];
        $idData = [];
        $data = new Collection(); // 确保初始化为空集合

        return $this->getRecursionChildren($idArray, $idData, $data);
    }

    #[DocParams('更新子节点的层级深度',['parent_id'=>['type'=>'int','note'=>'父级ID'],'deepNumber'=>['type'=>'int','note'=>'深度调整值'],'return'=>['type'=>'int','note'=>'1=成功，0=失败']])]
    public function updateChildrenDeep(int $parent_id, int $deepNumber = 0)
    {
        $result = 1;
        $allChildren = $this->getAllChildren($parent_id);

        if ($allChildren['data']->isNotEmpty()) {
            foreach ($allChildren['data'] as $child) {
                // 现在$child是模型对象，可以安全地使用对象属性访问
                $child->{$this->field} += $deepNumber;
                $updateResult = $child->save();

                if (!$updateResult) {
                    $result = 0;
                }
            }
        }

        return $result;
    }
}
