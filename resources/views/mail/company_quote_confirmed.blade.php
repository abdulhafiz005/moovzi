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

                                                                    <h1 style="color: #000; font-size: 25px; line-height: 26px; margin: 30px 0 0 0;">Quote awarded successfully!!</h1>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td valign="top" style="background-color: #fff; padding: 0;">
                                                <table border="0" cellpadding="20" cellspacing="0" width="100%" style="font-family: Roboto, RobotoDraft, Helvetica, Arial, sans-serif;">
                                                    <tbody>
                                                        <tr>
                                                            <td valign="top" style="padding: 10px;">
                                                                <div style="color: #000; font-family: Roboto, RobotoDraft, Helvetica, Arial, sans-serif; font-size: 14px; line-height: 150%; text-align: left; margin-top: 30px;">
                                                                    <h4 style="font-weight: 600; font-size: 18px; color: #000; margin-bottom:0; padding-bottom:0;">Hi <span class="color_big_heading">{{isset($company) ? $company->first_name.' '.$company->last_name : 'User'}},</span></h4>
                                                                    <p>Congratulation! Your quote accepted by {{isset($user) ? $user->first_name.' '.$user->last_name : 'User'}}</p>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <table border="0" cellpadding="20" cellspacing="0" width="100%" >
                                                    <tbody>
                                                        <tr>
                                                            <td colspan="12" style=" padding-top: 0; padding-bottom: 0; "><h4 style="margin-left: 10px;font-weight: 600; font-size: 18px; color: #000; margin: 0; padding: 0; font-family: Roboto, RobotoDraft, Helvetica, Arial, sans-serif;">Booking Details</h4></td>
                                                        </tr>
                                                        <tr>
                                                            <td style="font-size: 14px; padding-bottom: 20px">
                                                                <table style="font-size: 14px; width: 100%;">
                                                                    <tbody>
                                                                        <tr>
                                                                            <td style="padding: 5px; font-size: 16px; color: #000; font-family: Roboto, RobotoDraft, Helvetica, Arial, sans-serif;">Booking ID:</td>
                                                                            <td style="padding: 5px; font-size: 16px; color: #000; font-family: Roboto, RobotoDraft, Helvetica, Arial, sans-serif;">{{isset($booking) ? $booking->booking_number : '12345678'}}</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="padding: 5px; font-size: 16px; color: #000; font-family: Roboto, RobotoDraft, Helvetica, Arial, sans-serif;">Quote Amount:</td>
                                                                            <td style="padding: 5px; font-size: 16px; color: #000; font-family: Roboto, RobotoDraft, Helvetica, Arial, sans-serif;">AED {{isset($booking) ? $booking->qouted_amount : '420'}}</td>
                                                                        </tr>
                                                                        

                                                                       

                                                                        
                                                                       

                                                                       
                                                                        
                                                                    </tbody>
                                                                </table>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <table border="0" cellpadding="20" cellspacing="0" width="100%" >
                                                    <tbody>
                                                        <tr>
                                                            <td colspan="12" style=" padding-top: 0; padding-bottom: 0; "><h4 style="margin-left: 10px;font-weight: 600; font-size: 18px; color: #000; margin: 0; padding: 0; font-family: Roboto, RobotoDraft, Helvetica, Arial, sans-serif;">Customer Details</h4></td>
                                                        </tr>
                                                        <tr>
                                                            <td style="font-size: 14px; padding-bottom: 20px">
                                                                <table style="font-size: 14px; width: 100%;">
                                                                    <tbody>
                                                                        <tr>
                                                                            <td style="padding: 5px; font-size: 16px; color: #000; font-family: Roboto, RobotoDraft, Helvetica, Arial, sans-serif;">Name:</td>
                                                                            <td style="padding: 5px; font-size: 16px; color: #000; font-family: Roboto, RobotoDraft, Helvetica, Arial, sans-serif;">{{isset($user) ? $user->first_name.' '.$user->last_name : '-'}}</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="padding: 5px; font-size: 16px; color: #000; font-family: Roboto, RobotoDraft, Helvetica, Arial, sans-serif;">Email:</td>
                                                                            <td style="padding: 5px; font-size: 16px; color: #000; font-family: Roboto, RobotoDraft, Helvetica, Arial, sans-serif;">{{isset($user) ? $user->email : '-'}}</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="padding: 5px; font-size: 16px; color: #000; font-family: Roboto, RobotoDraft, Helvetica, Arial, sans-serif;">Phone:</td>
                                                                            <td style="padding: 5px; font-size: 16px; color: #000; font-family: Roboto, RobotoDraft, Helvetica, Arial, sans-serif;">{{isset($user) ? $user->dial_code : '-'}}{{isset($user) ? $user->phone : '-'}}</td>
                                                                        </tr>
                                                                        
                                                                    </tbody>
                                                                </table>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <table border="0" cellpadding="20" cellspacing="0" width="100%" style="font-family: Roboto, RobotoDraft, Helvetica, Arial, sans-serif;">
                                                    <tbody>
                                                        <tr>
                                                            <td valign="top" style="padding: 10px;">
                                                                <div style="color: #000; font-family: Roboto, RobotoDraft, Helvetica, Arial, sans-serif; font-size: 14px; line-height: 150%; text-align: left; margin-top: 30px;">
                                                                    <p>
                                                                        Kindly check  <?php echo '<a class="dropdown-item"
                                                                        href="' . route('vendor.login') . '"><i
                                                                            class="bx bx-show"></i> Moovzy Partner Panel </a>'; ?>  to get more details 
                                                                        <a class="dropdown-item"
                                                                            href="{{isset($booking) ? route('vendor.bookings.view', ['id' => encrypt($booking->id)]) : '#'}}"><i
                                                                                class="bx bx-show"></i> Click here </a>
                                                                        .For any assistance contact Moovzy helpline 04252622 / 052323424 or send email at help@moovzy.com
                                                                    </p>
                                                                </div>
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
