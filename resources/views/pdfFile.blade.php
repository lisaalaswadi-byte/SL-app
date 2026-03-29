<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $file_name }}</title>
</head>
<body style="
    background-color: {{ $bg_color_hex ? '#'.$bg_color_hex : 'transparent' }};
">
    <div style="position: relative; min-height: 300px;">
    @if(!empty($sticker_data_uri))
        <img src="{{ $sticker_data_uri }}" alt="sticker" style="position:absolute; top:0; right:0; width:140px; opacity:0.35;">
    @endif
    <h2 style="margin:0 0 12px 0;">{{ $file_name }}</h2>
    <div style="
        white-space: pre-wrap;
        color: {{ $text_color_hex ? '#'.$text_color_hex : '#000' }};
        font-style: {{ $font_style ?? 'normal' }};
        font-weight: {{ !empty($is_bold) && $is_bold ? 'bold' : 'normal' }};
    ">
        {{ $file_content }}
    </div>
    </div>
</body>
</html>