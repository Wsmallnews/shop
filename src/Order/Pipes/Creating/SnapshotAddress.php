<?php

namespace Wsmallnews\Shop\Order\Pipes\Creating;

use Closure;
use Wsmallnews\Order\Contracts\Pipes\CreatingPipeInterface;
use Wsmallnews\Order\Exceptions\OrderFlowException;
use Wsmallnews\Order\Models\OrderAddress;
use Wsmallnews\Order\OrderRocket;
use Wsmallnews\Profile\Support\Utils as ProfileUtils;

/**
 * Address snapshot of a shop order.
 *
 * The order package only carries the address id; which address may be used and
 * how it is frozen onto the order is mall business, so it lives here next to the
 * other creating pipes.
 *
 * The ownership check runs before the chain, the snapshot after it: by then the
 * order row exists (CreateAction writes it as the chain's driver), so the
 * snapshot has an order to attach to.
 */
class SnapshotAddress implements CreatingPipeInterface
{
    public function creating(OrderRocket $context, Closure $next): OrderRocket
    {
        $addressId = (int) $context->getParam('address_id', 0);

        if ($addressId <= 0) {
            return $next($context);
        }

        $buyer = $context->getBuyer();

        if (! $buyer) {
            throw new OrderFlowException(__('sn-order::order.errors.address_requires_buyer'), $context);
        }

        $addressModel = ProfileUtils::getAddressModel();

        $address = $addressModel::query()
            ->whereKey($addressId)
            ->where('owner_type', $buyer->getMorphClass())
            ->where('owner_id', $buyer->getKey())
            ->first();

        if (! $address) {
            throw new OrderFlowException(__('sn-profile::profile.errors.address_not_owned'), $context);
        }

        $response = $next($context);

        if ($order = $context->getOrder()) {
            OrderAddress::snapshot($order, $address);
        }

        return $response;
    }
}
