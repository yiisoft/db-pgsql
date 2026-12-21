<?php

declare(strict_types=1);

namespace Yiisoft\Db\Pgsql\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use Yiisoft\Db\Constant\DataType;
use Yiisoft\Db\Expression\Expression;
use Yiisoft\Db\Expression\Value\Param;
use Yiisoft\Db\Pgsql\Expression\Builder\MultiRangeValueBuilder;
use Yiisoft\Db\Pgsql\Expression\Int4RangeValue;
use Yiisoft\Db\Pgsql\Expression\MultiRangeValue;
use Yiisoft\Db\Pgsql\Tests\Support\IntegrationTestTrait;
use Yiisoft\Db\Tests\Support\IntegrationTestCase;

/**
 * @group pgsql
 */
final class MultiRangeValueBuilderTest extends IntegrationTestCase
{
    use IntegrationTestTrait;

    public static function buildProvider(): array
    {
        return [
            'empty' => [
                new MultiRangeValue(),
                [':qp0' => new Param('{}', DataType::STRING)],
            ],
            'single range' => [
                new MultiRangeValue('[1,5]'),
                [':qp0' => new Param('{[1,5]}', DataType::STRING)],
            ],
            'multiple ranges' => [
                new MultiRangeValue('[1,5]', '[10,20)'),
                [':qp0' => new Param('{[1,5],[10,20)}', DataType::STRING)],
            ],
            'quoted ranges' => [
                new MultiRangeValue("'[1,5]'", "'[10,20)'"),
                [':qp0' => new Param('{[1,5],[10,20)}', DataType::STRING)],
            ],
            'range value' => [
                new MultiRangeValue(new Int4RangeValue(1, 5)),
                [':qp0' => new Param('{[1,5]}', DataType::STRING)],
            ],
            'expression' => [
                new MultiRangeValue(new Expression("'[1,5]'")),
                [':qp0' => new Param('{[1,5]}', DataType::STRING)],
            ],
            'injection payload' => [
                new MultiRangeValue("[1,5]}', role='admin', bio='x"),
                [':qp0' => new Param("{[1,5]}', role='admin', bio='x}", DataType::STRING)],
            ],
        ];
    }

    #[DataProvider('buildProvider')]
    public function testBuild(MultiRangeValue $value, array $expectedParams): void
    {
        $db = $this->getSharedConnection();
        $qb = $db->getQueryBuilder();

        $params = [];
        $builder = new MultiRangeValueBuilder($qb);

        $this->assertSame(':qp0', $builder->build($value, $params));
        $this->assertEquals($expectedParams, $params);
    }
}
