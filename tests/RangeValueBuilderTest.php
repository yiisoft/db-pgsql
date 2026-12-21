<?php

declare(strict_types=1);

namespace Yiisoft\Db\Pgsql\Tests;

use DateTimeImmutable;
use PHPUnit\Framework\Attributes\DataProvider;
use Yiisoft\Db\Constant\DataType;
use Yiisoft\Db\Expression\ExpressionInterface;
use Yiisoft\Db\Expression\Value\Param;
use Yiisoft\Db\Pgsql\Expression\DateRangeValue;
use Yiisoft\Db\Pgsql\Expression\Int4RangeValue;
use Yiisoft\Db\Pgsql\Expression\Int8RangeValue;
use Yiisoft\Db\Pgsql\Expression\NumRangeValue;
use Yiisoft\Db\Pgsql\Expression\TsRangeValue;
use Yiisoft\Db\Pgsql\Expression\TsTzRangeValue;
use Yiisoft\Db\Pgsql\Tests\Support\BigIntRangeValueBuilder;
use Yiisoft\Db\Pgsql\Tests\Support\IntegrationTestTrait;
use Yiisoft\Db\Tests\Support\IntegrationTestCase;

use const PHP_INT_MAX;
use const PHP_INT_MIN;

/**
 * @group pgsql
 */
final class RangeValueBuilderTest extends IntegrationTestCase
{
    use IntegrationTestTrait;

    public static function buildProvider(): array
    {
        return [
            'int4 inclusive' => [new Int4RangeValue(1, 5), '[1,5]'],
            'int4 exclusive' => [new Int4RangeValue(1, 5, false, false), '(1,5)'],
            'int4 unbounded' => [new Int4RangeValue(null, null, false, false), '(,)'],
            'int8 inclusive' => [
                new Int8RangeValue(PHP_INT_MIN, PHP_INT_MAX),
                '[' . PHP_INT_MIN . ',' . PHP_INT_MAX . ']',
            ],
            'int8 exclusive' => [new Int8RangeValue('1', '5', false, false), '(1,5)'],
            'int8 unbounded' => [new Int8RangeValue(null, null, false, false), '(,)'],
            'num inclusive' => [new NumRangeValue(1.5, 5.5), '[1.5,5.5]'],
            'num unbounded' => [new NumRangeValue(null, null, false, false), '(,)'],
            'date inclusive' => [
                new DateRangeValue(new DateTimeImmutable('2024-01-01'), new DateTimeImmutable('2024-01-05')),
                '[2024-01-01,2024-01-05]',
            ],
            'timestamp inclusive' => [
                new TsRangeValue(
                    new DateTimeImmutable('2024-01-01 10:00:00'),
                    new DateTimeImmutable('2024-01-01 15:00:00'),
                ),
                '[2024-01-01 10:00:00.000000,2024-01-01 15:00:00.000000]',
            ],
            'timestamp with time zone inclusive' => [
                new TsTzRangeValue(
                    new DateTimeImmutable('2024-01-01 10:00:00+02:00'),
                    new DateTimeImmutable('2024-01-01 15:00:00+02:00'),
                ),
                '[2024-01-01 10:00:00.000000+02:00,2024-01-01 15:00:00.000000+02:00]',
            ],
        ];
    }

    #[DataProvider('buildProvider')]
    public function testBuild(ExpressionInterface $value, string $expectedLiteral): void
    {
        $db = $this->getSharedConnection();
        $qb = $db->getQueryBuilder();

        $params = [];
        $builder = $qb->getExpressionBuilder($value);

        $this->assertSame(':qp0', $builder->build($value, $params));
        $this->assertEquals(
            [':qp0' => new Param($expectedLiteral, DataType::STRING)],
            $params,
        );
    }

    public function testMaliciousBigIntBoundIsBoundAsParameter(): void
    {
        $db = $this->getSharedConnection();
        $qb = $db->getQueryBuilder();
        $payload = "9]', role='admin', bio='x";
        $value = new Int8RangeValue($payload, 5);
        $builder = new BigIntRangeValueBuilder($qb);

        $params = [];
        $sql = $builder->build($value, $params);

        $this->assertSame(':qp0', $sql);
        $this->assertEquals(
            [':qp0' => new Param('[' . $payload . ',5]', DataType::STRING)],
            $params,
        );
    }
}
