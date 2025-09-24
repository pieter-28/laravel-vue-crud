<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Inertia::render('master/customer/Index', [
            'data' => Customer::orderBy('id', 'asc')->get(),
            'users'=> User::orderBy('id','asc')->get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_user' => 'required',
            'id_card_number' => 'required|string|max:20',
            'id_card_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:Male,Female',
        ]);

        // Simpan file
        if ($request->hasFile('id_card_file')) {
            $path = $request->file('id_card_file')->store('id_cards', 'public');
            $validated['id_card_file'] = $path;
        }

        Customer::create([
            'id_user'=> $validated['id_user'],
            'id_card_number'=> $validated['id_card_number'],
            'id_card_file'=> $validated['id_card_file'] ?? null,
            'date_of_birth'=> $validated['date_of_birth'],
            'gender'=> $validated['gender'],
            'status'=> "Verified",
            'verified_at'=> now(),
        ]);

        return redirect()->back()->with('success', 'Customer created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
