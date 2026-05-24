<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Payment; // Import the Payment model

class ReceiptMail extends Mailable
{
    use Queueable, SerializesModels;

    public $payment; // Variable to store the payment data

    // Constructor to initialize the payment data when the mail is called
    public function __construct(Payment $payment)
    {
        $this->payment = $payment;
    }

    // This function sets the Email Subject and the UI View template
    public function build()
    {
        return $this->subject('Locker Rental Payment Receipt - Kinetic-Vault')
                    ->view('emails.receipt'); // We will design this UI view file next
    }
}