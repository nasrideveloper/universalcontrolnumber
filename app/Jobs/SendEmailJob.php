<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Snowfire\Beautymail\Beautymail;
use App\Mail\ContactUsEmail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\File;

class SendEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    protected $info = [];
    protected $headers = [];
    protected $allData;
    public function __construct($allData)
    {
        //

        $this->allData = $allData;


    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {


        $beautymail = app()->make(Beautymail::class);

        $beautymail->send('emails.'.$this->allData['form-type'], ['allData'=>$this->allData], function($message)
        {
            $message
                ->from('website@shulesoft.com')
                ->to('kichenefrancis@gmail.com', 'ShuleSoft Website')
                // ->bcc('owdeng@gmail.com')
                ->subject('Message from ShuleSoft Website');
        });


    }
}


        // Mail::to('owdeng@gmail.com')->send(new ConfirmationMail());


