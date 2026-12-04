<?php

namespace App\Rules\Pub;

use Closure;
use Illuminate\Contracts\Validation\DataAwareRule;
use Illuminate\Contracts\Validation\ValidationRule;
use App\Exceptions\Common\RuleException;
use App\Facades\Common\V1\Es\EsQueryFacade;
use App\Attributes\Common\DocNote;
use App\Attributes\Common\DocParams;


 #[DocNote('检查唯一性规则,自定义用于es索引')]
class CheckUnique implements DataAwareRule, ValidationRule
{
    #[DocNote('设置验证数据')]
    protected array $dataArray = [];

	#[DocNote('es索引名')]
	protected string $eIndexName;

    #[DocNote('字段名')]
    protected string $field;

    #[DocNote('忽略的uid')]
    protected ?string $ignore_uid;

    #[DocNote('忽略的uid字段名,默认user_uid')]
    protected string $ignore_uid_field;

    public function __construct(string $eIndexName, string $field, string $ignore_uid_field = 'user_uid', ?string $ignore_uid = null)
    {
        $this->eIndexName = $eIndexName;

        $this->field = $field;

        $this->ignore_uid_field = $ignore_uid_field;

        $this->ignore_uid = $ignore_uid;
    }

	#[DocParams('设置正在被验证的数据',['dataArray'=>['type'=>'array<string, mixed>','note'=>'正在被验证的数据'],'return'=>['type'=>'static','note'=>'当前对象']])]
    public function setData(array $dataArray): static
    {
        $this->dataArray = $dataArray;

        return $this;
    }

	#[DocParams('返回验证规则',['attribute'=>['type'=>'string','note'=>'字段名'],'value'=>['type'=>'string','note'=>'字段值'],'fail'=>['type'=>'\Illuminate\Translation\PotentiallyTranslatedString  $fail','note'=>'失败资源'],'return'=>['type'=>'void']])]
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $result = true;

		//为了可读性,将变量赋值到局部变量,不要修改删除
        $field = $this->field;
        $ignore_uid_field = $this->ignore_uid_field;
        $ignore_uid = $this->ignore_uid;
		$eIndexName = $this->eIndexName;

		['field'=>$field,'value'=>$value] = $this->passFieldConvert($field,$value);

		if(!$eIndexName){
			throw new RuleException(['code'=>10000,'msg'=>'es索引名为空','error'=>'EsIndexEmptyError'], $attribute);
		}

        //如果有忽略的UID，则是更新检查
        if ($ignore_uid) {
            // 精确匹配搜索
            $esTotalNumber = $this->getEsSelectTotalNumber($eIndexName, $field, $value);

			//p($esTotalNumber);
			

            //超过1个肯定不对
            if ($esTotalNumber > 1) {
                $result = false;
            }
            //有一个的情况下，需要判断是否是当前的UID
            if ($esTotalNumber == 1) {
                $esObject = EsQueryFacade::index($eIndexName)->whereNull('deleted_at')->where($field, $value)->get()->first();

				//p($esObject);

                if (isset($esObject->{$ignore_uid_field})) {
                    if ((string)$esObject->{$ignore_uid_field} !== (string)$ignore_uid) {
                        $result = false;
                    }
                }
            }
        } else {
            $esTotalNumber = $this->getEsSelectTotalNumber($eIndexName, $field, $value);

            if ($esTotalNumber) {
                $result = false;
            }
        }

        if (!$result) {
            throw new RuleException([ 'code'=>10000, 'msg'=>'数据唯一性校验失败','error'=>'RuleCheckUniqueError' ], $attribute);
        }
    }

	#[DocParams('获取es查询总数',['indexName'=>['type'=>'string','note'=>'es索引名'],'field'=>['type'=>'string','note'=>'字段名'],'value'=>['type'=>'string','note'=>'字段值'],'return'=>['type'=>'int','note'=>'查询总数']])]
    private function getEsSelectTotalNumber(string $indexName, string $field, string $value): int
    {
        $totalNumber = 0;

        $esCollection = EsQueryFacade::index($indexName)->whereNull('deleted_at')->where($field, $value)->limit(1000)->get();

        $totalNumber = $esCollection->count();

        return $totalNumber;
    }

	#[DocParams('加密数据转换',['field'=>['type'=>'string','note'=>'字段名'],'value'=>['type'=>'string','note'=>'字段值'],'return'=>['type'=>'array','note'=>'转换后的字段名和字段值']])]
	protected function passFieldConvert(string $field,mixed $value):array
	{
		$pass_convert_check_array = config('common.pass_convert_check_array');

		if(in_array($field,$pass_convert_check_array)){
			$field = $field.'_hash';

			$value_hash = make_hash_pass($value);

			return ['field'=>$field,'value'=>$value_hash];
		}

		return ['field'=>$field,'value'=>$value];
	}
}
