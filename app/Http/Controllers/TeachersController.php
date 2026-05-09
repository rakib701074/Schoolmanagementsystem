<?php


namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Teacher;
use Illuminate\Http\Request;

class TeachersController extends Controller
{
    // ✅ Teachers List
    public function index()
    {
        $teachers = Teacher::with('user')
            ->latest()
            ->get();

        return view('pages.teachers', compact('teachers'));
    }

    // ✅ Single Teacher View
    public function teacherview($id)
    {
        $teacher = Teacher::with([
            'user',
            'classes.timetables.subject'
        ])->findOrFail($id);

        return view('teachers.teacherview', compact('teacher'));
    }

    // ✅ Add Teacher Form
    public function addteacher()
    {
        return view('teachers.addteacher');
    }

    // ✅ Store Teacher
    public function teacherstore(Request $request)
    {
        $request->validate([
            'tname' => 'required',
            'temail' => 'required|email|unique:users,email',
            'tgender' => 'required',
        ]);

        // PHOTO
        $teacherPhoto = null;

        if ($request->hasFile('tphoto')) {
            $teacherPhoto = $request->file('tphoto')
                ->store('teachers', 'public');
        }

        // CREATE USER
        $user = User::create([
            'name' => $request->tname,
            'email' => $request->temail,
            'phone' => $request->tphone,
            'password' => bcrypt('123456'),
            'role' => 'teacher',
        ]);

        // CREATE TEACHER
        Teacher::create([
            'user_id' => $user->id,
            'teacher_code' => 'T-' . rand(1000, 9999),
            'gender' => $request->tgender,
            'dob' => $request->tdob,
            'joining_date' => $request->joining_date ?? now(),
            'experience' => $request->experience,
            'salary' => $request->salary,
            'photo' => $teacherPhoto,
            'address' => $request->address,
        ]);

        return redirect()->back()
            ->with('success', 'Teacher Added Successfully ✅');
    }

    // ✅ Edit Teacher
    public function editteacher($id)
    {
        $teacher = Teacher::with('user')
            ->findOrFail($id);

        return view('teachers.editteacher', compact('teacher'));
    }
}
