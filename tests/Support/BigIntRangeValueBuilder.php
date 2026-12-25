<?php

declare(strict_types=1);

namespace Yiisoft\Db\Pgsql\Tests\Support;

use Yiisoft\Db\Pgsql\Column\BigIntColumn;
use Yiisoft\Db\Pgsql\Expression\Builder\AbstractRangeValueBuilder;
use Yiisoft\Db\Pgsql\Expression\Int8RangeValue;
use Yiisoft\Db\Schema\Column\ColumnInterface;

/**
 * Builds range values using a bigint column regardless of PHP integer size.
 *
 * @extends AbstractRangeValueBuilder<Int8RangeValue>
 */
final class BigIntRangeValueBuilder extends AbstractRangeValueBuilder
{
    protected function getBoundColumn(): ColumnInterface
    {
        return new BigIntColumn();
    }
}
