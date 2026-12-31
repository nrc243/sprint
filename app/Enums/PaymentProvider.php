<?php

declare(strict_types=1);

namespace App\Enums;

enum PaymentProvider: string
{
    case Razorpay = 'razorpay';
    case Cashfree = 'cashfree';
    case Payu = 'payu';
    case Paytm = 'paytm';
    case Easebuzz = 'easebuzz';
    case Stripe = 'stripe';
    case Payjunction = 'payjunction';
    case WechatPay = 'wechat_pay';
    case Alipay = 'alipay';

    public function supportsCapture(): bool
    {
        return match ($this) {
            self::Stripe, self::Payjunction => true,
            default => false,
        };
    }
}