<?php

namespace Sunqianhu\Helper\Excel;

use Exception;
use InvalidArgumentException;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Sunqianhu\Helper\File;

class RowReader
{
    /**
     * 读取指定行数的数据
     * @param string $path excel文件路径
     * @param int $startRowNumber 开始行号
     * @param int $endRowNumber 结束行号
     * @return array
     * @throws Exception
     */
    public function getRows($path, $startRowNumber, $endRowNumber)
    {
        $startRowNumber = (int)$startRowNumber;
        $endRowNumber = (int)$endRowNumber;
        if ($startRowNumber < 1) {
            throw new InvalidArgumentException('开始行必须大于等于1');
        }
        if($endRowNumber < $startRowNumber){
            throw new InvalidArgumentException('结束行必须大于开始行');
        }

        $file = new File();
        $fullPath = $file->getFullPath($path);
        if (!is_file($fullPath)) {
            throw new InvalidArgumentException('Excel文件不存在');
        }

        $reader = IOFactory::createReaderForFile($fullPath);
        $reader->setReadDataOnly(false); //读取单元格格式（单元格计算后的数据）
        $rowReaderFilter = new RowReaderFilter(); //底层过滤器
        $rowReaderFilter->setRange($startRowNumber, $endRowNumber);
        $reader->setReadFilter($rowReaderFilter);

        $spreadsheet = $reader->load($fullPath);
        $activeSheet = $spreadsheet->getActiveSheet();

        try {
            $endRowNumber = min($endRowNumber - 1, $activeSheet->getHighestDataRow());
            if ($endRowNumber < $startRowNumber) {
                return [];
            }
            $range = 'A' . $startRowNumber . ':'. $activeSheet->getHighestDataColumn() . $endRowNumber;
            $rows = $activeSheet->rangeToArray(
                $range, //要读取的单元格范围
                null, //空单元格填充值null
                true, //是否计算公式，返回公式计算后的结果，而不是公式字符串（如返回 100 而不是 =50+50）。
                true, //是否格式化数据，根据 Excel 中设置的单元格格式返回数据（如将日期序列号转换为 2023-10-01 字符串）
                true, //是否返回单元格引用，传入 true 时，返回的数组中内层的键是列标（如 'A', 'B', 'C'），而不是数字索引。
                false //是否忽略隐藏行/列，传入 false 表示不忽略，即隐藏的行和列的数据也会被读取出来。
            );
            return $rows;
        } finally {
            $spreadsheet->disconnectWorksheets();
            unset($reader);
            unset($rowReaderFilter);
            unset($spreadsheet);
            unset($activeSheet);
        }
    }
}