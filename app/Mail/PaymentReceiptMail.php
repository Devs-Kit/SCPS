<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Transaction;

class PaymentReceiptMail extends Mailable
{
    use Queueable, SerializesModels;

    public $transaction;

    /**
     * Create a new message instance.
     */
    public function __construct(Transaction $transaction)
    {
        $this->transaction = $transaction;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        $eventTitle = $this->transaction->event->title ?? $this->transaction->description ?? 'Payment';
        
        return $this->subject('Payment Receipt: ' . $eventTitle)
                    ->view('emails.payment-receipt');
    }
}