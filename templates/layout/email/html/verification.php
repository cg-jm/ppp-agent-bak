<table width="640" cellspacing="0" cellpadding="0" border="0" align="center" style="max-width:640px; width:100%;" bgcolor="#FFFFFF">
    <tr>
        <td align="center" valign="top" style="padding:20px;">
        
        <table width="600" cellspacing="0" cellpadding="0" border="0" align="center" style="max-width:600px; width:100%;">
            <tr>
                <td align="center" valign="top" style="padding:10px; background: #1e74fd;" >
                    <h1 style="color:#FFFFFF; font-family: 'Raleway', sans-serif;">MyBet</h1>
                </td>
            </tr>
            <tr>
                <td style="padding: 20px">
                    <p>Hi <?= $name; ?>,</p>

                    <p>Go to <strong>Personal Profile</strong> then input the code below in the verification code field</p>
                    <p>Click the verify button.</p>
                </td>
            </tr>
            <tr>
                <td align="center" style="padding: 20px">
                    <span style="
                                        width: 60%;
                                        background: #1e74fd;
                                        align-items: center;
                                        display: inline-block;
                                        font-weight: normal;
                                        text-decoration: none;
                                        text-align: center;
                                        vertical-align: middle;
                                        padding: 0.45rem 1rem;
                                        font-size: 1rem;
                                        line-height: 1.5;
                                        border-radius: 0.25rem;
                                        color: #ffffff;
                                        box-sizing: border-box;
                                        -webkit-text-size-adjust:none;mso-hide:all;
                                        box-shadow: 0px 4px 16px 0px rgba(40, 42, 60, 0.15);    
                                        transition: all 0.3s ease 0s;"><?= $code; ?></span>
                </td>
            </tr>
            <tr>
                <td style="padding: 20px">
                    <p style="line-height: 0.5">Cheers,</p>
                    <p style="line-height: 0.5">MyBet Team</p>
                </td>
            </tr>
            <tr>
                <td style="padding: 20px">
                    <hr>
                    <!-- <p>Need help? Email us at support@fadlife.com.ph or call 02 123 4567 (Mon-Fri, 9am-9pm & Sat-Sun,10am-7pm).</p> -->

                    <p><small>This email was sent to <span style="color:#5d78ff;"><?= $email; ?></span></small></p>
                </td>
            </tr>

        </table>

        

        </td>
    </tr>
</table>
