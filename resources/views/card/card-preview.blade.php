<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>ID CARD</title>
    <link href="{{ asset('vendors/bootstrap/dist/css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{asset('/assets/css/card-pdf.css')}}" />
    <link rel="stylesheet" href="{{asset('/assets/css/style.css')}}" />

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
    <div class="headerLogo">
      <img src="{{asset('/assets/images/card/Header.svg')}}" alt="header logo" width="100%" />
    </div>
    
    <div class="mainBody">
      <div style="box-shadow: 0px 3px 6px 0px rgba(0, 0, 0, 0.16);
      border-radius: 6px;
      overflow: hidden;
      position: relative;
      margin-bottom: 15px;
      height: 206px;">
      <div style="position: absolute;
      top: 10px;
      right: 10px;
      cursor: pointer;">
       <a  onclick="window.location='{{url('/profile/card/download',Crypt::encrypt($profile->id))}}'"> <i class="fa fa-print"></i></a>
      </div>
        <div style="width: 47px;
        height: 100%;
        position: absolute;
        top: 0;
        left: 0;">
          <img src="{{asset('/assets/images/card/shapeBg.svg')}}" alt="shapeBg">
        </div>
        <div style="position: absolute;
        right: 0;
        bottom: 0;">
          <img src="{{asset('/assets/images/card/bgLogo.svg')}}" alt="shapeBg">
        </div>
        <div style="padding-left: 47px;">
          <div style="padding-top: 22px;">
            <div style="display: flex;
            position: relative;
            z-index: 1;
            margin-left: -30px;">
              <div style="margin-right: 20px;">
                <div style="box-shadow: 0px 3px 6px 0px rgba(0, 0, 0, 0.16);
                width: 62px;
                height: 62px;
                border-radius: 50%;
                border: 3px solid #fff;
                display: flex;
                align-items: center;
                justify-self: center;
                overflow: hidden;">
                  <img src="{{ $profile->member_profile_image}}" alt="user" />
                </div>
              </div>
              <div style="padding-bottom: 10px;">
                <h4 style="color: #1e9155;
                font-size: 11px;
                font-weight: 500;
                margin-bottom: 3px;">Member ID: {{isset($profile->member_number)?$profile->member_number:''}}</h4>
                <h2 style="color: #107842;
                font-size: 15px;
                font-weight: 700;
                margin-bottom: 13px;">{{isset($profile->member_name)?$profile->member_name:''}}</h2>
                <p style="font-size: 12px;
                font-weight: 400;
                color: #2a2a2a;
                margin-bottom: 5px;"><b style="font-weight: 500;">Member Type : </b> {{isset($profile->member_type)? Str::ucfirst($profile->member_type):''}}</p>
                <p style="font-size: 12px;
                font-weight: 400;
                color: #2a2a2a;
                margin-bottom: 5px;">Mobile :<b style="font-weight: 500;"> {{isset($profile->member_mobile_number)?$profile->member_mobile_number:''}}</p>
                <p style="font-size: 12px;
                font-weight: 400;
                color: #2a2a2a;
                margin-bottom: 5px;"><b style="font-weight: 500;">NID :</b> {{isset($profile->member_nid)?$profile->member_nid:''}}</p>
                <p style="font-size: 12px;
                font-weight: 400;
                color: #2a2a2a;
                margin-bottom: 5px;"><b style="font-weight: 500;">Registration Date :</b> {{isset($profile->member_registration_date)?  \Carbon\Carbon::parse($profile->member_registration_date)->format('d F Y'):''}}</p>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="footer">
        <p>
          <a href="http://www.islamicfoundation.gov.bd/"
            >www.islamicfoundation.gov.bd</a
          >
        </p>
      </div>
  </body>
</html>
