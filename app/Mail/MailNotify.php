<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Swift_Image;
class MailNotify extends Mailable
{
    use Queueable, SerializesModels;
    private $data = [];

    /**
     * Create a new message instance.
     * @return void
     */


    public function __construct($data)
    {
        //
        $this->data = $data;
        // $this->imagePath = $imagePath;
    }
    /**
     * Create a new message instance.
     * @return void
     */


    /**
     * Build the message.
     * @return $this
     */
    public function build()
    {
        // $cid = $this->embed($this->imagePath);


         return $this->from('leqnhu1206@gmail.com', 'Quỳnh Như Shop')
        ->subject($this->data['subject'])
        ->view('email.index')
        ->with([
            'data' => $this->data,
        ]);
    }
}
