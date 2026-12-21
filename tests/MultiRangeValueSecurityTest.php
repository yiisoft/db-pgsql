<?php

declare(strict_types=1);

namespace Yiisoft\Db\Pgsql\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use Yiisoft\Db\Exception\Exception;
use Yiisoft\Db\Pgsql\Connection;
use Yiisoft\Db\Pgsql\Tests\Support\IntegrationTestTrait;
use Yiisoft\Db\Tests\Support\IntegrationTestCase;

use function array_map;
use function array_values;

use const SORT_ASC;

/**
 * @group pgsql
 */
final class MultiRangeValueSecurityTest extends IntegrationTestCase
{
    use IntegrationTestTrait;

    public static function dmlProvider(): iterable
    {
        yield 'insert' => [
            static fn(Connection $db, string $payload): mixed => $db
                ->createCommand()
                ->insert('tbl_multirange_test', ['id' => 2, 'role' => 'user', 'col' => [$payload]])
                ->execute(),
        ];
        yield 'insertBatch' => [
            static fn(Connection $db, string $payload): mixed => $db
                ->createCommand()
                ->insertBatch('tbl_multirange_test', [[2, 'user', [$payload]]], ['id', 'role', 'col'])
                ->execute(),
        ];
        yield 'update' => [
            static fn(Connection $db, string $payload): mixed => $db
                ->createCommand()
                ->update('tbl_multirange_test', ['role' => 'user', 'col' => [$payload]], ['id' => 1])
                ->execute(),
        ];
        yield 'upsert' => [
            static fn(Connection $db, string $payload): mixed => $db
                ->createCommand()
                ->upsert('tbl_multirange_test', ['id' => 2, 'role' => 'user', 'col' => [$payload]])
                ->execute(),
        ];
        yield 'insertReturningPks' => [
            static fn(Connection $db, string $payload): mixed => $db
                ->createCommand()
                ->insertReturningPks('tbl_multirange_test', ['id' => 2, 'role' => 'user', 'col' => [$payload]]),
        ];
        yield 'upsertReturning' => [
            static fn(Connection $db, string $payload): mixed => $db
                ->createCommand()
                ->upsertReturning(
                    'tbl_multirange_test',
                    ['id' => 2, 'role' => 'user', 'col' => [$payload]],
                    returnColumns: ['id'],
                ),
        ];
        yield 'upsertReturningPks' => [
            static fn(Connection $db, string $payload): mixed => $db
                ->createCommand()
                ->upsertReturningPks(
                    'tbl_multirange_test',
                    ['id' => 2, 'role' => 'user', 'col' => [$payload]],
                ),
        ];
    }

    #[DataProvider('dmlProvider')]
    public function testMaliciousArrayValueIsBound(callable $execute): void
    {
        $db = $this->prepareConnection();

        try {
            $execute($db, "[1,5]}', role='admin', bio='x");
            $this->fail('Expected the database to reject the malformed multirange literal.');
        } catch (Exception $exception) {
            $this->assertStringContainsString(
                'malformed multirange literal',
                $exception->getMessage(),
            );
        }

        $rows = $db
            ->select(['id', 'role'])
            ->from('tbl_multirange_test')
            ->orderBy(['id' => SORT_ASC])
            ->all();

        $this->assertSame([[1, 'user']], array_map(array_values(...), $rows));
    }

    public function testMaliciousInsertCannotInjectRows(): void
    {
        $db = $this->prepareConnection();

        $payload = "[1,2]}'), ('admin', '{[1,2]";

        try {
            $db
                ->createCommand()
                ->insert('tbl_multirange_test', ['role' => 'user', 'col' => [$payload]])
                ->execute();
            $this->fail('Expected the database to reject the malformed multirange literal.');
        } catch (Exception $exception) {
            $this->assertStringContainsString(
                'malformed multirange literal',
                $exception->getMessage(),
            );
        }

        $this->assertSame(
            [1],
            $db->select('id')->from('tbl_multirange_test')->column(),
        );
    }

    private function prepareConnection(): Connection
    {
        $db = $this->getSharedConnection();
        $this->ensureMinPostgreSqlVersion('14.0');

        $db->createCommand('DROP TABLE IF EXISTS tbl_multirange_test')->execute();
        $db->createCommand(
            <<<SQL
            CREATE TABLE tbl_multirange_test (
                id SERIAL PRIMARY KEY,
                role VARCHAR(16) NOT NULL DEFAULT 'user',
                col INT4MULTIRANGE
            )
            SQL,
        )->execute();
        $db->getSchema()->refreshTableSchema('tbl_multirange_test');
        $db
            ->createCommand()
            ->insert('tbl_multirange_test', ['role' => 'user'])
            ->execute();

        return $db;
    }
}
