<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>New Contact Inquiry</title>
  <style>
    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .fadeUp { animation: fadeUp .7s ease-out both; }
  </style>
</head>

<body style="margin:0;padding:0;background:#f0fdfa;font-family:Arial,Helvetica,sans-serif;">
  <div style="display:none;max-height:0;overflow:hidden;opacity:0;color:transparent;">
    New inquiry from {{ $data['name'] ?? 'a visitor' }} — RedLion Construction Aggregates Trading
  </div>

  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0"
         style="background:#f0fdfa;padding:34px 12px;">
    <tr>
      <td align="center">

        <table role="presentation" width="720" cellspacing="0" cellpadding="0" border="0"
               style="width:100%;max-width:720px;border-radius:22px;overflow:hidden;
                      background:#ffffff;border:1px solid #ccfbf1;
                      box-shadow:0 25px 60px rgba(20,184,166,.15);"
               class="fadeUp">

          <!-- Top Accent Bar -->
          <tr>
            <td style="height:6px;background:linear-gradient(90deg,#14b8a6,#06b6d4,#0ea5e9,#6366f1);"></td>
          </tr>

          <!-- Header -->
          <tr>
            <td style="padding:20px 24px;background:linear-gradient(135deg,#14b8a6,#0f766e);color:#ffffff;">
              <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                <tr>
                  <td valign="middle">
                    <table role="presentation" cellspacing="0" cellpadding="0" border="0">
                      <tr>
                        <td>
                          <div style="width:52px;height:52px;border-radius:14px;
                                      background:rgba(255,255,255,.15);
                                      border:1px solid rgba(255,255,255,.3);
                                      overflow:hidden;">
                            <img src="{{ $data['logo_url'] ?? 'https://your-domain.com/images/redlion-logo.png' }}"
                                 width="52" height="52" alt="RedLion Logo"
                                 style="display:block;border:0;width:52px;height:52px;object-fit:cover;">
                          </div>
                        </td>
                        <td style="padding-left:12px;">
                          <div style="font-weight:900;letter-spacing:.14em;font-size:12px;text-transform:uppercase;">
                            RedLion
                          </div>
                          <div style="font-weight:800;font-size:15px;margin-top:2px;">
                            Construction Aggregates Trading
                          </div>
                          <div style="font-size:12px;opacity:.9;margin-top:4px;">
                            New Contact Inquiry
                          </div>
                        </td>
                      </tr>
                    </table>
                  </td>

                  <td align="right" valign="middle">
                    <span style="display:inline-block;padding:8px 14px;border-radius:999px;
                                 background:rgba(255,255,255,.2);
                                 border:1px solid rgba(255,255,255,.35);
                                 font-size:12px;font-weight:900;letter-spacing:.08em;">
                      NEW
                    </span>
                  </td>
                </tr>
              </table>
            </td>
          </tr>

          <!-- Body -->
          <tr>
            <td style="padding:24px;background:#ffffff;">

              <div style="font-size:14px;color:#0f766e;line-height:1.7;">
                A visitor submitted a message from your website contact form. Here are the details:
              </div>

              <!-- Name & Email -->
              <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin-top:16px;">
                <tr>
                  <td valign="top" style="padding:0 6px 10px 0;">
                    <div style="padding:16px;border-radius:16px;background:#f0fdfa;border:1px solid #99f6e4;">
                      <div style="font-size:11px;color:#0d9488;font-weight:900;letter-spacing:.12em;text-transform:uppercase;">
                        Name
                      </div>
                      <div style="margin-top:8px;font-size:15px;font-weight:900;color:#134e4a;">
                        {{ $data['name'] ?? '—' }}
                      </div>
                    </div>
                  </td>

                  <td valign="top" style="padding:0 0 10px 6px;">
                    <div style="padding:16px;border-radius:16px;background:#f0fdfa;border:1px solid #99f6e4;">
                      <div style="font-size:11px;color:#0d9488;font-weight:900;letter-spacing:.12em;text-transform:uppercase;">
                        Email
                      </div>
                      <div style="margin-top:8px;font-size:15px;font-weight:900;">
                        <a href="mailto:{{ $data['email'] ?? '' }}"
                           style="color:#0ea5e9;text-decoration:none;">
                          {{ $data['email'] ?? '—' }}
                        </a>
                      </div>
                    </div>
                  </td>
                </tr>
              </table>

              <!-- Phone & Inquiry Type -->
              <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin-top:2px;">
                <tr>
                  <td valign="top" style="padding:0 6px 10px 0;">
                    <div style="padding:16px;border-radius:16px;background:#fefce8;border:1px solid #fde68a;">
                      <div style="font-size:11px;color:#a16207;font-weight:900;letter-spacing:.12em;text-transform:uppercase;">
                        Phone Number
                      </div>
                      <div style="margin-top:8px;font-size:15px;font-weight:900;color:#713f12;">
                        {{ $data['phone'] ?? '—' }}
                      </div>
                    </div>
                  </td>

                  <td valign="top" style="padding:0 0 10px 6px;">
                    <div style="padding:16px;border-radius:16px;background:#fef2f2;border:1px solid #fecaca;">
                      <div style="font-size:11px;color:#b91c1c;font-weight:900;letter-spacing:.12em;text-transform:uppercase;">
                        Inquiry Type
                      </div>
                      <div style="margin-top:8px;font-size:15px;font-weight:900;color:#991b1b;">
                        {{ $data['inquiry_type'] ?? 'General Inquiry' }}
                      </div>
                    </div>
                  </td>
                </tr>
              </table>

              <!-- Context -->
              <div style="margin-top:6px;padding:16px;border-radius:16px;background:#ecfeff;border:1px solid #a5f3fc;">
                <div style="font-size:11px;color:#0891b2;font-weight:900;letter-spacing:.12em;text-transform:uppercase;">
                  Inquiry Context
                </div>

                <div style="margin-top:10px;color:#155e75;line-height:1.9;font-size:14px;">
                  <b>Service:</b> {{ $data['service'] ?? '—' }}<br>
                  <b>Image #:</b> {{ $data['image'] ?? '—' }}<br>
                  <b>Image Link:</b>
                  @if(!empty($data['img']))
                    <a href="{{ $data['img'] }}"
                       style="color:#0ea5e9;text-decoration:none;font-weight:900;">
                      View Image
                    </a>
                  @else
                    —
                  @endif
                </div>
              </div>

              <!-- Message -->
              <div style="margin-top:16px;">
                <div style="font-size:11px;color:#0891b2;font-weight:900;letter-spacing:.12em;text-transform:uppercase;">
                  Message
                </div>

                <div style="margin-top:10px;padding:18px;border-radius:16px;
                            background:#f8fafc;border:1px solid #e0f2fe;
                            color:#164e63;white-space:pre-line;
                            line-height:1.85;font-size:14px;">
                  {{ $data['message'] ?? '—' }}
                </div>
              </div>

              <!-- CTA -->
              <table role="presentation" cellspacing="0" cellpadding="0" border="0" style="margin-top:20px;">
                <tr>
                  <td style="border-radius:14px;">
                    <a href="{{ $replyUrl ?? ($data['reply_url'] ?? '#') }}"
                       style="display:inline-block;padding:13px 18px;
                              background:linear-gradient(135deg,#14b8a6,#0ea5e9);
                              color:#ffffff;text-decoration:none;
                              border-radius:14px;font-weight:900;
                              box-shadow:0 14px 30px rgba(14,165,233,.25);">
                      Reply Now →
                    </a>
                  </td>
                  <td style="padding-left:12px;font-size:12px;color:#0f766e;">
                    Received: {{ now()->format('M d, Y • h:i A') }}
                  </td>
                </tr>
              </table>

              <div style="margin-top:20px;height:1px;background:#ccfbf1;"></div>

              <div style="margin-top:14px;font-size:12px;color:#0f766e;line-height:1.6;">
                This message was generated by your website contact form.
              </div>

            </td>
          </tr>

          <!-- Footer -->
          <tr>
            <td style="padding:16px 22px;font-size:12px;color:#0f766e;background:#f0fdfa;">
              © {{ date('Y') }} RedLion Construction Aggregates Trading
            </td>
          </tr>

        </table>

      </td>
    </tr>
  </table>
</body>
</html>