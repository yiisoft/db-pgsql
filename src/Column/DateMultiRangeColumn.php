<?php

declare(strict_types=1);

namespace Yiisoft\Db\Pgsql\Column;

use Yiisoft\Db\Pgsql\Constant\PgsqlColumnType;
use Yiisoft\Db\Pgsql\Expression\DateRangeValue;
use Yiisoft\Db\Schema\Column\ColumnInterface;

/**
 * @extends AbstractMultiRangeColumn<DateRangeValue>
 */
final class DateMultiRangeColumn extends AbstractMultiRangeColumn
{
    protected const DEFAULT_TYPE = PgsqlColumnType::DATEMULTIRANGE; // @phpstan-ignore classConstant.phpDocType

    protected function getRangeColumn(): ColumnInterface
    {
        return new DateRangeColumn();
    }
}
