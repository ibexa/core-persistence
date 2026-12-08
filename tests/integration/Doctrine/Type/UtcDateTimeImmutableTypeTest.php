<?php

/**
 * @copyright Copyright (C) Ibexa AS. All rights reserved.
 * @license For full copyright and license information view LICENSE file distributed with this source code.
 */
declare(strict_types=1);

namespace Ibexa\Tests\Integration\CorePersistence\Doctrine\Type;

use DateTimeImmutable;
use DateTimeZone;
use Doctrine\DBAL\Types\Type;
use Ibexa\Contracts\CorePersistence\Doctrine\Type\UtcDateTimeImmutableType;
use Ibexa\Contracts\Test\Core\IbexaKernelTestCase;

/**
 * @covers \Ibexa\Bundle\CorePersistence\DependencyInjection\IbexaCorePersistenceExtension
 * @covers \Ibexa\Contracts\CorePersistence\Doctrine\Type\UtcDateTimeImmutableType
 */
final class UtcDateTimeImmutableTypeTest extends IbexaKernelTestCase
{
    public function testTypeIsRegisteredAndConvertsToUtc(): void
    {
        $connection = $this->getIbexaTestCore()->getDoctrineConnection();

        self::assertTrue(Type::hasType(UtcDateTimeImmutableType::NAME));

        $value = $connection->convertToDatabaseValue(
            new DateTimeImmutable('2026-10-10 00:00:00', new DateTimeZone('Europe/Paris')),
            UtcDateTimeImmutableType::NAME
        );

        self::assertSame('2026-10-09 22:00:00', $value);
    }
}
