<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\SerializesModels;

abstract class Mailable extends \Illuminate\Mail\Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;
}
