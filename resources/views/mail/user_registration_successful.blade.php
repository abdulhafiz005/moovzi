<!DOCTYPE html>
<html>
    <head>
        <title> </title>
    </head>
    <body style="background-color: #2e32806; padding: 0; width: 100%; margin: 0;">
        <div marginwidth="0" marginheight="0">
            <div marginwidth="0" marginheight="0" id="" dir="ltr" style="background-color: #2e32806; margin: 0; padding: 20px 0 20px 0; width: 100%; margin: 0;">
                <table border="0" cellpadding="0" cellspacing="0" height="100%" width="100%">
                    <tbody>
                        <tr>
                            <td align="center" valign="top" style="">
                                <table border="0" cellpadding="0" cellspacing="0" width="600" style="background-color: #171a20; border: 0px solid #dadada; border-radius: 10px !important; overflow: hidden;">
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div style="padding: 15px 20px; background: #0f0f0f; padding-bottom: 15px;">
                                                    <table style="background: #0f0f0f; font-family: Roboto, RobotoDraft, Helvetica, Arial, sans-serif; font-size: 14px; width: 100%;">
                                                        <tbody>
                                                            <tr>
                                                                <td style="width: 75%;" align="center">
                                                                    <img src="{{ asset('') }}admin-assets/assets/img/logo.png" alt="" style="max-width: 190px; margin-bottom: 0px;" />

                                                                    <h1 style="color: #fff; font-size: 25px; line-height: 26px; margin: 30px 0 0 0;"> Your Registration Completed Successfully!!</h1>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td align="center" valign="top" style="background: #000;">
                                                <table border="0" cellpadding="0" cellspacing="0" width="600" style="background: #000000;">
                                                    <tbody>
                                                        <tr>
                                                            <td valign="top" style="background-color: #000; padding: 0;">
                                                                <table border="0" cellpadding="20" cellspacing="0" width="100%" style="font-family: Roboto, RobotoDraft, Helvetica, Arial, sans-serif;">
                                                                    <tbody>
                                                                        <tr>
                                                                            <td valign="top" style="padding-bottom: 0px;">
                                                                                <div
                                                                                    style="
                                                                                        color: #fff;
                                                                                        font-family: Roboto, RobotoDraft, Helvetica, Arial, sans-serif;
                                                                                        font-size: 14px;
                                                                                        line-height: 150%;
                                                                                        text-align: left;
                                                                                        margin-top: 30px;
                                                                                    "
                                                                                >
                                                                                    <h4 style="font-weight: 600; font-size: 18px; color: #fff;">Dear {{$user->first_name.' '}},</h4>
                                                                                    <p style="margin: 0 0 16px; font-size: 14px; line-height: 26px; color: #fff; text-align: left;">
                                                                                        Congratulation! Your <span style="color: #2e32806; font-weight: 600">( Moovzy partner account)</span>  is successfully created. <br>
                                                                                        You can now login to the Moovzy app using your registered email address and password and make orders.<br>
                                                                                         For any assistance contact Moovzy helpline 04252622 / 052323424 or send email at help@moovzy.com
                                                                                    </p>
                                                                                </div>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>
                                                                                <h4 style="color: #fff; font-size: 14px; margin: 0px 0px 8px; text-align: left;">Thank You,</h4>
                                                                                <p style="color: #fff; font-size: 16px; margin: 0px 0px 10px; text-align: left;">Team {{ config('app.name') }}</p>
                                                                            </td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div style="padding: 20px; background: #0f0f0f;">
                                                    <table style="background: #0f0f0f; font-family: Roboto, RobotoDraft, Helvetica, Arial, sans-serif; font-size: 14px; width: 100%;">
                                                        <tbody>
                                                            <tr>
                                                                <td style="text-align: center;">
                                                                    <p style="color: #fff;">&#169;{{date('Y')}} {{ config('app.name') }}. All Rights Reserved.</p>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </body>
</html>
