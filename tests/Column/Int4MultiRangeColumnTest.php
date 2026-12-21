<?php

declare(strict_types=1);

namespace Yiisoft\Db\Pgsql\Tests\Column;

use PHPUnit\Framework\Attributes\DataProvider;
use Yiisoft\Db\Exception\Exception;
use Yiisoft\Db\Pgsql\Connection;
use Yiisoft\Db\Pgsql\Expression\Int4RangeValue;
use Yiisoft\Db\Pgsql\Expression\MultiRangeValue;
use Yiisoft\Db\Pgsql\Tests\Support\IntegrationTestTrait;
use Yiisoft\Db\Tests\Support\IntegrationTestCase;

final class Int4MultiRangeColumnTest extends IntegrationTestCase
{
    use IntegrationTestTrait;

    public static function dataBase(): iterable
    {
        yield ['{[1,6),[10,20)}', '{[1,5],[10,20)}'];
        yield ['{[2,5),[10,20)}', '{(1,5),[10,20)}'];
        yield ['{[1,5),[10,20)}', '{[1,5),[10,20)}'];
        yield ['{[2,6),[10,20)}', '{(1,5],[10,20)}'];
        yield ['{[1,6),[20,30)}', '{[1,5],[20,30)}'];
        yield ['{[1,)}', '{[1,)}'];
        yield ['{(,11)}', '{(,10]}'];
        yield ['{(,)}', '{(,)}'];
        yield ['{}', '{empty}'];
        yield ['{}', '{}'];
        yield ['{[1,6),[10,15),[20,25)}', '{[1,5],[10,15),[20,25)}'];
        yield ['{[1,6),[10,15),[20,25)}', ['[1,5]', '[10,15)', '[20,25)']];
        yield ['{}', []];
        yield [
            '{[1,8)}',
            [
                new Int4RangeValue(1, 5),
                new Int4RangeValue(2, 8, false, false),
            ],
        ];
        yield ['{[1,4),[7,10)}', [new Int4RangeValue(1, 3), new Int4RangeValue(7, 9)]];
        yield ['{[1,6),[10,15),[20,25)}', new MultiRangeValue('[1,5]', '[10,15)', '[20,25)')];
        yield ['{}', new MultiRangeValue()];
        yield [
            '{[1,8)}',
            new MultiRangeValue(
                new Int4RangeValue(1, 5),
                new Int4RangeValue(2, 8, false, false),
            ),
        ];
    }

    #[DataProvider('dataBase')]
    public function testBase(mixed $expectedColumnValue, mixed $value): void
    {
        $db = $this->prepareConnection(['{[1,10),[20,30]}', '{[40,50)}']);

        $db->createCommand()->insert('tbl_test', ['col' => $value])->execute();

        $result = $db->select('col')->from('tbl_test')->where(['id' => 3])->one();

        $this->assertIsArray($result);
        $this->assertSame($expectedColumnValue, $result['col']);
    }

    public static function dataPhpTypecast(): iterable
    {
        yield 'empty' => [[], '{}'];
        yield [
            [
                new Int4RangeValue(1, 6, true, false),
                new Int4RangeValue(10, 20, true, false),
            ],
            '{[1,5],[10,20)}',
        ];
        yield [
            [
                new Int4RangeValue(null, 6, false, false),
                new Int4RangeValue(10, null, true, false),
            ],
            '{[,5],[10,)}',
        ];
    }

    #[DataProvider('dataPhpTypecast')]
    public function testPhpTypecast(array $expected, string $value): void
    {
        $db = $this->prepareConnection([$value]);

        $result = $db->select('col')->from('tbl_test')->where(['id' => 1])->withTypecasting()->one();

        $this->assertEquals($expected, $result['col']);
    }

    public function testMaliciousArrayValueIsBound(): void
    {
        $db = $this->prepareConnection();

        $range = '[1,5]';
        $payload = $range . "}'), ('{" . $range;

        try {
            $db->createCommand()->insert('tbl_test', ['col' => [$payload]])->execute();
            $this->fail('Expected the database to reject the malformed multirange literal.');
        } catch (Exception $exception) {
            $this->assertStringContainsString(
                'malformed multirange literal',
                $exception->getMessage(),
            );
        }

        $this->assertSame(0, $db->select('id')->from('tbl_test')->count());
    }

    /**
     * @psalm-param list<string> $values
     */
    private function prepareConnection(array $values = []): Connection
    {
        $db = $this->getSharedConnection();
        $this->ensureMinPostgreSqlVersion('14.0');

        $db->createCommand('DROP TABLE IF EXISTS tbl_test')->execute();
        $db->createCommand(
            <<<SQL
            CREATE TABLE tbl_test (
                id SERIAL PRIMARY KEY,
                col INT4MULTIRANGE
            );
            SQL,
        )->execute();

        if ($values !== []) {
            $valuesClause = implode(
                ', ',
                array_map(
                    static fn(string $value): string => "('$value')",
                    $values,
                ),
            );
            $db
                ->createCommand("INSERT INTO tbl_test (col) VALUES $valuesClause")
                ->execute();
        }

        return $db;
    }
}
