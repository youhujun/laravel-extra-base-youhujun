---
name: youhu-template-sources
description: 该Skill用于游鹄生态Laravel项目代码生成和重构以及统一规范提供模版.主要包含迁移文件migration,模型文件Model,自定义验证规则Rule,DTO文件,控制器文件controller,门面代理Facade和门面服务FacadeService,事件Event,事件监听Listener,任务Job,契约Contract,资源响应控制resource和collecion.当用户提及LaravelFastApi/YouHu/YouHuShop的迁移文件/模型/自定义验证规则/控制器/DTO/门面和门面服务/事件/事件监听/契约/任务队列/资源响应控制相关操作时触发,批量调整代码规范时也可以参考模版代码规范.同时提供组件包迁移文件与模型路径映射规则。
---

# 游鹄生态迁移文件使用指令

## 核心操作指令
1. To generate migration files for YouHu ecosystem components, use the migration template in assets/migration_template.stub, and adjust sharding logic (sharded/non-sharded) according to table requirements.
2. To generate models for YouHu ecosystem components, load the path mapping reference first, then extract field definitions from migration files in the corresponding path, and generate models to the specified model directory.
3. To validate model fields against migration files, load the path mapping reference, compare the field type/default value/comment of the model with the migration file, and report inconsistencies.
4. To define DTO fields, load the path mapping reference, sync the field rules (e.g., *_uid as unsignedBigInteger with default 0) from migration files to DTO definitions.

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
### 控制器生成模板
- 后台控制器生成模板：assets/controller/admin_controller_template.stub
- 手机端控制器生成模板：assets/controller/phone_controller_template.stub
### Faccade门面代理层生成模板
- PhoneFacade手机门面生成模板：assets/facade/phone_facade_template.stub
- AdminListFacade后台列表门面生成模板：assets/facade/admin_list_facade_template.stub
- AdminTreeFacade后台树形生成模板：assets/facade/admin_tree_facade_template.stub
### FacadeService门面代理服务层生成模板(核心-真正实现业务逻辑的地方)
- PhoneFacadeService手机端服务生成模版：assets/facade_service/phone_facade_servie_template.stub
- AdminListFacadeService后台列表服务生成模版：assets/facade_service/admin_list_facade_servie_template.stub
- AdminTreeFacadeService后台树形服务生成模版：assets/facade_service/admin_tree_facade_servie_template.stub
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

