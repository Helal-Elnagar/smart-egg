<table class="wrapper" width="100%" cellpadding="0" cellspacing="0" role="presentation">
    <tr>
        <td align="center">
            <table class="content" width="100%" cellpadding="0" cellspacing="0" role="presentation">
                <tr>
                    <td class="header" style="padding:25px 0; text-align:center;">
                        @php
                            $brand = config('app.name');
                            $url = $url ?? config('app.url');
                            $logoPath = public_path('dashboard-assets/images/logo.png');
                            $logoBase64 = file_exists($logoPath) ? base64_encode(file_get_contents($logoPath)) : null;
                        @endphp
                        <a href="{{ $url }}" style="display:inline-flex; align-items:center; gap:10px; text-decoration:none;">
                            @if($logoBase64)
                                <img src="data:image/png;base64,{{ $logoBase64 }}" alt="{{ $brand }}" style="height:40px; width:auto; display:inline-block;" />
                            @endif
                            <span style="font-size:18px; font-weight:600; color:#333;">{{ $brand }}</span>
                        </a>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
