<?php

namespace App\Http\Controllers;

use App\User;
use App\System;
use Illuminate\Http\Request;
use App\Services\AuthService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\FacadesAuth;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

class SystemAuthController extends Controller
{
    protected $authService;
    /**
     * Class constructor.
     * get current route name for page title.
     *
     */
    public function __construct(AuthService $authService)
    {
        $this->page_title = request()->route()->getName() ?? request()->route()->getName();
        System::AccessLogWrite();
        $getPrefix = Request()->route()->getPrefix();
        $this->prefix = !empty($getPrefix) ? $getPrefix : (Auth::check() ? Auth::user()->user_type : '');
        $this->authService = $authService;
    }

    /**
     * Show admin login page for admin
     * checked Auth user, if failed get user data according to email.
     * checked user type, if "admin" redirect to dashboard
     * or redirect to login.
     *
     * @return HTML|\Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Foundation\Application|\Illuminate\View\View
     */
    public function authLogin()
    {
        if (Auth::check()) {
            if (!empty(Auth::user()->user_type)) {
                if(in_array('/'.Auth::user()->user_type,['/administrator','/divisional-administrator','/district-administrator'])){
                    Log::debug('PrefixPathLogin '.Auth::user()->user_type);
                    return redirect(Auth::user()->user_type.'/dashboard');
                }else {
                    Auth::logout();
                    Log::debug('PrefixPathLogin2 '.Auth::user()->user_type);
                    return redirect('/login')->with('errormessage', 'Whoops, looks like something went wrong!.');
                }

            }else{
                Auth::logout();
                return redirect('/login')->with('errormessage', 'Whoops, looks like something went wrong!.');
            }

        } else {
            $data['page_title'] = $this->page_title;
            return view('pages.auth.login',$data);
        }
    }

    /**
     * customer vendor registration
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Foundation\Application|\Illuminate\View\View
     */
    public function authSignUpIndex() {

        if (Auth::check()) {
            if (!empty(Auth::user()->user_type)) {
                if(in_array('/'.Auth::user()->user_type,['/administrator','/divisional-administrator','/district-administrator'])){
                    return redirect(Auth::user()->user_type.'/dashboard');
                }else {
                    Auth::logout();
                    return redirect('/login')->with('errormessage', 'Whoops, looks like something went wrong!.');
                }

            }else{
                Auth::logout();
                return redirect('/login')->with('errormessage', 'Whoops, looks like something went wrong!.');
            }

        } else {
            $data['page_title'] = $this->page_title;
            return view('pages.auth.registration',$data);
        }

    }

    /**
     * Customer vendor Registration
     * @param Request $request
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Foundation\Application|\Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function authSignUp(Request $request) {

        $v = Validator::make($request->all(), [
            'company_name' => 'required',
            'mobile_number' => 'required|unique:users',
            'email' => 'required|email|unique:users',
            'password' => 'required',
            'user_type' => 'required',
            //'repeat_password' => 'required|in_array:password',
        ]);
        if ($v->fails()) {

            return redirect()->back()->withErrors($v)->withInput();
        }
        $formatted_msisdn= '880'.substr($request->mobile_number,-10);
        $verify = System::MobileNumberVerifyed($formatted_msisdn);

        if(empty($verify))
            return redirect('/registration')->with('errormessage','Invalid Mobilenumber!!');


        $data = $this->user->registrationCustomerVendorService($request);

        //$email = $request->email;
        $details = ['email' => $request->email];
        //SendRegisterEmail::dispatch($details);

        if(isset($data['status'])&& $data['status']){
            return redirect('/registration')->with('message',$data['message']);
        }else{
            return redirect('/registration')->with('errormessage',$data['message']);
        }
    }

    /**
     * Check Admin Authentication
     * checked validation, if failed redirect with error message
     * checked auth $credentials, if failed redirect with error message
     * checked user type, if "admin" change login status.
     *
     * @param  Request $request
     * @return Response|\Illuminate\Contracts\Foundation\Application|\Illuminate\Foundation\Application|\Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function authPostLogin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        $data = $this->authService->authPostLoginService($request);
        
        if ($data['status']) {
            return redirect('/'.Auth::user()->user_type.'/dashboard');
        } else {
            return redirect('/login')->with('message', $data['message']);
        }
    }


    /**
     * Admin logout
     * check auth login, if failed redirect with error message
     * get user data according to email
     * checked name slug, if found change login status and logout user.
     *
     * @param string $name_slug
     * @return Response.
     */
    public function authLogout($email)
    {
        if (Auth::check()) {
            $user_info = User::where('email',Auth::user()->email)->first();
            if (!empty($user_info) && ($email == $user_info->email)) {
                Auth::logout();
                return redirect('/login');
            } else {
                return redirect('/login');
            }
        } else {
            return redirect('/login')->with('errormessage',"Error logout");
        }
    }

    /**
     * User Registration
     * checked validation, if failed redirect with message
     * data store into users table.
     *
     * @param Request $request
     * @return Response
     */
    public function authRegistration(Request $request)
    {
        $now = date('Y-m-d H:i:s');
        $v = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required',
            'repeat_password' => 'required|in_array:password',
        ]);
        if ($v->fails()) {
            return redirect()->back()->withErrors($v)->withInput();
        }
        $slug=explode(' ', strtolower($request->input('name')));
        $name_slug=implode('.', $slug);
        $registration=array(
            'name' => ucwords($request->input('name')),
            'name_slug' => $name_slug,
            'user_type' => 'normal_user',
            'user_role' => 'normal_user',
            'user_profile_image' => '',
            'login_status' => 0,
            'status' => 'active',
            'email' => $request->input('email'),
            'password' => bcrypt($request->input('password')),
            'created_at' => $now,
            'updated_at' => $now,
        );
        try {
            $registration = \DB::table('users')->insert($registration);
            if ($registration) {
                return redirect('auth/login')->with('message',"You have successfully registered");
            }
        } catch(\Exception $e) {
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            return redirect('auth/login')->with('errormessage',"Duplicate email or something is wrong on user registration ! Please try again..");
        }
    }

    /**
     * Send mail to user who forget his account password
     * check user name exist, if not found redirect to same page.
     *
     * @param  $request
     * @return Response.
     */
    public function authForgotPasswordConfirm(Request $request)
    {
        $v = Validator::make($request->all(), [
            'email' => 'required|email',
        ]);
        if ($v->fails()) {
            return redirect()->back()->withErrors($v)->withInput();
        }
        $email = $request->input('email');
        $user_email= \DB::table('users')->where('email','=',$email)->first();
        if (!$user_email) {
            return redirect('auth/login?box=forgot')->with('errormessage',"Sorry email does not match!");
        }
        $users_email=$user_email->email;
        $users_id=$user_email->id;
        \Cookie::queue('petp_reset_password_email', $users_email, 60,true);
        $reset_url= url('auth/forget/password/'.$users_id.'/verify').'?token='.$user_email->remember_token;
        System::ForgotPasswordEmail($users_id, $reset_url);
        return redirect('auth/login')->with('message',"Please check your mail !.");
        \Cookie::queue('petp_reset_password_email', null, 60,true);
    }

    /**
     * creating form for new password
     * update password according to user_id.
     *
     * @param int $users_id
     * @return HTML view Response.
     */
    public function authSystemForgotPasswordVerification($user_id)
    {
        $remember_token=$_GET['token'];
        $user_serial_no= \DB::table('users')->where('id','=',$user_id)->first();
        $data['user_serial_no']=$user_serial_no;
        $data['remember_token']=$remember_token;
        $data['page_title'] = $this->page_title;
        return \View::make('auth.set-new-password',$data);
    }

    /**
     * Verification reset password according to user email.
     * get user data according to $email.
     *
     * @param string $email
     * @return HTML view Response.
     */
    public function ResetPasswordVerification($email) {
        $remember_token=$_GET['token'];
        $user_serial_no= \DB::table('users')->where('email','=',$email)->first();
        $data['user_serial_no']=$user_serial_no;
        $data['remember_token']=$remember_token;
        $data['page_title'] = $this->page_title;
        return \View::make('pages.forgot.new-password',$data);
    }

    /**
     * Set new password according to user
     * check validation, if failed redirect same page with error message
     * change user password and update user table.
     *
     * @param Request $request
     * @return Response.
     */
    public function authSystemNewPasswordPost(Request $request)
    {
        $now = date('Y-m-d H:i:s');
        $validator = Validator::make($request->all(), [
            'password' => 'required',
            'repeat_password' => 'required',
        ]);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        $new_password = $request->input('password');
        $repeat_password = $request->input('repeat_password');
        $user_id =  \Request::input('user_id');
        if ($new_password == $repeat_password) {
            $update_password=array(
                'password' => bcrypt($request->input('password')),
                'updated_at' => $now
            );
            try {
                $update_pass=\DB::table('users')->where('id', $user_id)->update($update_password);
                if($update_pass) {
                    return redirect('auth/login')->with('message',"Password updated successfully !");
                }
            } catch(\Exception $e) {
                $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
                return redirect('auth/login')->with('errormessage',"Password update failed  !");
            }
        } else {
            return redirect()->back()->with('message',"Password Combination Doesn't Match !");
        }
    }

    public function changePasswordForm()
    {
        $getPrefix= Request()->route()->getPrefix();
        $prefix = !empty($getPrefix)? $getPrefix : Auth::user()->user_type;

        $data['prefix'] = $prefix;
        $data['page_title'] = $this->page_title;
        return view('pages.auth.change-password', $data);
    }

    public function changePassword(Request $request)
    {
        try{
            $validation = Validator::make($request->all(), [
                'password' => 'min:4|regex:/[0-9]/|required_with:confirm_password|same:confirm_password',
                'confirm_password' => 'required',
            ],
                [
                    'password.required' => "Password is Required",
                    'password.regex' => "Password should contain at least a number",
                    'password.same' => "Password and confirm password did not match",
                    'confirm_password.required' => "Confirm Password is Required",
                ]
            );


            if (Hash::check($request->input('old_password'), Auth::user()->password)) {
                if ($request->input('old_password')==$request->password){
                    return back()->with('error_msg', 'New Password and Old Password Same')->withInput();
                }if($validation->fails()){
                    return back()->withErrors($validation)->withInput();
                }else {
                    User::where('id',Auth::user()->id)->update([
                        'password' => bcrypt($request->password),
                    ]);
                    return back()->with('message', 'Password has been Updated successfully!');
                }
            }
            else {
                return back()->with('errormessage', 'Incorrect  password.')->withInput();
            }
        }catch (\Exception $e) {
            dd($e->getMessage());
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something wrong!!!'];
        }

    }

}
