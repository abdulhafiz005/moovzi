<!DOCTYPE html>
<html>
    <head>
        <title> </title>
    </head>
    <body style="background-color: #c3c1bf; padding: 0; width: 100%; margin: 0;">
        <div marginwidth="0" marginheight="0">
            <div marginwidth="0" marginheight="0" id="" dir="ltr" style="background-color: #c3c1bf; margin: 0; padding: 20px 0 20px 0; width: 100%; margin: 0;">
                <table border="0" cellpadding="0" cellspacing="0" height="100%" width="100%">
                    <tbody>
                        <tr>
                            <td align="center" valign="top" style="">
                                <table border="0" cellpadding="0" cellspacing="0" width="600" style="background-color: #eee; border: 0px solid #dadada; border-radius: 10px !important; overflow: hidden;">
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div style="padding: 15px 20px; background: #eee; padding-bottom: 15px;">
                                                    <table style="background: #eee; font-family: Roboto, RobotoDraft, Helvetica, Arial, sans-serif; font-size: 14px; width: 100%;">
                                                        <tbody>
                                                            <tr>
                                                                <td style="width: 75%;" align="center">
                                                                    <img src="{{ asset('') }}admin-assets/assets/img/logo.png" alt="" style="max-width: 190px; margin-bottom: 0px;" />

                                                                    <h1 style="color: #000; font-size: 25px; line-height: 26px; margin: 30px 0 0 0;">Your One-Time Password (OTP)</h1>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td align="center" valign="top" style="background: #fff;">
                                                <table border="0" cellpadding="0" cellspacing="0" width="600" style="background: #fff;">
                                                    <tbody>
                                                        <tr>
                                                            <td valign="top" style="background-color: #fff; padding: 0;">
                                                                <table border="0" cellpadding="20" cellspacing="0" width="100%" style="font-family: Roboto, RobotoDraft, Helvetica, Arial, sans-serif;">
                                                                    <tbody>
                                                                        <tr>
                                                                            <td valign="top" style="padding-bottom: 0px;">
                                                                                <div
                                                                                    style="
                                                                                        color: #000;
                                                                                        font-family: Roboto, RobotoDraft, Helvetica, Arial, sans-serif;
                                                                                        font-size: 14px;
                                                                                        line-height: 150%;
                                                                                        text-align: left;
                                                                                        margin-top: 30px;
                                                                                    "
                                                                                >
                                                                                    <h4 style="font-weight: 600; font-size: 18px; color: #000;">Dear {{isset($name) ? $name : 'User'}},</h4>
                                                                                    <p style="margin: 0 0 16px; font-size: 14px; line-height: 26px; color: #000; text-align: left;">
                                                                                         <p style="margin: 0 0 16px; font-size: 14px; line-height: 26px; color: #000; text-align: left;">Your One-Time Password (OTP) for verification is</p>
                                                                                        <p style="margin: 0 0 16px; font-size: 14px; line-height: 26px; color: #000; text-align: left;">
                                                                                            <strong>{{isset($otp) ? $otp : '1234'}}</strong>
                                                                                            </p>
                                                <p style="margin: 0 0 16px; font-size: 14px; line-height: 26px; color: #000; text-align: left;">                                         Please do not share it with anyone for security reasons.
                                        If you did not request this, please ignore this email.  </p>
                                                                                    </p>
                                                                                </div>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>
                                                                                <h4 style="color: #000; font-size: 14px; margin: 0px 0px 8px; text-align: left;">Thank You,</h4>
                                                                                <p style="color: #000; font-size: 16px; margin: 0px 0px 10px; text-align: left;">Team {{ config('app.name') }}</p>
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
                                                <div style="padding: 20px; background: #eee;">
                                                    <table style="background: #eee; font-family: Roboto, RobotoDraft, Helvetica, Arial, sans-serif; font-size: 14px; width: 100%;">
                                                        <tbody>
                                                            <tr>
                                                                <td style="text-align: center;">
                                                                    <p style="color: #000;">&#169;{{date('Y')}} {{ config('app.name') }}. All Rights Reserved.</p>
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
