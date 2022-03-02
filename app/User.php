<?php

namespace App;


use Illuminate\Support\Facades\Auth;
use Intervention\Image\Facades\Image;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use Notifiable;
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'password',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public static function LogInStatusUpdate($status)
    {
        if(Auth::check()){
            if($status == 'login') {
                $change_status=1;
            } else {
                $change_status=0;
            }
            $loginstatuschange = User::where('email',Auth::user()->email)->update(array('login_status'=>$change_status));
            return $loginstatuschange;
        }
    }

    /**
     * Upload user image.
     *
     * @param string $img_location, $slug, $img_ext
     * @return user profile image.
     */
    public static function memberProfileImageUpload($img_location,$district,$img_ext)
    {

        try {
			$filename  = $district.'-'.time().'-'.rand(1111111,9999999).'.'.$img_ext;
            $dir = "images/$district/profile/";
			if (!file_exists($dir)) {
				mkdir($dir, 0777, true);
			}
			$path = $dir. $filename;
			Image::make($img_location)->resize(300, 300, function ($constraint) {$constraint->aspectRatio();$constraint->upsize();})->save($path);				
            return url($path);
			
        } catch(\Exception $e) {
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect()->back()->with('errormessage',"Something Wrong in Image.Please try upload correct Image!");
        }
    }
}
