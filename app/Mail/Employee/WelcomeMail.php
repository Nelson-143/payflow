<?php
// app/Mail/Employee/WelcomeMail.php

namespace App\Mail\Employee;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class WelcomeMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $password;

    public function __construct($user, $password)
    {
        $this->user = $user;
        $this->password = $password;
    }

   public function build()
{
    return $this->subject('Welcome to Employee Portal!')
                ->view('emails.employee-welcome')
                ->with(['user' => $this->user, 'password' => $this->password]);
}
}
