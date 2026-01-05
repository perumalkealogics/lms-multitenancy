<?php

namespace App\Http\Controllers\Skills;

use App\Http\Controllers\Controller;
use App\Models\CorporateSkill;
use Illuminate\Http\Request;

class CorporateSkillController extends Controller
{
    public function index()
    {
        $skills = CorporateSkill::latest()->get();
        return view('skills.index', compact('skills'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'status' => 'required|in:Active,Inactive',
        ]);

        CorporateSkill::create($request->only('name', 'category', 'status'));

        return redirect()->back()->with('success', 'Skill added successfully.');
    }

    public function edit($id)
    {
        $skill = CorporateSkill::findOrFail($id);
        return response()->json($skill);
    }

    public function update(Request $request, $id)
    {
        $skill = CorporateSkill::findOrFail($id);
        $skill->update($request->only('name', 'category', 'status'));
        return redirect()->back()->with('success', 'Skill updated successfully.');
    }

    public function destroy($id)
    {
        CorporateSkill::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Skill deleted successfully.');
    }
}
