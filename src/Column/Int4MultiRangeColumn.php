<?php

declare(strict_types=1);

namespace Yiisoft\Db\Pgsql\Column;

use Yiisoft\Db\Pgsql\Constant\PgsqlColumnType;
use Yiisoft\Db\Pgsql\Expression\Int4RangeValue;
use Yiisoft\Db\Schema\Column\ColumnInterface;

/**
 * @extends AbstractMultiRangeColumn<Int4RangeValue>
 */
final class Int4MultiRangeColumn extends AbstractMultiRangeColumn
{
    protected const DEFAULT_TYPE = PgsqlColumnType::INT4MULTIRANGE; // @phpstan-ignore classConstant.phpDocType

    protected function getRangeColumn(): ColumnInterface
    {
        return new Int4RangeColumn();
    }
}
