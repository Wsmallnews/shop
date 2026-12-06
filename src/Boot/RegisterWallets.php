<?php

namespace Wsmallnews\Shop\Boot;

use Wsmallnews\Shop\ShopPlugin;
use Wsmallnews\Wallet\Facades\Wallet;

/**
 * Wallet types the shop module offers.
 */
final class RegisterWallets
{
    public function register(): void
    {
        // No currency_code and no anchor_rate keeps the balance in the base currency, one to one.
        // A hard-coded currency would break the boot of any deployment on another base currency.
        Wallet::registers(app(ShopPlugin::class)->getId(), [
            'balance' => [
                'name' => __('sn-shop::shop.wallets.balance'),
                'decimals' => 2,
            ],
        ]);
    }
}
