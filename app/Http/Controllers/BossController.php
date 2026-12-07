<?php

namespace App\Http\Controllers;

use App\Models\Bosses;
use App\Models\Weaknesses;
use Illuminate\Http\Request;

class BossController extends Controller
{
    public function index()
    {
        $bosses = Bosses::all();

        return view('bosses.index', ['bosses' => $bosses]);
    }

    public function show(int $id)
    {
        $boss = Bosses::findorFail($id);

        return view('bosses.show', ['boss' => $boss]);
    }

    public function create()
    {
        $weaknesses = Weaknesses::all();
        return view('bosses.create', ['weaknesses' => $weaknesses]);

    }

    public function edit(int $id)
    {
        $boss = Bosses::findorFail($id);           
        $weaknesses = Weaknesses::all();

        return view('bosses.edit', ['boss' => $boss, 'weaknesses' => $weaknesses]);
        
    }

    public function store(Request $request)
    {
        $request->validate([
            'bossname' => 'required|string|max:50',
            'description' => 'required|string',
            'hp' => 'required|integer|min:1',
            'location' => 'required|string|max:50',
            'weakness_id' => 'required|exists:weaknesses,id',
        ]);
        $boss = new Bosses;
        $boss->bossname = $request->input('bossname');
        $boss->description = $request->input('description');
        $boss->hp = $request->input('hp');
        $boss->location = $request->input('location');
        $boss->weakness_id = $request->input('weakness_id');
        $boss->save();

        return redirect('/bosses')->with('success', 'Boss has been added.');
    }

    public function update(Request $request, int $id)
    {
        
        $boss = Bosses::findorFail($id);
        $request->validate([
            'bossname' => 'required|string|max:50',
            'description' => 'required|string',
            'hp' => 'required|integer|min:1',
            'location' => 'required|string|max:50',
            'weakness_id' => 'required|exists:weaknesses,id',
        ]);

        $boss->bossname = $request->input('bossname');
        $boss->description = $request->input('description');
        $boss->hp = $request->input('hp');
        $boss->location = $request->input('location');
        $boss->weakness_id = $request->input('weakness_id');
        $boss->save();

        return redirect('/bosses');
    }

    public function destroy(int $id)
    {
        $boss = Bosses::findorFail($id);
        $boss->delete();

        return redirect('/bosses');
    }
}
