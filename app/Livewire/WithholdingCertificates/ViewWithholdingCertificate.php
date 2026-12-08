<?php

namespace App\Livewire\WithholdingCertificates;

use App\Models\WithholdingCertificate;
use Barryvdh\DomPDF\Facade\Pdf;
use Livewire\Component;

class ViewWithholdingCertificate extends Component
{
    public ?WithholdingCertificate $withholdingCertificate;

    public function mount($id)
    {
        $this->withholdingCertificate = WithholdingCertificate::findOrFail($id);
    }

    public function render()
    {
        return view('livewire.withholding-certificates.view-withholding-certificate');
    }

    public function printWithholdingCertificate()
    {
        $pdfContent = Pdf::loadView('livewire.printables.withholding_certificate', [
            'withholdingCertificate' => $this->withholdingCertificate,
        ])->output();

        return response()->streamDownload(
            fn () => print $pdfContent,
            'withholdingCertificate'.$this->withholdingCertificate->id.'.pdf'
        );
    }

    public function sendWithholdingCertificate()
    {
        dd('sending');
    }
}
