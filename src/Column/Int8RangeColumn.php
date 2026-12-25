<?php

declare(strict_types=1);

namespace Yiisoft\Db\Pgsql\Column;

use Yiisoft\Db\Pgsql\Constant\PgsqlColumnType;
use Yiisoft\Db\Pgsql\Expression\Int8RangeValue;

/**
 * @extends AbstractRangeColumn<Int8RangeValue>
 */
final class Int8RangeColumn extends AbstractRangeColumn
{
    protected const DEFAULT_TYPE = PgsqlColumnType::INT8RANGE; // @phpstan-ignore classConstant.phpDocType

    public function phpTypecast(mixed $value): ?Int8RangeValue
    {
        return parent::phpTypecast($value);
    }

    protected function getBoundColumn(): BigIntColumn|IntegerColumn
    {
        return RangeBoundColumnFactory::int8();
    }

    protected function createRangeValue(?string $lower, ?string $upper, bool $includeLower, bool $includeUpper): Int8RangeValue
    {
        $column = $this->getBoundColumn();
        return new Int8RangeValue(
            $column->phpTypecast($lower),
            $column->phpTypecast($upper),
            $includeLower,
            $includeUpper,
        );
    }
}
