<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MailMessage extends Mailable
{
    use Queueable, SerializesModels;

    protected $nama_depan, $email, $nama_belakang, $layanan, $nama_paket, $inv, $alamat, $tanggal, $harga;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($nama_depan, $email, $nama_belakang, $layanan, $nama_paket, $inv, $alamat, $tanggal, $harga)
    {
        //
        $this->nama_depan           = $nama_depan;
        $this->email                = $email;
        $this->nama_belakang        = $nama_belakang;
        $this->layanan              = $layanan;
        $this->nama_paket           = $nama_paket;
        $this->inv                  = $inv;
        $this->alamat               = $alamat;
        $this->tanggal              = $tanggal;
        $this->harga                = $harga;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->from($this->email)->subject('PT Mediatama Kreatif Solusindo')->view('emails.MailMessage')->with(
            [
                'nama_depan'        => $this->nama_depan,
                'invoice'           => $this->inv,
                'nama_belakang'     => $this->nama_belakang,
                'alamat'            => $this->alamat,
                'layanan'           => $this->layanan,
                'tanggal'           => $this->tanggal,
                'nama_paket'        => $this->nama_paket,
                'harga'             => $this->harga,
            ]
        );
    }
}
