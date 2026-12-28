<?php

namespace Sunqianhu\Helper;

use Exception;

class FileLog
{
    private $fullPathFile;

    /**
     * 构造函数
     * @param $fileName
     * @throws Exception
     */
    public function __construct($fileName = 'default')
    {
        $config = new Config();
        $config = $config->get('file_log');
        if(!isset($config['full_directory']) || trim($config['full_directory']) === ''){
            throw new Exception('请配置文件日志所在目录');
        }
        $fullPathDirectory = $config['full_path_directory'];
        $fullPathDirectory = rtrim($fullPathDirectory, '/').'/'.date('Y/m/d/');
        if (!@mkdir($fullPathDirectory, 0755, true) && !is_dir($fullPathDirectory)) {
            throw new Exception('日志目录创建失败');
        }
        $fullPathFile = $fullPathDirectory.$fileName.'.log';
        $this->fullPathFile = $fullPathFile;
    }

    /**
     * 消息日志
     */
    public function info($content){
        $content = '[info] '.date('Y-m-d H:i:s').' '.$content.PHP_EOL;
        file_put_contents($this->fullPathFile, $content, FILE_APPEND);
    }

    /**
     * 预警日志
     * @param $content
     * @return void
     */
    public function warning($content)
    {
        $content = '[warning] '.date('Y-m-d H:i:s').' '.$content.PHP_EOL;
        file_put_contents($this->fullPathFile, $content, FILE_APPEND);
    }

    /**
     * 错误日志
     * @param $content
     * @return void
     */
    public function error($content){
        $content = '[error] '.date('Y-m-d H:i:s').' '.$content.PHP_EOL;
        file_put_contents($this->fullPathFile, $content, FILE_APPEND);
    }

    /**
     * 成功日志
     * @param $content
     * @return void
     */
    public function success($content){
        $content = '[success] '.date('Y-m-d H:i:s').' '.$content.PHP_EOL;
        file_put_contents($this->fullPathFile, $content, FILE_APPEND);
    }
}