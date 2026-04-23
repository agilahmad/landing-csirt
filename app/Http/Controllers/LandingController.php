<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\IncidentType;
use App\Enums\Severity;
use App\Models\Incident;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;
use App\Models\PedomanTeknis;
use Illuminate\Validation\Rule;

class LandingController extends Controller
{
    public function index(): View
    {
        $news = News::latest()->take(3)->get();
        $pedoman = PedomanTeknis::all();

        return view('welcome', compact('news', 'pedoman'));
    }

    public function showNews(News $news)
    {
        return view('news.show', compact('news'));
    }

    public function allNews(News $news)
    {
        $news = News::latest()->paginate(15);

        return view('news', compact('news'));
    }

    public function submit(Request $request): RedirectResponse
    {
        $request->validate([
            'reporter_name'      => ['required', 'string', 'max:255'],
            'reporter_email'     => ['required', 'email', 'max:255'],
            'application_name'   => ['required', 'string', 'max:255'],
            'vulnerability_name' => ['required', 'string', 'max:255'],
            'severity'           => ['required', 'string', Rule::in(array_column(Severity::cases(), 'value'))],
            'file_path'          => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        $filePath = null;
        if ($request->hasFile('file_path')) {
            $file = $request->file('file_path');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('incidents', $fileName, 'public');
        }

        Incident::create([
            'type'               => IncidentType::LaporanMasyarakat->value,
            'reporter_name'      => $request->input('reporter_name'),
            'reporter_email'     => $request->input('reporter_email'),
            'application_name'   => $request->input('application_name'),
            'vulnerability_name' => $request->input('vulnerability_name'),
            'severity'           => $request->input('severity'),
            'file_path'          => $filePath,
            'reporting_date'     => now()->toDateString(),
        ]);

        return redirect()->route('home')->with('report_success', true);
    }
}
