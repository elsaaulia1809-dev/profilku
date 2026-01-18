<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Skill;

class SkillController extends Controller
{
    // HALAMAN SKILL
    public function index()
    {
        $skills = Skill::all();
        return view('skills.index', compact('skills'));
    }

    // SIMPAN SKILL
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:100'
        ]);

        Skill::create([
            'name' => $request->name
        ]);

        return redirect()->route('skills.index');
    }

    // HAPUS SKILL
    public function destroy($id)
    {
        Skill::findOrFail($id)->delete();
        return redirect()->route('skills.index');
    }
}
