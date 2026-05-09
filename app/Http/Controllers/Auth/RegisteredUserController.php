<?php

// namespace App\Http\Controllers\Auth;

// use App\Http\Controllers\Controller;
// use App\Enums\UserRole;
// use App\Models\User;
// use Illuminate\Validation\Rules\Enum;
// use Illuminate\Auth\Events\Registered;
// use Illuminate\Http\RedirectResponse;
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Auth;
// use Illuminate\Support\Facades\Hash;
// use Illuminate\Validation\Rules;
// use Illuminate\Validation\ValidationException;
// use Illuminate\View\View;


namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Enums\UserRole;
use App\Models\User;

use Illuminate\Validation\Rules\Enum;

use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;



class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    // public function store(Request $request): RedirectResponse
    // {
    //     $request->validate([
    //         'name' => ['required', 'string', 'max:255'],
    //         'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
    //         'role' => ['required', 'string', 'max:255'],
    //         'password' => ['required', 'confirmed', Rules\Password::defaults()],
    //     ]);

    //     $user = User::create([
    //         'name' => $request->name,
    //         'email' => $request->email,
    //         'role' => $request->role,
    //         'password' => Hash::make($request->password),
    //     ]);

    //     // print_r($user);exit;




    //     event(new Registered($user));

    //     Auth::login($user);

    //     return redirect(route('admin', absolute: false));
    // }



    // public function store(Request $request): RedirectResponse
    // {
    //     $request->validate([

    //         'name' => ['required', 'string', 'max:255'],

    //         'email' => [
    //             'required',
    //             'string',
    //             'lowercase',
    //             'email',
    //             'max:255',
    //             'unique:' . User::class
    //         ],

    //         'role' => [
    //             'required',
    //             new Enum(UserRole::class)
    //         ],

    //         'password' => [
    //             'required',
    //             'confirmed',
    //             Rules\Password::defaults()
    //         ],

    //     ]);

    //     $user = User::create([
    //         'name' => $request->name,
    //         'email' => $request->email,
    //         'role' => $request->role,
    //         'password' => Hash::make($request->password),

    //     ]);

    //     event(new Registered($user));

    //     Auth::login($user);

    //     return match ($user->role) {

    //         UserRole::ADMIN->value
    //         => redirect()->route('admin.dashboard'),

    //         UserRole::TEACHER->value
    //         => redirect()->route('teacher.dashboard'),

    //         UserRole::STUDENT->value
    //         => redirect()->route('student.dashboard'),

    //         UserRole::PARENT->value
    //         => redirect()->route('parent.dashboard'),

    //         default
    //         => redirect('/'),
    //     };
    // }


    //  public function store(Request $request): RedirectResponse
    // {
    //     $request->validate([

    //         'name' => ['required', 'string', 'max:255'],

    //         'email' => [
    //             'required',
    //             'string',
    //             'lowercase',
    //             'email',
    //             'max:255',
    //             'unique:users,email'
    //         ],

    //         // 'role' => [
    //         //     'required',
    //         //     new Enum(UserRole::class)
    //         // ],

    //         'phone' => [
    //             'nullable',
    //             'string',
    //             'max:10',
    //             'regex:/^[0-9]{10}$/',
    //         ],

    //         'password' => [
    //             'required',
    //             'confirmed',
    //             Rules\Password::defaults()
    //         ],

    //     ]);

    //     $user = User::create([
    //         'name' => $request->name,

    //         'email' => $request->email,
    //         'phone' => $request->phone,

    //         // 'role' => $request->role,
    //         // 'role' => UserRole::STUDENT->value,

    //         'password' => Hash::make($request->password),

    //     ]);


    //     event(new Registered($user));

    //     Auth::login($user);

    //     return match ($user->role) {

    //         UserRole::ADMIN
    //             => redirect()->route('dashboard'),

    //         UserRole::TEACHER
    //             => redirect()->route('teachers'),

    //         UserRole::STUDENT
    //             => redirect()->route('students'),

    //         UserRole::PARENT
    //             => redirect()->route('parents'),

    //         default
    //             => redirect('/'),
    //     };
    // }




    public function store(Request $request): RedirectResponse
    {
        $request->validate([

            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                'unique:users,email'
            ],

            'phone' => [
                'nullable',
                'string',
                'max:10',
                'regex:/^[0-9]{10}$/',
            ],

            'password' => [
                'required',
                'confirmed',
                Rules\Password::defaults()
            ],

        ]);

        $user = User::create([

            'name' => $request->name,

            'email' => $request->email,

            'phone' => $request->phone,

            'password' => Hash::make($request->password),

        ]);

        event(new Registered($user));

        Auth::login($user);

        // return redirect('/dashboard');
        return redirect(route('dashboard', absolute: false));
    }
}
