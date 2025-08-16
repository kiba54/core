<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Rexhold</title>
    <style>
        .mce-content-body {
            background-color: #FFFFFF;
            color: #000000;
            font-family: Verdana, Arial, Helvetica, sans-serif;
            font-size: 14px;
            line-height: 1.3;
        }
        table {
            font-family: Verdana, Arial, Helvetica, sans-serif;
            font-size: 14px;
            line-height: 1.3;
            margin-inline-start: auto;
            margin-inline-end: auto;
            border-collapse: collapse;
            table-layout: fixed;
            margin-left: auto;
            margin-right: auto;
            overflow-wrap: break-word;
            word-break: break-word;
            background-color: white;
            color: black;
            width: 600px;
        }
    </style>
</head>
<body id="tinymce" class="mce-content-body">
    <div class="wrapper" style="background-color: white; color: black;">
        <table class="layout layout--no-gutter" align="center">
            <tbody>
                <tr>
                    <td style="padding: 0px; text-align: left; vertical-align: top;">
                        <!-- Logo -->
                        <img src="https://varngardcapitals.com/path-to-your-logo.png" alt="Varngard Capitals Logo" width="376" height="167" style="display: block; margin: 0 auto;"><br>

                        <!-- Message Body -->
                        <div style="margin-left: 20px; margin-right: 20px;">
                            <span style="font-size: large;">Hi<br></span>
                            <p>{!! $body !!}</p>
                        </div>

                        <!-- Footer -->
                        <div style="margin-left: 20px; margin-right: 20px; margin-bottom: 24px;">
                            <p style="margin: 0;">Thanks,<br><strong>varngardcapitals.com</strong></p>
                            <p style="margin: 0;"><strong><a href="https://varngardcapitals.com" target="_blank" rel="noopener">https://varngardcapitals.com</a></strong></p>
                            <p style="margin: 0;">Support: <a href="mailto:support@varngardcapitals.com">support@varngardcapitals.com</a></p>

                            <br>

                            <p style="margin: 0; text-align: center;"><strong>Varngard Capitals © 2025. All Rights Reserved.</strong></p>
                            <p style="margin: 0; text-align: center;">
                                <a href="https://t.me/+18203048602" target="_blank">
                                    <img src="https://www.freepnglogos.com/uploads/telegram-logo-png-0.png" alt="Telegram" width="18" height="18">
                                </a>
                                &nbsp;
                                <a href="https://api.whatsapp.com/send?phone=13603625656" target="_blank">
                                    <img src="https://img.icons8.com/color/452/whatsapp--v1.png" alt="WhatsApp" width="28" height="28">
                                </a>
                            </p>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Disable link navigation inside editor -->
    <script>
        document.addEventListener && document.addEventListener("click", function(e) {
            for (var elm = e.target; elm; elm = elm.parentNode) {
                if (elm.nodeName === "A") {
                    e.preventDefault();
                }
            }
        }, false);
    </script>
</body>
</html>
