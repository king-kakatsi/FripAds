<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Auth\Events\Registered;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Requests\UpdateProfileRequest;

class UserController extends Controller
{
    /**
     * Processes user informations and creates his account if everything is fine.
     *
     */

    public function login(LoginRequest $request)
    {
        $recupInfos=$request->only('email', 'password');

        $remember=$request->has('remember');

if (validateEmail($recupInfos['email']) && validatePassword($recupInfos['password'])) {

        if (Auth::attempt($recupInfos, $remember)) {

          $request->session()->regenerate();

          return redirect()->intended('/');

        }
            }


        return redirect()->back()->withInput($request->only('email'))->withErrors([

                'email' => 'Invalid login details.',
            ]);
        }




    // %%%%%%%%%%%%%%%% REGISTER %%%%%%%%%%%%%%%%%%%
    /**
     * Processes user informations and creates his account if everything is fine.
     *
    */
    public function register(Request $request)
    {
        try{

            $fields = $request->validate([
                'register_username' => ['required', 'min:3', 'max:10'],
                'register_email' => ['required', 'email', Rule::unique('users', 'email')],
                'register_phone' => ['min:8', 'max:100'],
                'register_password' => ['required', 'min:8', 'max:30'],
                'register_confirm_password' => ['required', 'min:8', 'max:30'],
            ]);

            // __________ Verifications
            $messages = [];

            if (!validateText($fields['register_username'], regex: '/^(?=.*[A-Za-z])[_\-\w]+$/')) array_push($messages, "Wrong username format");
            if (!validateEmail($fields['register_email'])) array_push($messages, "Wrong email format");

            if (!validateAndConfirmPassword($fields['register_password'], $fields['register_confirm_password'])) array_push($messages, "Wrong password or password confirmation");

            if (preg_match('/^\+?[0-9]{8,14}$/', $fields['register_phone']) !== 1) array_push($messages, "Wrong phone number format");

            if (validateText($fields['register_username'], regex: '/^(?=.*[A-Za-z])[_\-\w]+$/') &&
            validateEmail($fields['register_email']) &&
            validateAndConfirmPassword($fields['register_password'], $fields['register_confirm_password']) &&
            preg_match('/^\+?[0-9]{8,14}$/', $fields['register_phone']) === 1) {


                $db_fields = [
                    'name' => $fields['register_username'],
                    'email' => $fields['register_email'],
                    'password' => bcrypt($fields['register_password']),
                    'is_admin' => false,
                    'phone_number' => $fields['register_phone']
                ];

                $user = User::create($db_fields);
                event(new Registered($user));

                $credentials = [
                    'email' => $fields['register_email'],
                    'password' => $fields['register_password']
                ];

                Auth::attempt($credentials);
                $request->session()->regenerate();

                $user->sendEmailVerificationNotification();
                return redirect()->route('verification.notice');
            } else {

                return back()->withErrors($messages)->withInput();
            }
            return redirect('/');

        } catch (Exception $ex){
            // dd($ex); // TODO: remove before prod
            return back()->withErrors(['Something went wrong. Please check your inputs and try again.'])->withInput();
            // exit(84);
        }
    }
    // %%%%%%%%%%%%%%%% END - REGISTER %%%%%%%%%%%%%%%%%%%


    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
    /**
     * Display a listing of the resource.
     */
    /*public function index()
    {
        return view('users.index', [

            'users' => User::latest()->paginate(4)
    ]);

    }*/

    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        $users=User::paginate(3);

        return view('users.index', compact('users'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request)
    {

      $validated_fields = $request->validated();



         // __________ Verifications$user->update($request->validated());

            if (validateText($validated_fields['username']) && validateEmail($validated_fields['email']) && preg_match('/^\+?[1-9][0-9]{7,14}$/', $validated_fields['phone']) === 1) {


                $db_validated_fields = [
                    'name' => $validated_fields['username'],
                    'email' => $validated_fields['email'],
                    'password' => isset($validated_fields['password']) ? bcrypt($validated_fields['password']) : $user->password,
                    'is_admin' => isset($validated_fields['is_admin']) ? 1 : 0,
                    'phone_number' => $validated_fields['phone']
                ];


            }

        User::create($db_validated_fields);

        return redirect()->route('users.index')
                ->withSuccess('New user is added successfully.');
    }

    /**
     * Display the specified resource.
     */
   public function show(User $user)
   {
       return view('users.show', compact('user'));
   }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request,User $user)
    {


        $validated_fields = $request->validated();



         // __________ Verifications$user->update($request->validated());

            if (validateText($validated_fields['username']) && validateEmail($validated_fields['email']) && preg_match('/^\+?[1-9][0-9]{7,14}$/', $validated_fields['phone']) === 1) {


                $db_validated_fields = [
                    'name' => $validated_fields['username'],
                    'email' => $validated_fields['email'],
                    'password' => isset($validated_fields['password']) ? bcrypt($validated_fields['password']) : $user->password,
                    'is_admin' => isset($validated_fields['is_admin']) ? 1 : 0,
                    'phone_number' => $validated_fields['phone']
                ];


            }

           // dd($db_validated_fields['is_admin']);

           $user->update($db_validated_fields);

        return redirect()->route('users.index')
                ->withSuccess('User is updated successfully.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        if(Auth::check() && (Auth::id()===$user->id || Auth::user()->is_admin)) {

        $user->delete();

        return redirect()->route('users.index')
                ->withSuccess('User is deleted successfully.');

        } else {

            echo "Oops! It seems you can't perfom this action. Check if you're logged in or if you're the owner of this post.";

            exit(84);

        }

    }

    public function editprofile(User $user)
    {
        $user= auth()->user();
        return view('profile.edit', compact('user'));
    }

    public function updateprofile(UpdateProfileRequest $request,User $user)
    {
         $user= auth()->user();

        $validated_profile = $request->validated();



         // __________ Verifications$user->update($request->validated());

            if (validateText($validated_profile['username']) && validateEmail($validated_profile['email']) && preg_match('/^\+?[1-9][0-9]{7,14}$/', $validated_profile['phone']) === 1) {


                $db_validated_profile = [
                    'name' => $validated_profile['username'],
                    'email' => $validated_profile['email'],
                    'password' => isset($validated_profile['password']) ? bcrypt($validated_profile['password']) : $user->password,
                    'phone_number' => $validated_profile['phone']
                ];


            }

           // dd($db_validated_fields['is_admin']);

           $user->update($db_validated_profile);

        return redirect()->route('home')
                ->withSuccess('User is updated successfully.');
    }
}
