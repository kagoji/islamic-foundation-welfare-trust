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
        <div class="cardLeft"></div>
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
                <h4>Member ID: 01033030001</h4>
                <h2>Mohammad Abdullah Al Saki</h2>
                <p><b>Member Type : </b> Imam</p>
                <p><b>Mobile : </b> 01832070233</p>
                <p><b>NID :</b> 12121212121212</p>
                <p><b>Registration Date :</b> 14 July 2021</p>
              </div>
              <div class="qrCode">
                <img src="{{asset('/assets/images/card/QR.png')}}" alt="img" />
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="IslamicCard">
        <div class="cardLeft"></div>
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