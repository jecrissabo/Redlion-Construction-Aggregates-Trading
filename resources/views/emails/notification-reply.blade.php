<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="color-scheme" content="light dark">
  <meta name="supported-color-schemes" content="light dark">
  <title>{{ $subjectLine ?? 'Reply from RedLion' }}</title>

  <style>
    .container { width:100%; max-width:720px; }
    .muted { color:#94a3b8; }
    .text { color:#e5e7eb; }
    .card { background:#0b1220; border:1px solid rgba(255,255,255,.10); border-radius:18px; }
    .pill { display:inline-block; padding:8px 12px; border-radius:999px; font-size:12px; font-weight:800; letter-spacing:.08em; }
    .btn { display:inline-block; padding:12px 16px; border-radius:12px; font-weight:900; text-decoration:none; }
    .mono { font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace; }
  </style>
</head>

<body style="margin:0; padding:0; background:#05070C; font-family:Arial, Helvetica, sans-serif;">

  <div style="display:none; max-height:0; overflow:hidden; opacity:0; color:transparent;">
    Reply from RedLion — {{ $subjectLine ?? '' }}
  </div>

  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0"
         style="background:#05070C; padding:34px 12px;">
    <tr>
      <td align="center">

        <table role="presentation" class="container" width="720" cellspacing="0" cellpadding="0" border="0"
               style="width:100%; max-width:720px;">

          <tr>
            <td style="padding:0 0 14px 0;">
              <div style="height:10px; border-radius:999px; background:linear-gradient(90deg, rgba(220,38,38,.0), rgba(220,38,38,.55), rgba(59,130,246,.45), rgba(220,38,38,.0));"></div>
            </td>
          </tr>

          <tr>
            <td class="card" style="padding:18px 18px 16px 18px; background:linear-gradient(135deg,#0b1220 0%, #090f1c 60%, #070b14 100%);">

              <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                <tr>
                  <td valign="middle">
                    <table role="presentation" cellspacing="0" cellpadding="0" border="0">
                      <tr>
                        <td valign="middle" style="padding-right:12px;">
                          <img src="{{ $logoUrl ?? 'https://your-domain.com/images/redlion-logo.png' }}"
                               width="44" height="44" alt="RedLion"
                               style="display:block; border:0; border-radius:12px;">
                        </td>
                        <td valign="middle">
                          <div style="font-weight:900; letter-spacing:2px; font-size:12px; color:#fca5a5; text-transform:uppercase;">
                            RedLion
                          </div>
                          <div style="font-weight:900; font-size:16px; color:#ffffff; line-height:1.2;">
                            Construction Aggregates Trading
                          </div>
                          <div class="muted" style="font-size:12px; margin-top:4px;">
                            Admin Reply Notification
                          </div>
                        </td>
                      </tr>
                    </table>
                  </td>

                  <td align="right" valign="middle">
                    <span class="pill"
                          style="background:rgba(220,38,38,.14); border:1px solid rgba(220,38,38,.35); color:#fecaca;">
                      REPLY
                    </span>
                  </td>
                </tr>
              </table>

              <div style="margin-top:14px; height:1px; background:rgba(255,255,255,.08);"></div>

              <div style="margin-top:14px;">
                <div style="font-size:22px; font-weight:900; color:#ffffff; line-height:1.2;">
                  {{ $subjectLine ?? 'Message from Admin' }}
                </div>
                <div class="muted" style="margin-top:8px; font-size:13px; line-height:1.6;">
                  This email contains a reply from the admin team. Please read the message below.
                </div>
              </div>

            </td>
          </tr>

          <tr>
            <td style="padding:16px 0 0 0;">

              <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0"
                     class="card" style="border-radius:18px;">
                <tr>
                  <td style="padding:18px;">

                    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                      <tr>
                        <td valign="top" style="padding-right:10px;">
                          <div style="width:44px; height:44px; border-radius:14px;
                                      background:linear-gradient(135deg,#dc2626,#7f1d1d);
                                      display:inline-block; text-align:center; line-height:44px;
                                      color:#fff; font-weight:900; font-size:16px;">
                            {{ strtoupper(substr($senderName ?? 'A', 0, 1)) }}
                          </div>
                        </td>
                        <td valign="middle">
                          <div style="color:#ffffff; font-weight:900; font-size:14px;">
                            {{ $senderName ?? 'Admin' }}
                          </div>
                          <div class="muted" style="font-size:12px; margin-top:3px;">
                            RedLion Admin Team
                          </div>
                        </td>
                        <td align="right" valign="middle">
                          <div class="mono" style="font-size:11px; color:#94a3b8;">
                            {{ now()->format('M d, Y • h:i A') }}
                          </div>
                        </td>
                      </tr>
                    </table>

                    <div style="margin-top:14px; border-radius:16px; overflow:hidden; border:1px solid rgba(255,255,255,.10);">
                      <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                        <tr>
                          <td width="8" style="background:linear-gradient(180deg,#dc2626,#f97316);"></td>
                          <td style="background:rgba(255,255,255,.04); padding:16px;">
                            <div style="color:#e5e7eb; font-size:14px; line-height:1.85; white-space:pre-line;">
                              {!! nl2br(e($messageBody ?? '')) !!}
                            </div>
                          </td>
                        </tr>
                      </table>
                    </div>

                    <div style="margin-top:16px;">
                      <a class="btn"
                         href="{{ $replyWebUrl ?? '#' }}"
                         style="background:linear-gradient(135deg,#dc2626,#991b1b); color:#ffffff;">
                        Reply Back →
                      </a>

                      <span class="muted" style="font-size:12px; margin-left:10px;">
                        (opens your email composer)
                      </span>
                    </div>

                    <div class="muted" style="font-size:12px; margin-top:10px; line-height:1.6;">
                      Tip: You can also click <b>Reply</b> in your email app — it will go to the admin if Reply-To is configured.
                    </div>

                  </td>
                </tr>
              </table>

              @if(!empty($originalMessage))
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0"
                       class="card" style="margin-top:14px; border-radius:18px;">
                  <tr>
                    <td style="padding:16px 18px;">
                      <div style="font-size:11px; letter-spacing:.14em; font-weight:900; text-transform:uppercase; color:#fca5a5;">
                        Original Message
                      </div>

                      <div style="margin-top:10px; padding:14px; border-radius:16px;
                                  background:rgba(2,6,23,.60);
                                  border:1px solid rgba(148,163,184,.16);">
                        <div class="muted" style="font-size:13px; line-height:1.85; white-space:pre-line;">
                          {!! nl2br(e($originalMessage)) !!}
                        </div>
                      </div>
                    </td>
                  </tr>
                </table>
              @endif

              <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0"
                     style="margin-top:14px;">
                <tr>
                  <td style="padding:14px 6px; text-align:center;">
                    <div class="muted" style="font-size:12px; line-height:1.7;">
                      © {{ date('Y') }} RedLion Construction Aggregates Trading<br>
                      <span style="opacity:.9;">This is an automated email from your notification system.</span>
                    </div>
                  </td>
                </tr>
              </table>

            </td>
          </tr>

        </table>

      </td>
    </tr>
  </table>

</body>
</html>