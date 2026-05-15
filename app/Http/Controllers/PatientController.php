<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePatientRequest;
use App\Models\Patient;
use App\Notifications\PatientRegistered;


class PatientController extends Controller
{
    public function store(StorePatientRequest $request)
    {
        $photoPath = $request->file('document_photo')->store('patients-doc-photos', 'public');

        $patient = Patient::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'document_photo_path' => $photoPath,
        ]);

        $patient->notify(new PatientRegistered($patient));

        return response()->json($patient, 201);
    }
}
