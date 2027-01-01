<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Guest;

class GuestsController extends Controller
{
    public function index(Request $request){
        $guests = Guest::query()
            ->when($request->query('name'), fn ($query, $name) => $query->where('name', 'like', "%{$name}%"))
            ->get();

        return view('guests.index', compact('guests'));
    }

    public function create(){
        $guest = new Guest();
        return view('guests.create', compact('guest'));
    }

    function store(Request $request){
        //First validate the user input before saving the values to teh database\
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
        ]);
        //dd($request->all());

        Guest::create($request->all());
        return redirect()->route('guests.index')->with('message', 'Guest has been added successfully');
    }

    public function show(Guest $guest){
        return view('guests.show', compact('guest'));
    }

    public function edit(Guest $guest){
        return view('guests.edit', compact('guest'));
    }

    public function update(Request $request, Guest $guest){
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:30',
        ]);

        $guest->update($data);

        return redirect()->route('guests.index')->with('message', 'Guest details have been updated successfully');
    }

    public function destroy(Guest $guest){
        $guest->delete();
        return redirect()->route('guests.index')->with('message', 'Guest has been deleted successfully');
    }
}
