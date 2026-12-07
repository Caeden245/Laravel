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
        $boss = new Bosses;
        $boss->bossname = $request->input('bossname');
        $boss->description = $request->input('description');
        $boss->hp = $request->input('hp');
        $boss->location = $request->input('location');
        $boss->weakness_id = $request->input('weakness_id');
        $boss->save();

        return redirect('/bosses');
    }

    public function update(Request $request, int $id)
    {
        $boss = Bosses::findorFail($id);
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
