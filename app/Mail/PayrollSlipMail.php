<?php

namespace App\Mail;

use App\Models\Payroll;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Barryvdh\DomPDF\Facade\Pdf;

class PayrollSlipMail extends Mailable
{
    use Queueable, SerializesModels;

    public $payroll;

    /**
     * Create a new message instance.
     */
    public function __construct(Payroll $payroll)
    {
        $this->payroll = $payroll;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        // Generate PDF from view 'payrolls.slip_pdf'
        $pdf = Pdf::loadView('payrolls.slip_pdf', ['payroll' => $this->payroll]);
        
        $period = \Carbon\Carbon::parse($this->payroll->period . '-01')->translatedFormat('F Y');
        $fileName = 'slip_gaji_' . str_replace(' ', '_', strtolower($this->payroll->employee->name)) . '_' . str_replace('-', '_', $this->payroll->period) . '.pdf';

        return $this->subject('Slip Gaji Resmi KerjaKu - ' . $period)
                    ->view('emails.payroll_slip')
                    ->attachData($pdf->output(), $fileName, [
                        'mime' => 'application/pdf',
                    ]);
    }
}
