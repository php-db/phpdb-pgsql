<?php

declare(strict_types=1);

namespace PhpDbTest\Pgsql\Container;

use PhpDb\Adapter\Exception\InvalidConnectionParametersException;
use PhpDb\Pgsql\Connection;
use PhpDb\Pgsql\Container\ConnectionInterfaceFactory;
use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Psr\Container\ContainerInterface;

#[Group('unit')]
#[CoversMethod(ConnectionInterfaceFactory::class, '__invoke')]
final class ConnectionInterfaceFactoryTest extends TestCase
{
    /**
     * @return array<string, array{array<string, mixed>|null}>
     */
    public static function missingConnectionProvider(): array
    {
        return [
            'no options'           => [null],
            'empty options'        => [[]],
            'null connection'      => [['connection' => null]],
            'empty connection'     => [['connection' => []]],
            'non-array connection' => [['connection' => 'host=localhost']],
        ];
    }

    #[Test]
    public function buildsAConnectionFromTheSuppliedParameters(): void
    {
        $factory    = new ConnectionInterfaceFactory();
        $parameters = ['host' => 'localhost', 'dbname' => 'phpdb_test'];

        $connection = $factory(
            $this->createStub(ContainerInterface::class),
            Connection::class,
            ['connection' => $parameters],
        );

        static::assertSame($parameters, $connection->getConnectionParameters());
    }

    #[Test]
    #[DataProvider('missingConnectionProvider')]
    public function rejectsOptionsWithoutAUsableConnectionArray(?array $options): void
    {
        $factory = new ConnectionInterfaceFactory();

        $this->expectException(InvalidConnectionParametersException::class);
        $this->expectExceptionMessage(
            'Connection configuration must be an array of parameters passed via $options["connection"]',
        );

        $factory($this->createStub(ContainerInterface::class), Connection::class, $options);
    }
}
