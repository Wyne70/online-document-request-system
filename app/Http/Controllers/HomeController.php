<?php

namespace App\Http\Controllers;

use App\Models\DocumentType;
use App\Models\Setting;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the public homepage with real document type data.
     */
    public function index(): View
    {
        $documentTypes = DocumentType::where('is_active', true)
            ->orderBy('name')
            ->get();

        $contact = [
            'university_name' => Setting::get('university_name', 'MSU-TCTO'),
            'registrar_office' => Setting::get('registrar_office', "Registrar's Office"),
            'office_hours' => Setting::get('office_hours', 'Monday to Friday, 8:00 AM - 5:00 PM'),
            'contact_email' => Setting::get('contact_email', 'registrar@example.edu'),
            'contact_number' => Setting::get('contact_number', '(000) 000-0000'),
            'announcement' => Setting::get('announcement'),
        ];

        return view('home', compact('documentTypes', 'contact'));
    }
}
