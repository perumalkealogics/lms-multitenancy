<?php

namespace App\Http\Controllers\Skills;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\CorporateSkill;
use Illuminate\Http\Request;

class CorporateEmployeeSkillController extends Controller
{
    public function index()
    {
        $employees = User::with('corporateSkills')->get();
        $skills = CorporateSkill::where('status', 'Active')->get();

        return view('skills.employee_profiles', compact('employees', 'skills'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'skill_id' => 'required|exists:corporate_skills,id',
            'level' => 'required|string',
        ]);

        $user = User::findOrFail($request->user_id);
        $user->corporateSkills()->syncWithoutDetaching([
            $request->skill_id => ['level' => $request->level],
        ]);

        return redirect()->back()->with('success', 'Employee skill added successfully.');
    }

    public function remove($userId, $skillId)
    {
        $user = User::findOrFail($userId);
        $user->corporateSkills()->detach($skillId);

        return redirect()->back()->with('success', 'Skill removed from employee.');
    }
}
