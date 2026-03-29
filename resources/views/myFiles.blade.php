<!
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Store</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            background: #1e1e2f;
            font-family: Arial, sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 40px 20px;
        }

        /* ── Header ── */
        #header {
            color: #fff;
            font-weight: bold;
            font-style: italic;
            font-size: 2rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            text-shadow: 0 4px 10px rgba(0, 0, 0, 0.5);
            align-self: flex-start;
            margin-left: 40px;
            margin-bottom: 10px;
        }

        /* ── Divider ── */
        hr {
            width: calc(100% - 80px);
            border: none;
            height: 3px;
            background: linear-gradient(90deg, #7f5af0, #4bc2f5, #7f5af0);
            border-radius: 2px;
            margin-bottom: 40px;
            box-shadow: 0 0 10px rgba(127, 90, 240, 0.6);
        }

        /* ── Grid ── */
        main {
            width: 100%;
            max-width: 1100px;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 28px;
            padding: 0 40px;
        }

        /* ── File Card ── */
        .file-card {
            background: #2a2a3d;
            border: 1px solid #3a3a55;
            border-radius: 14px;
            padding: 28px 20px 22px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 14px;
            cursor: pointer;
            position: relative;
            transition:
                transform 0.25s ease,
                box-shadow 0.25s ease,
                border-color 0.25s ease;

            /* Subtle resting 3D lift */
            box-shadow:
                0 4px 6px rgba(0, 0, 0, 0.4),
                0 1px 3px rgba(0, 0, 0, 0.3);
        }

        .file-card:hover {
            transform: translateY(-10px) rotateX(4deg) rotateY(-3deg) scale(1.03);
            border-color: #7f5af0;

            /* Deep 3D box-shadow on hover */
            box-shadow:
                0 2px 0px  #4a2fa0,
                0 4px 0px  #3d2585,
                0 6px 0px  #311d6b,
                0 8px 0px  #251556,
                0 10px 0px #190e40,
                0 20px 30px rgba(127, 90, 240, 0.45),
                0 30px 60px rgba(0, 0, 0, 0.5);
        }

        /* ── File Icon ── */
        .file-icon {
            width: 56px;
            height: 68px;
            background: linear-gradient(145deg, #7f5af0,#4bc2f5);
            border-radius: 6px 14px 14px 14px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(127, 90, 240, 0.4);
        }

        /* Folded corner */
        .file-icon::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 16px;
            height: 16px;
            background: #1e1e2f;
            border-radius: 0 0 0 6px;
            clip-path: polygon(100% 0, 100% 100%, 0 0);
        }

        .file-icon svg {
            width: 24px;
            height: 24px;
            fill: #fff;
            opacity: 0.9;
        }

        /* ── File Name ── */
        .file-name {
            color: #e0e0f0;
            font-size: 0.9rem;
            font-weight: bold;
            text-align: center;
            word-break: break-word;
        }

        /* ── File Meta ── */
        .file-meta {
            color: #6e6e9a;
            font-size: 0.75rem;
            text-align: center;
        }

        /* ── Badge ── */
        .badge {
            position: absolute;
            top: 12px;
            right: 12px;
            background: #2cb67d;
            color: #fff;
            font-size: 0.6rem;
            font-weight: bold;
            text-transform: uppercase;
            padding: 2px 7px;
            border-radius: 20px;
            letter-spacing: 0.5px;
        }

        .badge.new   { background: #7f5af0; }
        .badge.hot   { background: #e85d4a; }
        .badge.saved { background: #4bc2f5; }
    </style>
</head>
<body>

    <header id="header">Your Files</header>
    <hr>

    <main>
        @foreach($filepdf as $file)
    <div class="file-card">
        <span class="badge new">New</span>

        <div class="file-icon">
         
         <a href="{{ asset('storage/'.$file->user_file) }}" target="_blank">open</a>
        </div>

        <div class="file-name">{{ $file->file_name }}</div>
    </div>
@endforeach
    </main>

</body>
</html>