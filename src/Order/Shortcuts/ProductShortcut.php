<?php

namespace Wsmallnews\Shop\Order\Shortcuts;

use Wsmallnews\Order\Pipes\CommonPipes;
use Wsmallnews\Order\Shortcuts\Base;
use Wsmallnews\Order\Support\OrderPipes;
use Wsmallnews\Product\Pipes\Calc\Extra as CalcExtraPipe;
use Wsmallnews\Product\Pipes\Calc\Product as CalcProductPipe;
use Wsmallnews\Product\Pipes\Check\Extra as CheckExtraPipe;
use Wsmallnews\Product\Pipes\Check\Product as CheckProductPipe;
use Wsmallnews\Product\Pipes\Fetch\Product as FetchProductPipe;
use Wsmallnews\Product\Pipes\Summary\Extra as SummaryExtraPipe;
use Wsmallnews\Product\Pipes\Summary\Product as SummaryProductPipe;
use Wsmallnews\Shop\Order\Pipes\Creating\SnapshotAddress;

/**
 * 商城商品单配方（orders.type = 'product'）。
 *
 * 每个阶段的完整清单 = 通用段（CommonPipes）+ 商品域管道。商品域这一段的扩展
 * 交给 OrderPipes（见 Base::stage()），扩展包插管道只能插在商品域内部，碰不到
 * 通用段的头（费用结构初始化）和尾（聚合）；
 * 商城特有的动作逻辑（退款、失效补偿、以后发货收货）实现对应的 get*Pipes()。
 */
class ProductShortcut extends Base
{
    protected string $scene = 'product';

    public function getFetchPipes(): array
    {
        return $this->stage(OrderPipes::STAGE_FETCH, CommonPipes::fetch(), [
            'product' => FetchProductPipe::class,
        ]);
    }

    public function getCheckPipes(): array
    {
        return $this->stage(OrderPipes::STAGE_CHECK, CommonPipes::check(), [
            'product' => CheckProductPipe::class,
            'extra' => CheckExtraPipe::class,
        ]);
    }

    public function getCalcPipes(): array
    {
        return $this->stage(OrderPipes::STAGE_CALC, CommonPipes::calc(), [
            'product' => CalcProductPipe::class,
            'extra' => CalcExtraPipe::class,
        ]);
    }

    public function getSummaryPipes(): array
    {
        return $this->stage(OrderPipes::STAGE_SUMMARY, CommonPipes::summary(), [
            'product' => SummaryProductPipe::class,
            'extra' => SummaryExtraPipe::class,
        ]);
    }

    public function getCreatingPipes(): array
    {
        // 收货地址快照属于商城语义；库存在这里扣（后续库存包接入）
        return $this->stage(OrderPipes::STAGE_CREATING, CommonPipes::creating(), [
            'address' => SnapshotAddress::class,
        ]);
    }

    public function getRefundPipes(): array
    {
        // 退款前置：可退金额、渠道拆分（后续退款包接入）
        return $this->stage(OrderPipes::STAGE_REFUND, [], []);
    }

    public function getInvalidPipes(): array
    {
        // 关单补偿：库存回退、优惠券退回、积分回退（后续接入）
        return $this->stage(OrderPipes::STAGE_INVALID, [], []);
    }
}
