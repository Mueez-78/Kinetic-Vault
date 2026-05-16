<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Payment Receipt Kinetic-Vault</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f5f7; margin: 0; padding: 20px;">

    <div style="max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
        
        <div style="background-color: #2c3e50; padding: 20px; text-align: center;">
            <h1 style="color: #ffffff; margin: 0; font-size: 24px;">Kinetic-Vault</h1>
            <p style="color: #bdc3c7; margin: 5px 0 0 0; font-size: 14px;">Smart Locker Rental System</p>
        </div>

        <div style="padding: 30px;">
            <h2 style="color: #333333; font-size: 20px; margin-top: 0;">Payment Receipt</h2>
            <p style="color: #666666; font-size: 15px; line-height: 1.6;">
                Hi there, <br>
                Thank you for using our service. Your payment has been successfully processed. Here are your rental details:
            </p>

            <table style="width: 100%; border-collapse: collapse; margin-top: 20px; margin-bottom: 20px;">
                <tr>
                    <td style="padding: 12px 0; border-bottom: 1px solid #eeeeee; color: #555555; font-weight: bold;">Locker Number:</td>
                    <td style="padding: 12px 0; border-bottom: 1px solid #eeeeee; color: #333333; text-align: right;">
                        #{{ $payment->rental->locker->locker_code ?? 'N/A' }}
                    </td>
                </tr>
                <tr>
                    <td style="padding: 12px 0; border-bottom: 1px solid #eeeeee; color: #555555; font-weight: bold;">Duration:</td>
                    <td style="padding: 12px 0; border-bottom: 1px solid #eeeeee; color: #333333; text-align: right;">
                        {{ \Carbon\Carbon::parse($payment->rental->start_time)->diffInHours($payment->rental->end_time) }} Hours
                    </td>
                </tr>
                <tr>
                    <td style="padding: 12px 0; border-bottom: 1px solid #eeeeee; color: #555555; font-weight: bold;">Total Paid:</td>
                    <td style="padding: 12px 0; border-bottom: 1px solid #eeeeee; color: #27ae60; text-align: right; font-weight: bold; font-size: 18px;">
                        RM {{ number_format($payment->amount, 2) }}
                    </td>
                </tr>
                <tr>
                    <td style="padding: 12px 0; border-bottom: 1px solid #eeeeee; color: #555555; font-weight: bold;">Status:</td>
                    <td style="padding: 12px 0; border-bottom: 1px solid #eeeeee; color: #333333; text-align: right;">
                        <span style="background-color: #2ecc71; color: white; padding: 4px 8px; border-radius: 4px; font-size: 12px;">PAID</span>
                    </td>
                </tr>
            </table>

            <p style="color: #666666; font-size: 14px; text-align: center; margin-top: 30px;">
                Please proceed to the locker area to store your belongings. <br>
                Keep this receipt for your reference.
            </p>
        </div>

        <div style="background-color: #f9f9f9; padding: 15px; text-align: center; border-top: 1px solid #eeeeee;">
            <p style="color: #999999; font-size: 12px; margin: 0;">
                &copy; {{ date('Y') }} Kinetic-Vault. All rights reserved.<br>
                This is an automated email. Please do not reply.
            </p>
        </div>

    </div>

</body>
</html>