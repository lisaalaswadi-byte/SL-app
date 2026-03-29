<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saved Content</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6fb;
            margin: 0;
            padding: 30px;
        }
        .wrap {
            max-width: 700px;
            margin: 0 auto;
        }
        .title {
            font-size: 24px;
            margin-bottom: 16px;
            color: #1a1a1a;
        }
        .file-card {
            display: flex;
            align-items: center;
            gap: 12px;
            background: #fff;
            border: 1px solid #dfe3ea;
            border-radius: 10px;
            padding: 14px 16px;
            text-decoration: none;
            color: #1a1a1a;
            width: fit-content;
        }
        .file-card:hover {
            border-color: #c8352e;
        }
        .word-card:hover { border-color: #185abd; }
        .text-card:hover { border-color: #2f6b2f; }
        .file-name {
            font-weight: 600;
        }
        .actions {
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="title">Saved Files</div>

        @if(isset($saved_pdf_url))
            <a class="file-card" href="{{ $saved_pdf_url }}" target="_blank">
                <svg width="28" height="28" viewBox="0 0 24 24" aria-hidden="true">
                    <path fill="#c8352e" d="M6 2h8l4 4v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2zm7 1.5V7h3.5L13 3.5zM8 13h1.7a2.3 2.3 0 0 0 0-4.6H8V13zm1.4-3.3c.5 0 .9.4.9 1s-.4 1-.9 1H9.3V9.7h.1zM12 8.4h1.6c1.5 0 2.4.9 2.4 2.3 0 1.4-.9 2.3-2.4 2.3H12V8.4zm1.4 1.3v2h.2c.7 0 1.1-.4 1.1-1s-.4-1-1.1-1h-.2zM8 16.2h1.3V18H8v-1.8zm2.2 0h1.3V18h-1.3v-1.8zm2.2 0h1.3V18h-1.3v-1.8z"/>
                </svg>
                <span class="file-name">{{ $saved_pdf_name ?? 'file.pdf' }}</span>
            </a>
        @endif

        @if(isset($saved_word_url))
            <a class="file-card word-card" href="{{ $saved_word_url }}" target="_blank" style="margin-top: 12px;">
                <svg width="28" height="28" viewBox="0 0 24 24" aria-hidden="true">
                    <path fill="#185abd" d="M6 2h8l4 4v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2zm7 1.5V7h3.5L13 3.5zM7.5 9h2l1.1 4.5L11.8 9h1.8l1.2 4.5L16 9h1.8l-2.1 7h-1.8l-1.2-4.1-1.1 4.1H9.8L7.5 9z"/>
                </svg>
                <span class="file-name">{{ $saved_word_name ?? 'file.docx' }}</span>
            </a>
        @endif

        @if(isset($saved_text_url))
            <a class="file-card text-card" href="{{ $saved_text_url }}" target="_blank" style="margin-top: 12px;">
                <svg width="28" height="28" viewBox="0 0 24 24" aria-hidden="true">
                    <path fill="#2f6b2f" d="M4 2h10l6 6v14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2zm10 1.5V9h5.5L14 3.5zM6 12h12v2H6v-2zm0 4h12v2H6v-2z"/>
                </svg>
                <span class="file-name">{{ $saved_text_name ?? 'file.txt' }}</span>
            </a>
        @endif

        @if(!isset($saved_pdf_url) && !isset($saved_word_url) && !isset($saved_text_url))
            <p>No file found.</p>
        @endif

        <div class="actions">
            <a href="{{ route('pdf') }}">Back to PDF Editor</a>
            <br>
            <a href="{{ route('word') }}">Back to Word Editor</a>
            <br>
            <a href="{{ route('text') }}">Back to Text Editor</a>
        </div>
    </div>
</body>
</html>
