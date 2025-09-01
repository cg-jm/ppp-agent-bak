<table width="640" cellspacing="0" cellpadding="0" border="0" align="center" style="max-width:640px; width:100%;" bgcolor="#FFFFFF">
    <tr>
        <td align="center" valign="top" style="padding:20px;">
        
        <table width="600" cellspacing="0" cellpadding="0" border="0" align="center" style="max-width:600px; width:100%;">
            <tr>
                <td align="center" valign="top" style="padding-top:10px; border-bottom: 5px solid #126298;" >
                    <img src="<?= $domain; ?>/img/logo-140.png" width="140px" height="140px">
                </td>
            </tr>
            <tr>
                <td align="center" style="padding-top: 20px">
                    <h2>Hi <?= $name; ?></h2>
                    <h2>PASSWORD RESET REQUEST FOR MyBet</h2>
                </td>
            </tr>
            <tr>
                <td style="padding-top: 10px">
                    <p>Please note that this will change your current password.</p>
                    <p>Your temporary password is: <span style="color:#dc3545; font-weight:700; font-size:16px;"><?= $code; ?></span> . Please change your password immediately.</p>
                    <p>If you haven't initiated an account recovery or password reset in the last 24 hours, ignore this message.</p>
                </td>
            </tr>
            <tr>
                <td style="padding-top: 20px; font-weight:700;">
                    <p style="line-height: 0.5">Best regards,</p>
                    <p style="line-height: 0.5">MyBet Team</p>
                </td>
            </tr>
            <tr>
                <td align="center" style="padding: 20px">
                    <hr>
                    <p>Copyright © Vivendi Intermedia S.A. 2021. All Rights Reserved.</p>
                    <p><small>This email was sent to <span style="color:#5d78ff;"><?= $email; ?></span></small></p>
                </td>
            </tr>

        </table>

        

        </td>
    </tr>
</table>
