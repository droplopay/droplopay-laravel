<?php

namespace DroploPay\Laravel\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static array createCharge(array $data)
 * @method static array verifyPayment(string $invoiceId)
 * @method static bool  isPaid(string $invoiceId)
 *
 * @see \DroploPay\DroploPay
 */
class DroploPay extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \DroploPay\DroploPay::class;
    }
}
