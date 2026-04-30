<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactFormMail extends Mailable
{
  use Queueable, SerializesModels;

  public array $data;

  public function __construct(array $data)
  {
    $this->data = $data;
  }

  public function build()
  {
    return $this->subject('Pesan Kontak Baru dari BukuKu')
      ->view('emails.contact-form')
      ->with('data', $this->data);
  }
}
