<?php

/**
 * @copyright Copyright (C) Ibexa AS. All rights reserved.
 * @license For full copyright and license information view LICENSE file distributed with this source code.
 */
declare(strict_types=1);

namespace Ibexa\Contracts\CorePersistence\Doctrine\Type;

use DateTime;
use DateTimeImmutable;
use DateTimeInterface;
use DateTimeZone;
use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\ConversionException;
use Doctrine\DBAL\Types\DateTimeImmutableType;

/**
 * Stores dates in UTC and returns them in the default PHP timezone.
 */
final class UtcDateTimeImmutableType extends DateTimeImmutableType
{
    public const NAME = 'ibexa_datetime_immutable_utc';

    public function getName(): string
    {
        return self::NAME;
    }

    /**
     * @param mixed $value
     */
    public function convertToDatabaseValue(
        $value,
        AbstractPlatform $platform
    ): ?string {
        if ($value instanceof DateTimeInterface) {
            $value = $value instanceof DateTime
                ? DateTimeImmutable::createFromMutable($value)
                : $value;
            $value = $value->setTimezone(new DateTimeZone('UTC'));
        }

        return parent::convertToDatabaseValue($value, $platform);
    }

    /**
     * @param mixed $value
     */
    public function convertToPHPValue(
        $value,
        AbstractPlatform $platform
    ): ?DateTimeImmutable {
        if ($value === null) {
            return null;
        }

        $defaultTimezone = new DateTimeZone(date_default_timezone_get());

        if ($value instanceof DateTimeInterface) {
            $value = $value instanceof DateTime
                ? DateTimeImmutable::createFromMutable($value)
                : $value;

            return $value->setTimezone($defaultTimezone);
        }

        $utc = new DateTimeZone('UTC');
        $format = $platform->getDateTimeFormatString();

        $dateTime = DateTimeImmutable::createFromFormat($format, $value, $utc);

        if ($dateTime === false) {
            try {
                $dateTime = new DateTimeImmutable($value, $utc);
            } catch (\Exception $e) {
                throw ConversionException::conversionFailedFormat($value, $this->getName(), $format, $e);
            }
        }

        return $dateTime->setTimezone($defaultTimezone);
    }
}
