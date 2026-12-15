---
name: youhu-template-sources
description: 该Skill用于游鹄生态Laravel项目代码生成和重构以及统一规范提供模版.主要包含迁移文件migration,模型文件Model,自定义验证规则Rule,DTO文件,控制器文件controller,门面代理Facade和门面服务FacadeService,事件Event,事件监听Listener,任务Job,契约Contract,资源响应控制resource和collecion.当用户提及LaravelFastApi/YouHu/YouHuShop的迁移文件/模型/自定义验证规则/控制器/DTO/门面和门面服务/事件/事件监听/契约/任务队列/资源响应控制相关操作时触发,批量调整代码规范时也可以参考模版代码规范.同时提供组件包迁移文件与模型路径映射规则。
---

# 游鹄生态迁移文件使用指令

## 核心操作指令

> 字段一律以迁移文件为唯一数据源，其余产物从它推导。

### 一、前置：先定位组件与路径
1. 判定目标属于哪个组件：`LaravelFastApi`（laravel-fast-api-private）/ `YouHu` / `YouHuShop`。判定依据只有两处：用户给出的迁移文件路径，或用户明确点名的组件名。
2. 读 `references/path_mapping.md`，取该组件的**迁移文件根路径**，以及 Model / Controller / DTO / Facade / Service 的目标目录。
3. 所有产物必须落在同一组件的路径与命名空间下，禁止跨组件取路径。
4. 组件归属不清、或表的“分片 / 不分片”无法从现有迁移判断时，先提问，不许猜。

### 二、逐类硬性约束
1. **migration**：`$baseTable` 必填，且与 `ShardFacade::getTableName` 的 baseTable 对齐；分片表必须 `hasSnowflake=true`，`$shardKeyAnchor` 写业务锚定字段（`*_uid` 形，如 user_uid / payer_uid），不分片留空；分片表的三组索引必须齐全且名字带分表号 `$i`（`uni_primary_key{$i}`、`idx_bussiness_calc_{$i}`、`idx_shard_key_{$i}`）；`$tableComment` 必填。
2. **model**：`$table` / `$primaryKey` / `getBaseTable()` / `getShardBusinessKey()` 必须与迁移一致；`$keyType='string'`、`$incrementing=false`；`$fillable` 覆盖全部可写字段；`casts()` 覆盖 `created_at` / `updated_at` / `deleted_at` 与 `created_time` / `updated_time` / `revision`。
3. **Rule**：一个 Rule 只校验一件事，命名与本项目 `App\Rules\Pub` 下既有规则一致。
4. **DTO**：字段类型只允许 `UidType`、`number`、`string`、对应的数组形式、以及首字母大写的 `XxxType` 联合类型；带 `delete=1` 的字段不进入前端类型；`getFieldMap()` 必须覆盖全部可写字段；`rules()` 与 `requiredFields` 两处必须一致。
5. **Controller**：只做 Gate 鉴权 → DTO `validate` → Facade 调用，不写业务逻辑；
6. **Facade**：只做静态转发与 `DocParams` 注解，方法签名与对应 FacadeService 一一对齐。
7. **FacadeService**：唯一实现业务逻辑的地方。
8. **Resource / Collection、Event / Listener、Job、Contract**：模板占位必须全部替换，交付文件里不允许残留 `{{ }}`。

### 三、字段一致性校验（生成后必做）
1. 逐字段比对 migration ↔ model ↔ DTO：字段名、类型、默认值、可空性、注释。
2. `*_uid` 一律 `unsignedBigInteger`，`default(0)`。
3. 发现不一致必须逐条列出，并说明以哪一侧为准，禁止静默取齐或自动改字段。



## 资源引用说明
- 详细的路径映射规则：references/path_mapping.md
### 数据库迁移生成模版
- 创建数据库迁移生成模板：assets/migration/migration_template.stub
- 修改数据库迁移生成模板：assets/migration/migration_update_template.stub
### 模型生成模板
- 模型生成模板：assets/model/model_template.stub
### Rule生成模板
- 自定义验证规则生成模板：assets/rule/rule_template.stub
### DTO生成模板
- DTO添加数据生成模板：assets/dto/add_dto_template.stub
- DTO修改数据生成模板：assets/dto/update_dto_template.stub
- DTO删除数据生成模板：assets/dto/delete_dto_template.stub
- DTO批量删除数据生成模板：assets/dto/multiple_delete_dto_template.stub
- DTO禁用数据生成模板：assets/dto/disable_dto_template.stub
- DTO批量禁用数据生成模板：assets/dto/multiple_disable_dto_template.stub
- DTO获取数据列表生成模板：assets/dto/get_dto_template.stub
- DTO列表数据生成模板：assets/dto/list_dto_template.stub
- DTO获取数据选项生成模板：assets/dto/default_dto_template.stub
- DTO查找数据选项生成模板：assets/dto/find_dto_template.stub
- DTO选项数据生成模板：assets/dto/option_dto_template.stub
- DTO树形数据移动生成模板：assets/dto/move_dto_template.stub
- DTO通用生成模板：assets/dto/dto.stub
### 控制器生成模板
- 后台控制器生成模板：assets/controller/admin_controller_template.stub
- 手机端控制器生成模板：assets/controller/phone_controller_template.stub
### Faccade门面代理层生成模板
- PhoneFacade手机门面生成模板：assets/facade/phone_facade_template.stub
- AdminListFacade后台列表门面生成模板：assets/facade/admin_list_facade_template.stub
- AdminTreeFacade后台树形生成模板：assets/facade/admin_tree_facade_template.stub
### FacadeService门面代理服务层生成模板(核心-真正实现业务逻辑的地方)
- PhoneFacadeService手机端服务生成模版：assets/facade_service/phone_facade_service_template.stub
- AdminListFacadeService后台列表服务生成模版：assets/facade_service/admin_list_facade_service_template.stub
- AdminTreeFacadeService后台树形服务生成模版：assets/facade_service/admin_tree_facade_service_template.stub
### Event事件生成模版
- 事件生成模版：assets/event/event_template.stub
### Listener事件监听生成模版
- 事件监听生成模版：assets/listener/listener_template.stub
### Job生成模版
- 任务生成模版：assets/job/job_template.stub
### Contract生成模版
- Contract生成模版：assets/contract/contract_template.stub
### resource资源响应控制模版
- collecion基于resource的集合响应控制模版：assets/resource/collection_template.stub
- resource响应控制模版：assets/resource/resource_template.stub

