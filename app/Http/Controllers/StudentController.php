<?php


namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Student;
use App\Models\ParentModel;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // ✅ Students List
    public function index()
    {
        $students = Student::with([
            'user',
            'parent',
            'schoolClass'
        ])->latest()->get();

        return view('pages.students', compact('students'));
    }

    // ✅ Single Student View
    public function StudentView($id)
    {
        $student = Student::with([
            'user',
            'parent',
            'schoolClass'
        ])->findOrFail($id);

        return view('main.StudentView', compact('student'));
    }

    // ✅ Add Form
    public function AddStudents()
    {
        return view('main.addstudent');
    }

    // ✅ Edit Form
    public function EditStudent($id)
    {
        $student = Student::with([
            'user',
            'parent'
        ])->findOrFail($id);

        return view('main.editstudent', compact('student'));
    }

    // ✅ Update Student
    public function update(Request $request, $id)
    {
        $student = Student::with('user')->findOrFail($id);

        // UPDATE STUDENT TABLE
        $student->update([
            'gender' => $request->gender,
            'dob' => $request->dob,
            'admission_date' => $request->admission_date,
            'address' => $request->address,
        ]);

        // UPDATE USERS TABLE
        $student->user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ]);

        return redirect()->back()
            ->with('success', 'Student Updated Successfully!');
    }

    // ✅ Store Student
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'gender' => 'required',
            'father_name' => 'required',

            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // STUDENT PHOTO
        $studentPhoto = null;

        // if ($request->hasFile('photo')) {
        //     $studentPhoto = $request->file('photo')
        //         ->store('students', 'public');
        // }

        $studentPhoto = null;

        if ($request->hasFile('photo')) {

            $studentPhoto = $request->file('photo')
                ->store('students', 'public');
        }


        // CREATE STUDENT USER
        $studentUser = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => bcrypt('123456'),
            'role' => 'student',
            'photo' => $studentPhoto,
        ]);

        

        // CREATE PARENT USER
        $parentUser = User::create([
            'name' => $request->father_name,
            'email' => $request->parent_email,
            'phone' => $request->parent_phone,
            'password' => bcrypt('123456'),
            'role' => 'parent',
        ]);

        // CREATE PARENT
        $parent = ParentModel::create([
            'user_id' => $parentUser->id,
            'father_name' => $request->father_name,
            'mother_name' => $request->mother_name,
            'occupation' => $request->occupation,
            'address' => $request->address,
        ]);

        // CREATE STUDENT
        Student::create([
            'user_id' => $studentUser->id,
            'parent_id' => $parent->id,
            'school_class_id' => $request->school_class_id,
            'roll_number' => 'ST-' . rand(1000, 9999),
            'gender' => $request->gender,
            'dob' => $request->dob,
            'photo' => $studentPhoto,
            'admission_date' => $request->admission_date,
            'address' => $request->address,
        ]);

        return redirect()->back()
            ->with('success', 'Student Added Successfully ✅');
    }

    // ✅ Delete Student
    public function DeleteStudent($id)
    {
        $student = Student::findOrFail($id);

        // DELETE USER ALSO
        if ($student->user) {
            $student->user->delete();
        }

        $student->delete();

        return redirect()->back()
            ->with('success', 'Student Deleted Successfully ✅');
    }
}
