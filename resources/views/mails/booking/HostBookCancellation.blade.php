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
                                                                        المستضيف/المستضيفة العزيز/ة
                                                                        <br/>
                                                                        نأسف لابلاغك بانه تم إلغاء طلب الحجز من قبل الضيف
                                                                        <br/>
                                                                        {{$booking->booking_ref}}
                                                                        <br/>
                                                                        لا تترددوا في التواصل معنا.شكرًا لتعاونكم
                                                                        <br/>
                                                                        شكرًا لتفهمك ونتمنى لك تجربة ناجحة في المستقبل
                                                                        <br/>
                                                                        مع أطيب التحيات
                                                                        <br/>
                                                                        فريق الحجز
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
                                                                        المستضيف/المستضيفة العزيز/ة
                                                                        <br/>
                                                                        نود إعلامك بأنه قد تم ألغاء طلب رقم
                                                                        <br/>
                                                                        {{$booking->booking_ref}}
                                                                        <br/>
                                                                        إذا لديك أي استفسار، الرجاء التواصل معنا
                                                                        <br/>
                                                                        مع أطيب التحيات
                                                                        <br/>
                                                                        فريق الحجز
                                                                        <br/>
                                                                    </p>
                                                                @elseif($type == "guest_refund")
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
                                                                        المستضيف/المستضيفة العزيز/ة
                                                                        <br/>
                                                                        نود إعلامك بأن الضيف قد ألغى طلب
                                                                        <br/>
                                                                        {{$booking->booking_ref}}
                                                                        <br/>
                                                                        علما بأنه .سيتم استرجاع كامل المبلغ المدفوع الى الضيف خلال ٣ ايام عمل
                                                                        <br/>
                                                                        إذا لديك أي استفسار، الرجاء التواصل معنا
                                                                        <br/>
                                                                        شكرًا لتفهمك ونتمنى لك تجربة ناجحة في المستقبل
                                                                        <br/>
                                                                        مع أطيب التحيات
                                                                        <br/>
                                                                        فريق الحجز
                                                                        <br/>
                                                                    </p>
                                                                @elseif($type == "guest_half_refund")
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
                                                                        المستضيف/المستضيفة العزيز/ة
                                                                        <br/>
                                                                        نود إعلامك بأن الضيف قد ألغى طلب رقم
                                                                        <br/>
                                                                        {{$booking->booking_ref}}
                                                                        <br/>
                                                                        علما بأنه سيتم تحويل ٥٠٪ من قيمة التجربة الى حسابكم خلال ٣ ايام عمل
                                                                        <br/>
                                                                        إذا لديك أي استفسار، الرجاء التواصل معنا
                                                                        <br/>
                                                                        شكرًا لتفهمك ونتمنى لك تجربة ناجحة في المستقبل
                                                                        <br/>
                                                                        مع أطيب التحيات
                                                                        <br/>
                                                                        فريق الحجز
                                                                        <br/>
                                                                    </p>
                                                                @elseif($type == "host_refund")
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
                                                                        المستضيف/المستضيفة العزيز/ة
                                                                        <br/>
                                                                        نود إعلامكم بأن طلب الحجز قد تم إلغاؤه بعد أن قام الضيف بدفع قيمة التجربة
                                                                        <br/>
                                                                        {{$booking->booking_ref}}
                                                                        <br/>
                                                                        سيتم استرجاع كامل المبلغ المدفوع الى الضيف
                                                                        <br/>
                                                                        إذا كان لديكم أي استفسار أو بحاجة إلى دعم إضافي
                                                                        <br/>
                                                                        لا تترددوا في التواصل معنا. شكرًا لتعاونكم
                                                                        <br/>
                                                                        مع أطيب التحيات
                                                                        <br/>
                                                                        فريق الحجز
                                                                        <br/>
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
