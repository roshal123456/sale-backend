<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Sale;
use App\Models\User;
use App\Events\SaleCreated;

class SendSaleNotification extends Command
{
    protected $signature = 'sale:notify {sale_id}';

    protected $description = 'Send sale notification to all users';

    public function handle()
    {
        $saleId = $this->argument('sale_id');
            $sale = Sale::find($saleId);
            if (!$sale) {
                $this->error('Sale not found!');
                return 1;
            }

            event(new SaleCreated($sale));

            $this->info('Event broadcasted for Sale ID: ' . $saleId);

            return 0;
    }
}