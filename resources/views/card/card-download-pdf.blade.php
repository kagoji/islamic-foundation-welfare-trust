<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>

    <style>
      html {
        -webkit-print-color-adjust: exact;
      }

      * {
        font-family: Arial, Helvetica, sans-serif;
        margin: 0;
        padding: 0;
        list-style: none;
      }
    </style>
  </head>

  <body onload="window.print()"  style="width: 414px;
  margin: 0 auto;">
    <div style="padding: 15px;">
      <div style="box-shadow: 0px 3px 6px 0px rgba(0, 0, 0, 0.16);
      border-radius: 6px;
      overflow: hidden;
      position: relative;
      margin-bottom: 15px;
      height: 206px;">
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
          <div class="frontPart">
            <div style="text-align: center;
            padding-top: 16px;
            padding-bottom: 8px;" ><img style="width: 190px;
    height: 34px;" src="{{asset('/assets/images/card/logo.png')}}" alt="logo" /></div>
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
                margin-bottom: 3px;">Member ID: 01033030001</h4>
                <h2 style="color: #107842;
                font-size: 15px;
                font-weight: 700;
                margin-bottom: 13px;">Mohammad Abdullah Al Saki</h2>
                <p style="font-size: 12px;
                font-weight: 400;
                color: #2a2a2a;
                margin-bottom: 5px;"><b style="font-weight: 500;">Member Type : </b> Imam</p>
                <p style="font-size: 12px;
                font-weight: 400;
                color: #2a2a2a;
                margin-bottom: 5px;">Mobile :<b style="font-weight: 500;"> 01832070233</p>
                <p style="font-size: 12px;
                font-weight: 400;
                color: #2a2a2a;
                margin-bottom: 5px;"><b style="font-weight: 500;">NID :</b> 12121212121212</p>
                <p style="font-size: 12px;
                font-weight: 400;
                color: #2a2a2a;
                margin-bottom: 5px;"><b style="font-weight: 500;">Registration Date :</b> 14 July 2021</p>
              </div>
              <div style="position: absolute;
              bottom: 10px;
              right: 16px;">
                
                {!! QrCode::size(76)->generate(url('/profile/qr-view',base64_encode($profile->id))) !!}
                
              </div>
            </div>
          </div>
        </div>
      </div>
      <div style="box-shadow: 0px 3px 6px 0px rgba(0, 0, 0, 0.16);
      border-radius: 6px;
      overflow: hidden;
      position: relative;
      margin-bottom: 15px;
      height: 206px;">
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
        <div style="
        padding-left: 47px;">
          <div style="text-align: center;
          padding-top: 18px;">
            <div style="  padding-bottom: 10px;">
              <p style="font-size: 12px;
                font-weight: 400;
                color: #2a2a2a;
                margin-bottom: 5px;"><b style="font-weight: 500;">If Found please return to</b></p>
              <div style="padding-top: 13px;
              padding-bottom: 20px;">
                <img src="{{asset('/assets/images/card/logo-2.svg')}}" alt="logo" />
              </div>
              <a href="http://www.islamicfoundation.gov.bd/" style="text-decoration: none; font-size: 10px;
              font-weight: 500;
              color: #2a2a2a;">www.islamicfoundation.gov.bd</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>
