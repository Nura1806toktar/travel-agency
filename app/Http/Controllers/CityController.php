<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Country;
use Illuminate\Http\Request;

class CityController extends Controller
{
    /**
     * Қалалар тізімі
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $cities = City::with('country')
            ->when($search, fn($q) => $q->where('name', 'like', "%{$search}%"))
            ->orderBy('name')
            ->get();

        return view('cities.index', compact('cities'));
    }

    /**
     * Қала қосу формасы
     */
    public function create()
    {
        $countries = Country::all();
        return view('cities.create', compact('countries'));
    }

    /**
     * Қаланы сақтау
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'country_id' => 'required|exists:countries,id',
        ]);

        City::create($request->all());
        return redirect()->route('cities.index')->with('success', 'Қала сәтті қосылды!');
    }

    /**
     * Қаланы өңдеу формасы
     */
    public function edit(City $city)
    {
        $countries = Country::all();
        return view('cities.edit', compact('city', 'countries'));
    }

    /**
     * Қаланы жаңарту
     */
    public function update(Request $request, City $city)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'country_id' => 'required|exists:countries,id',
        ]);

        $city->update($request->all());
        return redirect()->route('cities.index')->with('success', 'Қала сәтті жаңартылды!');
    }

    /**
     * Қаланы жою
     */
    public function destroy(City $city)
    {
        $city->delete();
        return redirect()->route('cities.index')->with('success', 'Қала жойылды!');
    }
}
