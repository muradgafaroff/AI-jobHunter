<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\OpenAIService;
 use Barryvdh\DomPDF\Facade\Pdf;

class JobHunterController extends Controller
{
    public function index()
    {
        return view('job-hunter');
    }

   

   public function generatePDF(Request $request)
{
    $result = $request->input('result');

    if(!$result) {
        return back()->with('error', 'No AI result to generate PDF');
    }

    $pdf = Pdf::loadView('job-hunter-pdf', ['result' => $result]);
    return $pdf->download('AI_CV_CoverLetter.pdf');
}


    public function generate(Request $request, OpenAIService $openAI)
{
    $request->validate([
        'job' => 'required|string|min:20',
        'cv'  => 'required|string|min:20',
        'language' => 'nullable|string', // optional
    ]);

    $language = $request->input('language', 'English'); // default English

    $result = $openAI->generateCV(
        $request->job,
        $request->cv,
        $language
    );

    return back()->with('result', $result)->with('language', $language);
}

}
