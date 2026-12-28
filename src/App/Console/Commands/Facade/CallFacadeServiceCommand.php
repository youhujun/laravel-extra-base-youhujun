<?php
/*
 * @Descripttion: 
 * @version: 
 * @Author: YouHuJun
 * @Date: 2022-02-09 13:42:27
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-12-15 19:42:24
 */


namespace YouHuJun\LaravelExtraBase\App\Console\Commands\Facade;

use Illuminate\Console\Command;
use YouHuJun\LaravelExtraBase\App\Attributes\Common\DocNote;
use YouHuJun\LaravelExtraBase\App\Attributes\Common\DocParams;

#[DocNote('调用Facade命令')]
class CallFacadeServiceCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    #[DocNote('命令签名')]
    protected $signature = 'call:facade {facadeName} {--type=} {--model-name=}';

    /**
     * The console command description.
     *
     * @var string
     */
    #[DocNote('命令描述')]
    protected $description = "call create facade and it's service command ";

    /**
     * Create a new command instance.
     *
     * @return void
     */
    #[DocParams('构造方法', ['return' => ['type' => 'void', 'note' => '无返回值']])]
    public function __construct()
    {
        parent::__construct();
    }


    #[DocParams('命令交互', ['return' => ['type' => 'void', 'note' => '无返回值']])]
    public function handle()
    {
        $param = $this->argument('facadeName');
        $modelName = $this->option('model-name');
        $type = $this->option('type');

        // --type 传了就必须传 --model-name，否则终止执行
        if ($type !== null && $type !== '' && ($modelName === null || $modelName === '')) {
            $this->error('当使用 --type 时必须同时指定 --model-name');
            return 1;
        }

        // 拆分：path 从 facadeName 取，只去掉最后一段（类名段）
        // 平铺结构：Tool/V1/Help/LaravelShardEs/ShardEsHelpFacade -> path=Tool/V1/Help/LaravelShardEs
        $segments = explode('\\', str_replace('/', '\\', $param));
        array_pop($segments); // 去掉类名段（ShardEsHelpFacade）
        $path = implode('\\', $segments);

        // 通用变量：模板直接用 {{ path }} / {{ model-name }}，file-name 由子命令自行从 name 剥离
        $facadeParams = ['name' => $param, '--path' => $path, '--model-name' => $modelName];
        $facadeServiceParams = ['name' => $param, '--path' => $path, '--model-name' => $modelName];

        if ($type !== null && $type !== '') {
			$facadeParams['--type'] = $type;
            $facadeServiceParams['--type'] = $type;
        }

		$this->call('make:facade',$facadeParams);
        $this->call('make:facade-service', $facadeServiceParams);
    }
}
