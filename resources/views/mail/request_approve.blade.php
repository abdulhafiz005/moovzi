<!DOCTYPE html>
<html>
    <head>
        <title></title>
    </head>
    <body style="background-color: #c3c1bf; padding: 0; width: 100%; margin: 0;">
        <div marginwidth="0" marginheight="0">
            <div marginwidth="0" marginheight="0" id="" dir="ltr" style="background-color: #c3c1bf; margin: 0; padding: 20px 0 20px 0; width: 100%; margin: 0;">
                <table border="0" cellpadding="0" cellspacing="0" height="100%" width="100%">
                    <tbody>
                        <tr>
                            <td align="center" valign="top">
                                <table border="0" cellpadding="0" cellspacing="0" width="600" style="background-color: #eee; border: 0px solid #dadada; border-radius: 10px !important; overflow: hidden;">
                                    <tbody>
                                        <!-- Header -->
                                        <tr>
                                            <td>
                                                <div style="padding: 15px 20px; background: #eee; padding-bottom: 15px;">
                                                    <table style="background: #eee; font-family: Roboto, Helvetica, Arial, sans-serif; font-size: 14px; width: 100%;">
                                                        <tbody>
                                                            <tr>
                                                                <td align="center">
                                                                    <img src="{{ asset('') }}admin-assets/assets/img/logo.png" alt="" style="max-width: 190px; margin-bottom: 0px;" />
                                                                    <h1 style="color: #000; font-size: 25px; margin: 30px 0 0 0;">
                                                                        New Customer Request
                                                                    </h1>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </td>
                                        </tr>

                                        <!-- Body -->
                                        <tr>
                                            <td valign="top" style="background-color: #fff; padding: 20px;">
                                                <div style="color: #000; font-family: Roboto, Helvetica, Arial, sans-serif; font-size: 14px; line-height: 150%; text-align: left;">
                                                    <h4 style="font-weight: 600; font-size: 18px; color: #000; margin-bottom: 10px;">
                                                        Hi {{ isset($company) ? $company->company_name : 'Provider' }},
                                                    </h4>
                                                    <p>
                                                        There is a new customer request available for your attention per the below.
                                                    </p>

                                                    <h4 style="font-weight: 600; font-size: 16px; margin-top: 20px;">Request Details:</h4>
                                                    <table style="width: 100%; font-size: 14px;">
                                                        <tbody>
                                                            <tr>
                                                                <td style="padding: 5px; font-weight: bold;">Request ID:</td>
                                                                <td style="padding: 5px;">#{{ isset($booking) ? $booking->booking_number : 'MZ-000441' }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td style="padding: 5px; font-weight: bold;">Request Type:</td>
                                                                <td style="padding: 5px;">{{ isset($company) ? $company->category_name : 'International Home Relocation' }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td style="padding: 5px; font-weight: bold;">Location:</td>
                                                                <td style="padding: 5px;">{{ isset($details) ? $details['area'] . ', ' . $details['city'] : 'Downtown Dubai' }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td style="padding: 5px; font-weight: bold;">Request Date:</td>
                                                                <td style="padding: 5px;">{{ isset($details) ? \Carbon\Carbon::parse($details['date'])->format('d M Y') : '17 Sep 2025' }}</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>

                                                    <h4 style="font-weight: 600; font-size: 16px; margin-top: 20px;">Next Steps:</h4>
                                                    <p>
                                                        Review the request and submit your quotation via the dashboard by
                                                        <a href="{{ route('vendor.booking.sendquote', ['id' => isset($booking) ? encrypt($booking->id) : '1']) }}" style="color: #2e3280; text-decoration: underline;">
                                                            clicking here
                                                        </a>.
                                                    </p>
                                                </div>
                                            </td>
                                        </tr>

                                        <!-- Footer -->
                                        <tr>
                                            <td>
                                                <div style="padding: 20px; background: #eee;">
                                                    <table style="background: #eee; font-family: Roboto, Helvetica, Arial, sans-serif; font-size: 14px; width: 100%;">
                                                        <tbody>
                                                            <tr>
                                                                <td style="text-align: center;">
                                                                    <p style="color: #000;">&#169;{{ date('Y') }} {{ config('app.name') }}. All Rights Reserved.</p>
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
