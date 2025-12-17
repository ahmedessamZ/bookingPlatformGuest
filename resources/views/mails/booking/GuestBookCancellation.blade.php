<x-mail-layout>
    <table
                    align="center"
                    cellpadding="0"
                    cellspacing="0"
                    class="es-content"
                    role="none"
                    style="
                  mso-table-lspace: 0pt;
                  mso-table-rspace: 0pt;
                  border-collapse: collapse;
                  border-spacing: 0px;
                  width: 100%;
                  table-layout: fixed !important;
                "
                >
                    <tbody>
                    <tr style="border-collapse: collapse">
                        <td align="center" style="padding: 0; margin: 0">
                            <table
                                align="center"
                                bgcolor="#ffffff"
                                cellpadding="0"
                                cellspacing="0"
                                class="es-content-body"
                                role="none"
                                style="
                          mso-table-lspace: 0pt;
                          mso-table-rspace: 0pt;
                          border-collapse: collapse;
                          border-spacing: 0px;
                          background-color: #ffffff;
                          border-top: 1px solid transparent;
                          border-right: 1px solid transparent;
                          border-left: 1px solid transparent;
                          width: 600px;
                          border-bottom: 1px solid transparent;
                        "
                            >
                                <tbody>
                                <tr style="border-collapse: collapse">
                                    <td
                                        align="left"
                                        style="
                                margin: 0;
                                padding-top: 20px;
                                padding-right: 40px;
                                padding-bottom: 40px;
                                padding-left: 40px;
                              "
                                    >
                                        <table
                                            cellpadding="0"
                                            cellspacing="0"
                                            role="none"
                                            style="
                                  mso-table-lspace: 0pt;
                                  mso-table-rspace: 0pt;
                                  border-collapse: collapse;
                                  border-spacing: 0px;
                                "
                                            width="100%"
                                        >
                                            <tbody>
                                            <tr style="border-collapse: collapse">
                                                <td
                                                    align="left"
                                                    style="
                                        padding: 0;
                                        margin: 0;
                                        width: 518px;
                                      "
                                                >
                                                    <table
                                                        cellpadding="0"
                                                        cellspacing="0"
                                                        role="presentation"
                                                        style="
                                          mso-table-lspace: 0pt;
                                          mso-table-rspace: 0pt;
                                          border-collapse: collapse;
                                          border-spacing: 0px;
                                        "
                                                        width="100%"
                                                    >
                                                        <tbody>
                                                        <tr style="border-collapse: collapse">
                                                            <td
                                                                align="right"
                                                                class="es-text-rtl es-text-ltr"
                                                                style="
                                                padding: 0;
                                                margin: 0;
                                                padding-right: 10px;
                                              "
                                                            >
                                                                <p
                                                                    style="
                                                  margin: 0;
                                                  mso-line-height-rule: exactly;
                                                  font-family: 'lucida sans unicode',
                                                    'lucida grande', sans-serif;
                                                  line-height: 21px;
                                                  letter-spacing: 0;
                                                  color: #333333;
                                                  font-size: 14px;
                                                  direction: ltr;
                                                "
                                                                >
                                                                    ​
                                                                </p>

                                                                @if($type == "guest_accepted")
                                                                    <p style="
                                                  margin: 0;
                                                  mso-line-height-rule: exactly;
                                                  font-family: arial,
                                                    'helvetica neue', helvetica,
                                                    sans-serif;
                                                  line-height: 21px;
                                                  letter-spacing: 0;
                                                  color: #333333;
                                                  font-size: 14px;
                                                  direction: ltr;
                                                ">
                                                                        Dear Guest
                                                                        <br/>
                                                                        We would like to inform you that your booking has been canceled
                                                                        <br/>
                                                                        If you would like to book a new experience or inquire about another one please contact us
                                                                        <br/>
                                                                        Best regards
                                                                        <br/>
                                                                        Booking team
                                                                        <br/>
                                                                        <br/>
                                                                        عزيزي الضيف
                                                                        <br/>
                                                                        نود أن نبلغك بأنه تم إلغاء الحجز الخاص بك.
                                                                        <br/>
                                                                        إذا كنت ترغب في حجز تجربة أو الاستفسار عن تجربة أخرى، تواصل معنا.
                                                                        <br/>
                                                                        أطيب التحيات،
                                                                        <br/>
                                                                        فريق منصة الحجز
                                                                        <br/>

                                                                    </p>
                                                                @elseif($type == "host_accepted")
                                                                    <p style="
                                                  margin: 0;
                                                  mso-line-height-rule: exactly;
                                                  font-family: arial,
                                                    'helvetica neue', helvetica,
                                                    sans-serif;
                                                  line-height: 21px;
                                                  letter-spacing: 0;
                                                  color: #333333;
                                                  font-size: 14px;
                                                  direction: ltr;
                                                ">
                                                                        Dear guest
                                                                        <br/>
                                                                        We are sorry to inform you that the host has canceled your experience
                                                                        <br/>
                                                                        You can check and book different experiences via
                                                                        <br/>
                                                                        <a href="https://Booking/en">Booking</a>
                                                                        <br/>
                                                                        Best Regards
                                                                        <br/>
                                                                        Booking Team
                                                                        <br/>
                                                                        <br/>
                                                                        عزيزي\تي الضيف\ة
                                                                        <br/>
                                                                        نحن في غاية الأسف لابلاغكم ان المستضيف قد الغى حجزكم
                                                                        <br/>
                                                                        يمكنكم الاطلاع على المزيد من تجارب منصة الحجز المختلفة عبر موقعنا
                                                                        <br/>
                                                                        <a href="https://Booking/en">Booking</a>
                                                                        <br/>
                                                                        مع أطيب التحيات
                                                                        <br/>
                                                                        فريق الحجز
                                                                    </p>
                                                                @elseif($type == "guest_refund")
                                                                    <p style="margin: 0; mso-line-height-rule: exactly; font-family: arial, 'helvetica neue', helvetica, sans-serif; line-height: 21px; letter-spacing: 0; color: #333333; font-size: 14px; direction: ltr;">
                                                                        Dear guest,
                                                                        <br/>
                                                                        We want to inform you that your booking has been canceled
                                                                        <br/>
                                                                        Please note that you will be refunded the full experience price within five business days
                                                                        <br/>
                                                                        Best regards
                                                                        <br/>
                                                                        Booking team
                                                                        <br/>
                                                                        <br/>
                                                                        عزيزي الضيف
                                                                        <br/>
                                                                        نود أن نبلغك بأنه تم إلغاء الحجز الخاص بك
                                                                        <br/>
                                                                        سيتم استرجاع كامل المبلغ إلى حسابك
                                                                        <br/>
                                                                        أطيب التحيات
                                                                        <br/>
                                                                        فريق منصة الحجز
                                                                    </p>
                                                                @elseif($type == "guest_half_refund")
                                                                    <p style="margin: 0; mso-line-height-rule: exactly; font-family: arial, 'helvetica neue', helvetica, sans-serif; line-height: 21px; letter-spacing: 0; color: #333333; font-size: 14px; direction: ltr;">
                                                                        Dear guest
                                                                        <br/>
                                                                        We want to inform you that your booking has been canceled
                                                                        <br/>
                                                                        Please note that you will be refunded 50% of the experience price because you cancelled 48 hours before your experience within five business days
                                                                        <br/>
                                                                        Best regards
                                                                        <br/>
                                                                        Booking team
                                                                        <br/>
                                                                        <br/>
                                                                        عزيزي الضيف
                                                                        <br/>
                                                                        نود أن نبلغك بأنه تم إلغاء الحجز الخاص بك
                                                                        <br/>
                                                                        سيتم استرجاع 50٪ من المبلغ إلى حسابك نظرًا لأن الإلغاء تم قبل موعد التجربة بأقل من 48 ساعة
                                                                        <br/>
                                                                        أطيب التحيات
                                                                        <br/>
                                                                        فريق منصة الحجز
                                                                    </p>

                                                                @elseif($type == "host_refund")
                                                                    <p style="margin: 0; mso-line-height-rule: exactly; font-family: arial, 'helvetica neue', helvetica, sans-serif; line-height: 21px; letter-spacing: 0; color: #333333; font-size: 14px; direction: ltr;">
                                                                        Dear guest
                                                                        <br/>
                                                                        We want to inform you that the host has canceled your booking
                                                                        <br/>
                                                                        Please note that you will be fully refunded for the experience price within five business days
                                                                        <br/>
                                                                        Best regards
                                                                        <br/>
                                                                        Booking team
                                                                        <br/>
                                                                        <br/>
                                                                        عزيزي الضيف
                                                                        <br/>
                                                                        نود أن نبلغك بأنه تم إلغاء الحجز الخاص بك من قبل المستضيف
                                                                        <br/>
                                                                        سيتم استرجاع المبلغ كامل إلى حسابك
                                                                        <br/>
                                                                        أطيب التحيات
                                                                        <br/>
                                                                        فريق منصة الحجز
                                                                    </p>

                                                                @endif


                                                                <p
                                                                    style="
                                                  margin: 0;
                                                  mso-line-height-rule: exactly;
                                                  font-family: arial,
                                                    'helvetica neue', helvetica,
                                                    sans-serif;
                                                  line-height: 21px;
                                                  letter-spacing: 0;
                                                  color: #333333;
                                                  font-size: 14px;
                                                  direction: ltr;
                                                "
                                                                >
                                                                    <br/>
                                                                </p>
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
                                <tr style="border-collapse: collapse">
                                    <td align="left" style="padding: 0; margin: 0">
                                        <table
                                            cellpadding="0"
                                            cellspacing="0"
                                            role="none"
                                            style="
                                  mso-table-lspace: 0pt;
                                  mso-table-rspace: 0pt;
                                  border-collapse: collapse;
                                  border-spacing: 0px;
                                "
                                            width="100%"
                                        >
                                            <tbody>
                                            <tr style="border-collapse: collapse">
                                                <td
                                                    align="center"
                                                    style="
                                        padding: 0;
                                        margin: 0;
                                        width: 598px;
                                      "
                                                    valign="top"
                                                >
                                                    <table
                                                        cellpadding="0"
                                                        cellspacing="0"
                                                        role="presentation"
                                                        style="
                                          mso-table-lspace: 0pt;
                                          mso-table-rspace: 0pt;
                                          border-collapse: collapse;
                                          border-spacing: 0px;
                                        "
                                                        width="100%"
                                                    >
                                                        <tbody>
                                                        <tr style="border-collapse: collapse">
                                                            <td
                                                                align="left"
                                                                style="padding: 0; margin: 0"
                                                            >
                                                                <p
                                                                    style="
                                                  margin: 0;
                                                  mso-line-height-rule: exactly;
                                                  font-family: arial,
                                                    'helvetica neue', helvetica,
                                                    sans-serif;
                                                  line-height: 21px;
                                                  letter-spacing: 0;
                                                  color: #333333;
                                                  font-size: 14px;
                                                "
                                                                >
                                                                    ​
                                                                </p>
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
                        </td>
                    </tr>
                    </tbody>
                </table>
</x-mail-layout>
