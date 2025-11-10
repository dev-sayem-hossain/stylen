<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Queue\SerializesModels;

class OrderInvoiceMail extends Mailable
{
    use Queueable, SerializesModels;

    public $order;

    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    public function build()
    {
        $pdf = Pdf::loadView('invoices.invoice', ['order' => $this->order]);
    
        return $this->subject('Your Order Invoice - ' . $this->order->invoice_no)
                    ->markdown('emails.invoice')   // markdown method ব্যবহার করো
                    ->attachData($pdf->output(), 'invoice-'.$this->order->invoice_no.'.pdf', [
                        'mime' => 'application/pdf',
                    ])
                    ->with([
                        'order' => $this->order,
                    ]);
    }
    
    
}
