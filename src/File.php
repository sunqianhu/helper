<?php

namespace Sunqianhu\Helper;

use Exception;

class File
{
    /**
     * 得到访问url
     * @param string $path 路径
     * @throws Exception
     */
    public function getUrl($path)
    {
        $config = new Config();
        return rtrim($config->get('file.access_prefix'), '/') . '/' . ltrim($path, '/');
    }

    /**
     * 得到带域名的文件访问地址
     * @param string $path 相对于文件根目录的路径
     * @return string
     * @throws Exception
     */
    public function getUrlWithDomain(string $path): string
    {
        $config = new Config();
        return rtrim($config->get('file.access_prefix_with_domain'), '/') . '/' . ltrim($path, '/');
    }

    /**
     * 得到全路径
     * @param $path
     * @return string
     * @throws Exception
     */
    public function getFullPath($path){
        $config = new Config();
        return rtrim($config->get('file.root_path'), '/') . '/' . ltrim($path, '/');
    }

    /**
     * 删除文件
     * @param $path
     * @return void
     * @throws Exception
     */
    public function unlinkFile($path){
        if($path === ''){
            throw new Exception('路径参数不能为空');
        }
        $fullPath = $this->getFullPath($path);
        if(!file_exists($fullPath)){
            throw new Exception('文件不存在');
        }
        if(!is_file($fullPath)){
            throw new Exception('不是一个文件');
        }
        unlink($fullPath);
    }

    /**
     * 创建模块目录路径
     * @param $module
     * @return string
     * @throws Exception
     */
    public function makeModuleDirPath($module = ''){
        $path = '';
        $module = trim($module, '/');
        if ($module !== '') {
            $path = $module . '/';
        }
        $path .= date('Y/m/d') . '/'; // 目录

        $fullPath = $this->getFullPath($path);
        if (!is_dir($fullPath)) {
            if (!@mkdir($fullPath, 0755, true) && !is_dir($fullPath)) {
                throw new Exception('目录创建失败');
            }
        }

        return $path;
    }

    /**
     * 创建模块文件路径
     * @param string $module
     * @param string $ext
     * @return string
     * @throws Exception
     */
    public function makeModuleFilePath($module = '', $ext = '')
    {
        $dirPath = $this->makeModuleDirPath($module);
        $fileName = md5(time().bin2hex(random_bytes(16)));
        if($ext !== ''){
            $fileName .= '.'.$ext;
        }
        $path = $dirPath . $fileName;

        $fullPath = $this->getFullPath($path);
        if(file_exists($fullPath)){
           $path = $this->makeModuleFilePath($module, $ext);
        }

        return $path;
    }

    /**
     * 得到可读的文件大小
     * @param $byte
     * @param $precision
     * @return string
     * @throws Exception
     */
    public function getReadableSize($byte, $precision = 2)
    {
        if (!is_numeric($byte) || $byte < 0) {
            throw new Exception('文件大小必须是非负的有限数值');
        }
        if ($precision < 0) {
            throw new Exception('小数位数不能小于 0');
        }

        $units = ['B', 'KB', 'MB', 'GB', 'TB', 'PB', 'EB'];
        $size = (float)$byte;
        $unit = 0;
        while (round($size, $precision) >= 1024 && $unit < count($units) - 1) {
            $size /= 1024;
            $unit++;
        }

        return round($size, $precision) . $units[$unit];
    }
}
