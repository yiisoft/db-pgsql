<?php

declare(strict_types=1);

namespace Yiisoft\Db\Pgsql\Expression;

use Yiisoft\Db\Expression\ExpressionInterface;

final class MultiRangeValue implements ExpressionInterface
{
    /**
     * @var (string|ExpressionInterface)[]
     */
    public readonly array $ranges;

    public function __construct(
        string|ExpressionInterface ...$ranges,
    ) {
        $this->ranges = $ranges;
    }
}
