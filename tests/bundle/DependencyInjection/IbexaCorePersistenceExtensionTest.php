<?php

/**
 * @copyright Copyright (C) Ibexa AS. All rights reserved.
 * @license For full copyright and license information view LICENSE file distributed with this source code.
 */
declare(strict_types=1);

namespace Ibexa\Tests\Bundle\CorePersistence\DependencyInjection;

use Ibexa\Bundle\CorePersistence\DependencyInjection\IbexaCorePersistenceExtension;
use Ibexa\Contracts\CorePersistence\Doctrine\Type\UtcDateTimeImmutableType;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\Extension;

/**
 * @covers \Ibexa\Bundle\CorePersistence\DependencyInjection\IbexaCorePersistenceExtension
 */
final class IbexaCorePersistenceExtensionTest extends TestCase
{
    public function testPrependRegistersUtcDateTimeTypeWhenDoctrineIsLoaded(): void
    {
        $container = new ContainerBuilder();
        $container->registerExtension($this->createDoctrineExtensionStub());

        (new IbexaCorePersistenceExtension())->prepend($container);

        self::assertSame(
            [
                [
                    'dbal' => [
                        'types' => [
                            UtcDateTimeImmutableType::NAME => UtcDateTimeImmutableType::class,
                        ],
                    ],
                ],
            ],
            $container->getExtensionConfig('doctrine')
        );
    }

    public function testPrependDoesNothingWithoutDoctrine(): void
    {
        $container = new ContainerBuilder();

        (new IbexaCorePersistenceExtension())->prepend($container);

        self::assertSame([], $container->getExtensionConfig('doctrine'));
    }

    private function createDoctrineExtensionStub(): Extension
    {
        return new class() extends Extension {
            /**
             * @param array<mixed> $configs
             */
            public function load(
                array $configs,
                ContainerBuilder $container
            ): void {}

            public function getAlias(): string
            {
                return 'doctrine';
            }
        };
    }
}
