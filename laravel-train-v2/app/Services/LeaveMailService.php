<?php

namespace App\Services;

use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Throwable;

class LeaveMailService
{
    public function send(Mailable $mail, ?string $to): void
    {
        if (blank($to)) {
            return;
        }

        DB::afterCommit(function () use ($mail, $to): void {
            try {
                Mail::to($to)->queue($mail);
            } catch (Throwable $error) {
                report($error);
            }
        });
    }
}
