<?php

namespace Sunqianhu\Helper\Excel;

use PhpOffice\PhpSpreadsheet\Reader\IReadFilter;

class RowReaderFilter implements IReadFilter
{
    private $startRowNumber = 0;
    private $endRowNumber = 0;

    /**
     * 设置范围
     * @param $startRowNumber
     * @param $endRowNumber
     * @return void
     */
    public function setRange($startRowNumber, $endRowNumber) {
        $this->startRowNumber = $startRowNumber;
        $this->endRowNumber = $endRowNumber;
    }

    /**
     * 读取单元格
     * @param $columnAddress
     * @param $row
     * @param $worksheetName
     * @return bool
     */
    public function readCell($columnAddress, $row, $worksheetName = ''): bool
    {
        if ($row >= $this->startRowNumber && $row < $this->endRowNumber) {
            return true;
        }
        return false;
    }
}
