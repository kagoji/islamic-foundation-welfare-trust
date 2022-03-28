<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
    <link rel="stylesheet" href="{{asset('/assets/css/card-pdf.css')}}" />

    <style>
      html {
        -webkit-print-color-adjust: exact;
      }

      * {
        font-family: Arial, Helvetica, sans-serif;
      }
    </style>
  </head>

  <body>
    <div class="mainBody">
      <div class="IslamicCard">
         <div class="cardLeft">
            <img src="{{asset('/assets/images/card/shapeBg.svg')}}" alt="shapeBg">
          </div>
          <div class="bgLogo">
            <img src="{{asset('/assets/images/card/bgLogo.svg')}}" alt="shapeBg">
          </div>
        <div class="cardRight">
          <div class="frontPart">
            <div class="logo"><img src="{{asset('/assets/images/card/logo.png')}}" alt="logo" /></div>
            <div class="userInfoWrap">
              <div class="userImg">
                <div class="imgInner">
                  <img src="{{asset('/assets/images/card/user.png')}}" alt="user" />
                </div>
              </div>
              <div class="userInfo">
                <h4>Member ID: {{isset($profile->member_number)?$profile->member_number:''}}</h4>
                <h2>{{isset($profile->member_name)?$profile->member_name:''}}</h2>
                <p><b>Member Type : </b> {{isset($profile->member_type)? Str::ucfirst($profile->member_type):''}}</p>
                <p><b>Mobile : </b> {{isset($profile->member_mobile_number)?$profile->member_mobile_number:''}}</p>
                <p><b>NID :</b> {{isset($profile->member_nid)?$profile->member_nid:''}}</p>
                <p><b>Registration Date :</b> {{isset($profile->member_registration_date)?  \Carbon\Carbon::parse($profile->member_registration_date)->format('d F Y'):''}}</p>
              </div>
              <div class="qrCode">
                {{-- <img src="{{asset('/assets/images/card/QR.png')}}" alt="img" /> --}}
                {!! QrCode::size(76)->generate(url('/profile/card',Crypt::encrypt($profile->id))) !!}
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="IslamicCard">
          <div class="cardLeft">
            <img src="{{asset('/assets/images/card/shapeBg.svg')}}" alt="shapeBg">
          </div>
          <div class="bgLogo">
            <img src="{{asset('/assets/images/card/bgLogo.svg')}}" alt="shapeBg">
          </div>
        <div class="cardRight">
          <div class="backPart">
            <div class="userInfo">
              <p><b>If found please return to</b></p>
              <div class="backLogo">
                <img src="{{asset('/assets/images/card/logo-2.png')}}" alt="logo" />
              </div>
              <a href=""><h6>www.islamicfoundation.gov</h6></a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>