<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactFromWebsite extends Mailable
{
    use Queueable, SerializesModels;

    protected $nama, $email, $pesan;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($nama, $email, $pesan)
    {
        //
        $this->nama         = $nama;
        $this->email        = $email;
        $this->pesan        = $pesan;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->from($this->email)->subject('PT Mediatama Kreatif')->view('emails.ContactFromWebsite')->with(
            [
                'username'      => $this->nama,
                'usermessage'   => $this->pesan,
            ]
        );
    }
}
