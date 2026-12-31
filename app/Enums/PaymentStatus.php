<?php

declare(strict_types=1);

namespace App\Enums;

enum PaymentStatus: string
{
    case Pending = 'pending';
    case Authorized = 'authorized';
    case Processing = 'processing';
    case Succeeded = 'succeeded';
    case Failed = 'failed';
    case PartiallyRefunded = 'partially_refunded';
    case Refunded = 'refunded';
    case NeedsReview = 'needs_review';

    public function canTransitionTo(self $next): bool
    {
        if ($this === $next) {
            return true;
        }

        return match ($this) {
            self::Pending => in_array($next, [self::Authorized, self::Processing, self::Failed, self::NeedsReview], true),
            self::Authorized => in_array($next, [self::Processing, self::Succeeded, self::Failed, self::NeedsReview], true),
            self::Processing => in_array($next, [self::Succeeded, self::Failed, self::NeedsReview], true),
            self::Succeeded => in_array($next, [self::PartiallyRefunded, self::Refunded, self::NeedsReview], true),
            self::PartiallyRefunded => in_array($next, [self::Refunded, self::NeedsReview], true),
            self::NeedsReview => in_array($next, [self::Succeeded, self::Failed, self::Refunded], true),
            self::Failed, self::Refunded => false,
        };
    }
}