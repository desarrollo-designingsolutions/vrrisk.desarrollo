<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TestEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $params;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($params, $template)
    {
        //
        
        $this->params = $params;
        $this->template = $template;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        if($this->template == 'registro'){
            return $this->view('mail.recuperar_password')->subject('Recuperación de contraseña')->with($this->params);    
        }
        //return $this->view('mail.recuperar_password')->subject('Recuperación de contraseña')->with($this->params);
    }
}
