---
description: 1游鹄生态API开发规范规则
alwaysApply: true
enabled: true
updatedAt: 2026-11-30T18:45:04.416Z
provider: youhujun
---

# API开发规范

## 命名规范

### 全局命名规范
PascalCase（大驼峰）：类名、控制器名、模型名、DTO 名，首字母全大写
camelCase（小驼峰）：变量、方法、普通属性，一眼就知道是内存里的业务对象
snake_case（下划线）：数据库字段、表名、ES 字段，和数据源强绑定
UPPER_SNAKE_CASE（全大写下划线）：常量、配置项

### 1. 命名规范

#### 1.1 变量命名

- 模型对象命名：首字母小写最后跟随Object后缀,例如 `$userObject`,`$userInfoObject`
- 集合命名: 首字母小写最后跟随Collection后缀,例如 `$userCollection`,`$userInfoCollection`
- 枚举命名: 首字母小写最后跟随Enum后缀,例如 `$userEnum`,`$userInfoEnum`
- 常量命名: 全部大写,单词间用下划线分隔,例如 `USER_INFO_COLLECTION`,`USER_INFO_ENUM`
- 函数命名: 首字母小写后面大写,例如 `getUserInfo`,`getAdminRole`
- 类命名: 首字母大写,单词间用大写字母分隔,例如 `UserInfo`,`UserInfoCollection`
- 接口命名: 首字母大写,单词间用大写字母分隔,例如 `IUserInfo`,`IUserInfoCollection`
- 配置文件命名: 全部小写,单词间用下划线分隔,例如 `user_info.php`,`user_info_collection.php`
- 数据库字段命名: 全部小写,单词间用下划线分隔,例如 `user_uid`,`user_info_id`,所有涉及分库分表模型的主键必须是 `xxx_uid` 格式（如 `user_uid`, `user_info_uid`），禁止写成 `xxx_ud`。

#### 1.2 函数命名

- 全局函数: 首字母小写,单词间用下划线分隔,例如 `get_user_info`,`get_admin_role`采用snake_case命名
- 类方法: 首字母小写,单词间用驼峰命名,例如 `getUserInfo`,`getAdminRole`采用camelCase命名
  
## 分库分表开发规范

1.  操作分片表前，必须调用 `bindShardBusinessId($businessId)` 方法绑定分片。

## 注释规范

不再使用PHPDoc注释，统一使用注解注释。

示例1:

```php
?php
//注解
use App\Attributes\Common\DocNote;
use App\Attributes\Common\DocParams;

#[DocNote('树形trait')]
trait AlwaysService
{
	#[DocParams('移动类型映射数组')]
    protected static array $dropType = ['inner' => 10, 'before' => 20, 'after' => 30];

	#[DocParams('定义模型')]
    protected Model $model;

    #[DocParams('es索引名称')]
    protected string $esIndexName;

	#[DocParams('定义的静态字段')]
    protected string $field;

	#[DocParams('排序字段')]
    protected string $sortField;

	#[DocParams('排序方式')]
    protected string $sortOrder;

	#[DocParams('所有不同等级数据容器（存储集合）')]
    protected array $treeDataArray = [];

	#[DocParams('前查询所有数据（可在 init 时缓存）')]
    protected ?Collection $allNodes = null;


	#[DocParams('初始化 用来在继承的子类构造函数中执行',['model'=>['type'=>'\Illuminate\Database\Eloquent\Model','note'=>'模型'],'esIndexName'=>['type'=>'string','note'=>'es索引名称'],'field'=>['type'=>'string','note'=>'深度字段'],'sortField'=>['type'=>'string','note'=>'排序字段'],'sortOrder'=>['type'=>'string','note'=>'排序方式'],'return'=>['type'=>'void']])]
    public function init(Model $model, string $esIndexName, string $field = 'deep', string $sortField = 'id', string $sortOrder = 'asc'):void
    {
        $this->model = $model;

        if (!$esIndexName) {
            throw new CommonException('EsIndexNameEmptyError');
        }
        $this->esIndexName = $esIndexName;
        $this->field = $field;
        $this->sortField = $sortField;
        $this->sortOrder = $sortOrder;
    }
}
```

示例2:

```php
#[DocNote('DTO')]
class AddArticleDTO
{
    use BaseDTOTrait;

    #[DocParams('文章类型',['required'=>1,'type'=>'string'])]
    public string $type = '';
    #[DocParams('标题',['required'=>1,'type'=>'string'])]
    public string $title = '';
    #[DocParams('分类级联ID数组',['required'=>1,'type'=>'CascaderArrayType'])]
    public array $category_cascader_id_array = [];
    #[DocParams('标签级联ID数组',['required'=>0,'type'=>'CascaderArrayType'])]
    public array $label_cascader_id_array = [];
    #[DocParams('是否置顶',['required'=>0,'type'=>'number'])]
    public int|string $is_top = 0;
    #[DocParams('内容',['required'=>1,'type'=>'string'])]
    public string $content = '';
    #[DocParams('发布时间',['required'=>0,'type'=>'string'])]
    public string $published_time = '';
    #[DocParams('排序',['required'=>0,'type'=>'number'])]
    public int|string $sort = 0;

    #[DocParams('字段映射,核心约定必须实现')]
    public function getFieldMap(): array
    {
        return ['type', 'title','category_cascader_id_array', 'label_cascader_id_array', 'is_top', 'content', 'published_time', 'sort'];
    }

    #[DocParams('校验规则')]
    public function rules(): array
    {
        return [
            'type' => [new Required()],
            'title' => ['bail', new Required(), new CheckBetween(4, 35)],
            'category_cascader_id_array' => ['bail', new Required(), new CheckArray()],
            'label_cascader_id_array' => ['bail', 'nullable', new CheckArray()],
            'is_top' => ['bail', new Numeric()],
            'content' => ['bail', new Required(), new CheckString(), new CheckBetween(1, 6000)],
            'published_time' => ['bail', 'nullable', new FormatTime(20)],
            'sort' => ['bail', new Numeric()],
        ];
    }

    #[DocParams('验证字段')]
    public function validate(array $data): self
    {
        $validator = Validator::make($data, $this->rules(), []);
        $validated = $validator->validated();

        // 校验必填字段
        $requiredFields = ['title', 'category_cascader_id_array', 'content', 'type'];
        foreach ($requiredFields as $field) {
            if (!isset($validated[$field])) {
                throw new RuleException('RuleRequiredError', $field);
            }
        }

        // 处理content的htmlspecialchars
        if (isset($validated['content'])) {
            $validated['content'] = htmlspecialchars($validated['content']);
        }

        $this->fill($validated);
        $this->formatFields();

        return $this;
    }

    #[DocParams('格式化|过滤|处理字段')]
    public function formatFields(): self
    {
        foreach ($this->getFieldMap() as $field) {
            $this->$field = f($this->$field);
        }
        return $this;
    }
}
```

1. 文件和类的注解注释必须使用 `#[DocNote('注释内容')]` 格式，且注释内容必须以中文开头。
2. 属性、方法、参数、返回值的注解注释必须使用 `#[DocParams('注释内容!')]` 格式，且注释内容必须以中文开头。
3. DTO参数注解注释必须使用 `#[DocParams('注释内容!',['required'=>1,'type'=>'string'])]` 格式，且注释内容必须以中文开头。
4. 方法和函数如果有参数和返回值，必须使用 `#[DocParams('注释内容!',['参数1'=>['type'=>'string','note'=>'参数1注释'],'参数2'=>['type'=>'string','note'=>'参数2注释']])]` 格式，且注释内容必须以中文开头。!
5 @see \App\Facades\Pub\V1\Api\Auth\ApiAuthFacade 这种注释不要处理,是为了方便文件跳转.