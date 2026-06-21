<?php

namespace App\Events;

use App\Models\Sale;
use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;

class SaleCreated implements ShouldBroadcast
{
    use SerializesModels;

    public $sale;

    public function __construct(Sale $sale)
    {
        $this->sale = $sale;
    }

    public function broadcastOn()
    {
        return new Channel('sales-channel'); // PUBLIC channel
    }

    public function broadcastAs()
    {
        return 'sale.created';
    }

    public function broadcastWith()
    {
        return [
            'id' => $this->sale->id,
            'invoice_number' => $this->sale->invoice_number,
            'grand_total' => $this->sale->grand_total,
        ];
    }
}