<?php

namespace App\Jobs;

use App\Mail\DailySalesReportMail;
use App\Models\Order;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class SendDailySalesReport implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $todayOrders = Order::with('orderItems.product')
            ->whereDate('created_at', today())
            ->get();

        $admin = User::where('email', 'admin@example.com')->first();

        if ($admin && $todayOrders->isNotEmpty()) {
            Mail::to($admin->email)->send(new DailySalesReportMail($todayOrders));
        }
    }
}
