<?php

/**
 * @copyright Copyright (C) Ibexa AS. All rights reserved.
 * @license For full copyright and license information view LICENSE file distributed with this source code.
 */
declare(strict_types=1);

namespace Ibexa\Tests\CorePersistence\Doctrine\Type;

use DateTime;
use DateTimeImmutable;
use DateTimeInterface;
use DateTimeZone;
use Doctrine\DBAL\Platforms\SqlitePlatform;
use Doctrine\DBAL\Types\Type;
use Ibexa\Contracts\CorePersistence\Doctrine\Type\UtcDateTimeImmutableType;
use PHPUnit\Framework\TestCase;

/**
 * @covers \Ibexa\Contracts\CorePersistence\Doctrine\Type\UtcDateTimeImmutableType
 */
final class UtcDateTimeImmutableTypeTest extends TestCase
{
    private string $previousTimezone;

    private Type $type;

    private SqlitePlatform $platform;

    protected function setUp(): void
    {
        $this->previousTimezone = date_default_timezone_get();
        date_default_timezone_set('Europe/Paris');

        if (!Type::hasType(UtcDateTimeImmutableType::NAME)) {
            Type::addType(UtcDateTimeImmutableType::NAME, UtcDateTimeImmutableType::class);
        }

        $this->type = Type::getType(UtcDateTimeImmutableType::NAME);
        $this->platform = new SqlitePlatform();
    }

    protected function tearDown(): void
    {
        date_default_timezone_set($this->previousTimezone);
    }

    /**
     * @dataProvider provideDateTimeForDatabaseConversion
     */
    public function testConvertToDatabaseValueStoresUtc(DateTimeInterface $value): void
    {
        $before = $value->format('Y-m-d H:i P');

        self::assertSame('2026-10-09 22:00:00', $this->type->convertToDatabaseValue($value, $this->platform));
        self::assertSame($before, $value->format('Y-m-d H:i P'), 'Input must not be mutated.');
    }

    /**
     * @return iterable<string, array{DateTimeInterface}>
     */
    public static function provideDateTimeForDatabaseConversion(): iterable
    {
        yield 'immutable in local timezone' => [
            new DateTimeImmutable('2026-10-10 00:00:00', new DateTimeZone('Europe/Paris')),
        ];

        yield 'immutable in UTC' => [
            new DateTimeImmutable('2026-10-09 22:00:00', new DateTimeZone('UTC')),
        ];

        yield 'mutable in local timezone' => [
            new DateTime('2026-10-10 00:00:00', new DateTimeZone('Europe/Paris')),
        ];
    }

    public function testConvertToPHPValueReadsAsUtcAndReturnsDefaultTimezone(): void
    {
        $result = $this->type->convertToPHPValue('2026-10-09 22:00:00', $this->platform);

        self::assertInstanceOf(DateTimeImmutable::class, $result);
        self::assertSame(1791583200, $result->getTimestamp());
        self::assertSame('Europe/Paris', $result->getTimezone()->getName());
        self::assertSame('2026-10-10 00:00', $result->format('Y-m-d H:i'));
    }

    public function testNullPassesThrough(): void
    {
        self::assertNull($this->type->convertToDatabaseValue(null, $this->platform));
        self::assertNull($this->type->convertToPHPValue(null, $this->platform));
    }

    /**
     * @dataProvider provideDateTimeForPHPConversion
     */
    public function testConvertToPHPValueReturnsDateTimeInDefaultTimezone(DateTimeInterface $value): void
    {
        $result = $this->type->convertToPHPValue($value, $this->platform);

        self::assertInstanceOf(DateTimeImmutable::class, $result);
        self::assertSame(1791583200, $result->getTimestamp());
        self::assertSame('Europe/Paris', $result->getTimezone()->getName());
    }

    /**
     * @return iterable<string, array{DateTimeInterface}>
     */
    public static function provideDateTimeForPHPConversion(): iterable
    {
        yield 'immutable in UTC' => [
            new DateTimeImmutable('2026-10-09 22:00:00', new DateTimeZone('UTC')),
        ];

        yield 'mutable in UTC' => [
            new DateTime('2026-10-09 22:00:00', new DateTimeZone('UTC')),
        ];
    }
}
