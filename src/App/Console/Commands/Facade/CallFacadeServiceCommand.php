<?php
/*
 * @Descripttion: 
 * @version: 
 * @Author: YouHuJun
 * @Date: 2022-02-09 13:42:27
 * @LastEditors: youhujun youhu8888@163.com & xueer
 * @LastEditTime: 2026-09-01 13:52:03
 */


namespace YouHuJun\LaravelExtraBase\App\Console\Commands\Facade;

use Illuminate\Console\Command;
use Illuminate\Support\Str;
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
    protected $signature = 'call:facade {facadeName} {--type=} {--model=}';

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
        $model = $this->option('model');

        // 拆分：path 永远从 facadeName 取；model-name 优先 --model，否则末段去 Facade/FacadeService 后缀、去端前缀
        // 平铺结构：Text\V1\Admin\SuperText\AdminSuperTextFacade -> path=Text\V1\Admin / model-name=SuperText
        $segments = explode('\\', str_replace('/', '\\', $param));
        $last = array_pop($segments); // 去掉类名段（Facade / FacadeService）
        array_pop($segments); // 去掉模型名段（SuperText）
        $path = implode('\\', $segments);

        $baseName = $last;
        foreach (['FacadeService', 'Facade'] as $suffix) {
            if (Str::endsWith($baseName, $suffix)) {
                $baseName = substr($baseName, 0, -strlen($suffix));
                break;
            }
        }
        foreach (['Admin', 'Phone'] as $prefix) {
            if (Str::startsWith($baseName, $prefix)) {
                $baseName = substr($baseName, strlen($prefix));
                break;
            }
        }
        $modelName = $model ?: $baseName;

        // 通用变量：模板直接用 {{ path }} / {{ model-name }}
        $facadeParams = ['name' => $param, '--path' => $path, '--model-name' => $modelName];
        $facadeServiceParams = ['name' => $param, '--path' => $path, '--model-name' => $modelName];

        if ($type = $this->option('type')) {
			$facadeParams['--type'] = $type;
            $facadeServiceParams['--type'] = $type;
        }

		$this->call('make:facade',$facadeParams);
        $this->call('make:facade-service', $facadeServiceParams);
    }
}
