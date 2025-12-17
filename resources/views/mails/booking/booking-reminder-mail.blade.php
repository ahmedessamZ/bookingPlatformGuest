<x-mail-layout>
    <table align="center" cellspacing="0" cellpadding="0" class="es-content" role="none"
           style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;width:100%;table-layout:fixed !important">
        <tbody>
        <tr style="border-collapse:collapse">
            <td align="center" style="padding:0;Margin:0">
                <table bgcolor="#ffffff" align="center" cellspacing="0" cellpadding="0"
                       class="es-content-body"
                       style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:#ffffff;border-top:1px solid transparent;border-right:1px solid transparent;border-left:1px solid transparent;width:600px;border-bottom:1px solid transparent"
                       role="none">
                    <tbody>
                    <tr style="border-collapse:collapse">
                        <td align="center"
                            style="Margin:0;padding-top:20px;padding-right:40px;padding-bottom:40px;padding-left:40px">
                            <table cellspacing="0" cellpadding="0" width="100%" role="none"
                                   style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px">
                                <tbody>
                                <tr style="border-collapse:collapse">
                                    <td align="center" style="padding:0;Margin:0;width:520px">
                                        <table cellspacing="0" cellpadding="0" width="100%"
                                               role="presentation"
                                               style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px">
                                            <tbody>
                                            @if($type == 'guest')
                                                <tr style="border-collapse:collapse">
                                                    <td align="left"
                                                        style="padding:0;Margin:0;padding-right:10px"><p
                                                            style="Margin:0;mso-line-height-rule:exactly;font-family:'lucida sans unicode', 'lucida grande', sans-serif;line-height:21px;letter-spacing:0;color:#333333;font-size:14px">
                                                        <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:21px;letter-spacing:0;color:#333333;font-size:14px">
                                                            <strong> Dear Guest, </strong>
                                                            <br>
                                                            This is a kindly reminder for your upcoming experience:
                                                            <br>
                                                            <a href="{{ optional(optional($booking)->experience)->url }}">
                                                                {{ optional(optional($booking)->experience)->url }}  </a>
                                                            <br>
                                                            booking date:
                                                            <br>
                                                            {{ optional(optional($booking)->dates()->first())->booking_date }}
                                                            <br>
                                                            Hostname: <br> {{ $booking->experience->user->first_name .' '. $booking->experience->user->last_name }}
                                                            <br>
                                                            Host Phone number: <br> {{ $booking->experience->user->c_code .'-'. $booking->experience->user->phone }}
                                                            <br>
                                                            Host Email: <br> {{ $booking->experience->user->email}}
                                                            <br>
                                                            Experience Location: <br> <a href="https://www.google.com/maps?q={{ $booking->experience->lat }},{{ $booking->experience->long }}"
                                                            style="
                                                            mso-line-height-rule: exactly;
                                                            text-decoration: underline;
                                                            color: #ee6c6d;
                                                            font-size: 14px;
                                                            "
                                                            target="_blank"
                                                            >https://www.google.com/maps?q={{ $booking->experience->lat }},{{ $booking->experience->long }}
                                                            </a>
                                                            <br>
                                                            <p>address: {{ $booking->experience->full_address }} </p>
                                                            <br>
                                                            Feel free to take any videos or photos but please do ask the host if he has some restrictions on the home that he does not want to show.
                                                            <br>
                                                            We look forward to hearing your feedback!
                                                            <br>
                                                            Best regards
                                                            <br>
                                                            Booking team
                                                            <br>
                                                        </p>
                                                    </td>
                                                </tr>
                                                <tr style="border-collapse:collapse">
                                                    <td align="right"
                                                        style="padding:0;Margin:0;padding-right:10px"><p
                                                            style="Margin:0;mso-line-height-rule:exactly;font-family:'lucida sans unicode', 'lucida grande', sans-serif;line-height:21px;letter-spacing:0;color:#333333;font-size:14px">
                                                        <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:21px;letter-spacing:0;color:#333333;font-size:14px">
                                                            <br>
                                                            <br>
                                                            <strong>،ضيفنا العزيز</strong>
                                                            <br>
                                                            :هذه تذكير بتجربتك القادمة
                                                            <br>
                                                            <a href="{{ optional(optional($booking)->experience)->url }}">
                                                                اضغط هنا </a>
                                                            <br>
                                                            :تاريخ الحجز
                                                            <br>
                                                            {{ optional(optional($booking)->dates()->first())->booking_date }}
                                                            <br>
                                                            :اسم المضيف
                                                            <br>
                                                            {{ $booking->experience->user->first_name .' '. $booking->experience->user->last_name }}
                                                            <br>
                                                            :رقم هاتف المضيف
                                                            <br>
                                                            {{ $booking->experience->user->c_code .'-'. $booking->experience->user->phone }}
                                                            <br>
                                                            :ايميل المضيف
                                                            <br>
                                                            {{ $booking->experience->user->email }}
                                                            <br>
                                                            :موقع التجربه
                                                            <br>
                                                            <a href="https://www.google.com/maps?q={{ $booking->experience->lat }},{{ $booking->experience->long }}"
                                                            style="
                                                            mso-line-height-rule: exactly;
                                                            text-decoration: underline;
                                                            color: #ee6c6d;
                                                            font-size: 14px;
                                                            "
                                                            target="_blank"
                                                            >https://www.google.com/maps?q={{ $booking->experience->lat }},{{ $booking->experience->long }}
                                                            </a>
                                                            <br>
                                                            <p>{{ $booking->experience->full_address }} :العنوان </p>
                                                            <br>
                                                            لا تتردد في التقاط أي فيديوهات أو صور، ولكن يرجى سؤال المضيف إذا كان لديه بعض التحفظات بشأن أجزاء من المنزل التي لا يرغب في إظهارها
                                                            <br>
                                                            !نتمنى لك تجربة ممتعة
                                                            <br>
                                                            .فريق منصة الحجز
                                                            <br>
                                                        </p>
                                                    </td>
                                                </tr>
                                            @elseif($type == 'host')
                                                <tr style="border-collapse:collapse">
                                                    <td align="right"
                                                        style="padding:0;Margin:0;padding-right:10px"><p
                                                            style="Margin:0;mso-line-height-rule:exactly;font-family:'lucida sans unicode', 'lucida grande', sans-serif;line-height:21px;letter-spacing:0;color:#333333;font-size:14px">
                                                            <br></p>
                                                        <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:21px;letter-spacing:0;color:#333333;font-size:14px">
                                                            <strong>،عزيزي\تي المستضيف\ة</strong></p>
                                                        <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:21px;letter-spacing:0;color:#333333;font-size:14px">
                                                            ​<br></p>
                                                        <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:21px;letter-spacing:0;color:#333333;font-size:14px">
                                                            .مستضيفنا العزيز, نذكرك بتجربتك القادمة <br>
                                                        </p>
                                                        <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:21px;letter-spacing:0;color:#333333;font-size:14px">
                                                            <br><strong>رابط التجربة:</strong>
                                                            <a href="{{ optional(optional($booking)->experience)->url }}">
                                                                اضغط هنا
                                                            </a>
                                                            <br>
                                                            <br><strong>:تاريخ الحجز</strong> <br>{{ optional(optional($booking)->dates()->first())->booking_date }}
                                                            - <br>
                                                        </p>
                                                        <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:21px;letter-spacing:0;color:#333333;font-size:14px">
                                                            <strong>&nbsp;:اسم الضيف </strong>
                                                            <br>
                                                            {{ $booking->user->first_name .' '. $booking->user->last_name }}
                                                            <strong> -</strong></p>
                                                        <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:21px;letter-spacing:0;color:#333333;font-size:14px">
                                                            <strong>&nbsp;:رقم
                                                                الضيف </strong>
                                                            <br>
                                                            {{ $booking->user->c_code .'-'. $booking->user->phone }} <strong> -</strong>
                                                        </p>
                                                        <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:21px;letter-spacing:0;color:#333333;font-size:14px">
                                                            <strong>&nbsp;:ايميل
                                                                الضيف </strong>
                                                            <br>
                                                            {{ $booking->user->email}} <strong> -</strong>
                                                        </p>
                                                        <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:21px;letter-spacing:0;color:#333333;font-size:14px">
                                                            <strong>​</strong></p>
                                                        <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:21px;letter-spacing:0;color:#333333;font-size:14px">
                                                            <strong>.مع أطيب التحيات</strong></p>
                                                        <p style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:21px;letter-spacing:0;color:#333333;font-size:14px">
                                                            <strong>.فريق الحجز</strong></p>
                                                        <p style="Margin:0;mso-line-height-rule:exactly;font-family:'lucida sans unicode', 'lucida grande', sans-serif;line-height:21px;letter-spacing:0;color:#333333;font-size:14px">
                                                            <br></p></td>
                                                </tr>
                                            @endif
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </td>
                    </tr>
                    <tr style="border-collapse:collapse">
                        <td align="left" style="padding:0;Margin:0">
                            <table cellpadding="0" cellspacing="0" width="100%" role="none"
                                   style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px">
                                <tbody>
                                <tr style="border-collapse:collapse">
                                    <td align="center" valign="top" style="padding:0;Margin:0;width:598px">
                                        <table cellpadding="0" cellspacing="0" width="100%"
                                               role="presentation"
                                               style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px">
                                            <tbody>
                                            <tr style="border-collapse:collapse">
                                                <td align="left" style="padding:0;Margin:0"><p
                                                        style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:21px;letter-spacing:0;color:#333333;font-size:14px">
                                                        ​</p></td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </td>
                    </tr>
                    <tr style="border-collapse:collapse">
                        <td align="left" style="padding:0;Margin:0">
                            <table cellpadding="0" cellspacing="0" width="100%" role="none"
                                   style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px">
                                <tbody>
                                <tr style="border-collapse:collapse">
                                    <td valign="top" align="center" style="padding:0;Margin:0;width:598px">
                                        <table cellpadding="0" cellspacing="0" width="100%"
                                               role="presentation"
                                               style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px">
                                            <tbody>
                                            <tr style="border-collapse:collapse">
                                                <td align="left" style="padding:0;Margin:0"><p
                                                        style="Margin:0;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:21px;letter-spacing:0;color:#333333;font-size:14px">
                                                        ​</p></td>
                                            </tr>
                                            </tbody>
                                        </table>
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
        </tbody>
    </table>
</x-mail-layout>
