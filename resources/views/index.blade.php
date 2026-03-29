<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="style2.css">
    <link href="image/logo.png" rel="icon" type="image/x-icon">

    <title>Files Maker</title>

    <script type="module" src="https://ajax.googleapis.com/ajax/libs/model-viewer/3.4.0/model-viewer.min.js"></script>

    <style>
        /* ===== CHAT BUTTON ===== */
        #chat-btn {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 999;
            cursor: pointer;
        }

        .chat-circle {
            width: 65px;
            height: 65px;
            border-radius: 50%;
            background: linear-gradient(145deg, #0a1833, #122a5c);
            display: flex;
            align-items: center;
            justify-content: center;

            /* 3D effect */
            box-shadow: 
                0 8px 15px rgba(0,0,0,0.4),
                inset 0 -3px 6px rgba(0,0,0,0.3),
                inset 0 3px 6px rgba(255,255,255,0.1);

            transition: all 0.2s ease;
        }

        .chat-circle:hover {
            transform: translateY(-3px);
            box-shadow: 
                0 12px 20px rgba(0,0,0,0.5),
                inset 0 -3px 6px rgba(0,0,0,0.4),
                inset 0 3px 6px rgba(255,255,255,0.15);
        }

        .chat-circle:active {
            transform: translateY(2px);
            box-shadow: 
                0 4px 8px rgba(0,0,0,0.4),
                inset 0 3px 6px rgba(0,0,0,0.5);
        }
    </style>
</head>

<body class="index pdf">

    <div class="index-shell">

        <aside class="index-sidebar" aria-label="About and contact">
            <div class="index-sidebar-inner">
                <h2 class="index-sidebar-title">SL App</h2>
                <p class="index-sidebar-tagline">Create PDF, Word &amp; text files in one place.</p>

                <div class="index-3d-wrap">
                    <model-viewer
                        class="index-model-viewer"
                        src="https://modelviewer.dev/shared-assets/models/Astronaut.glb"
                        alt="Interactive 3D model"
                        auto-rotate
                        camera-controls
                        shadow-intensity="1"
                        environment-image="neutral"
                        exposure="1"
                    ></model-viewer>
                </div>

                <p class="index-3d-hint">Drag to rotate · scroll to zoom</p>

                <section class="index-sidebar-section">
                    <h3>About</h3>
                    <p>
                        Files Maker helps you draft content, style it with colors and stickers,
                        then export as real PDF, Word, or plain text files.
                    </p>
                </section>

                <section class="index-sidebar-section">
                    <h3>Contact us</h3>
                    <p class="index-contact-line">
                        <span class="index-contact-label">Email</span>
                        <a href="mailto:lisaalaswadi@gmail.com">support@example.com</a>
                    </p>
                </section>
            </div>
        </aside>

        <div class="index-main">
            <header class="index-topbar">
                <img src="image/projects.png" id="home" title="Your files"
                     onclick="window.location.href='myFiles'" style='display :block;margin-right:80px'>
            </header>

            <div id="container">
                <div id="pdf" class="icon" onclick="window.location.href='pdf'">
                    <img src="image/icons8-pdf-file-94.png">
                </div>

                <div id="word" class="icon" onclick="window.location.href='word'">
                    <img src="image/icons8-microsoft-word-94.png">
                </div>

                <div id="text" class="icon" onclick="window.location.href='text'">
                    <img class="txt" src="image/icons8-notepad-100.png" style="margin-top:15%">
                </div>
            </div>
        </div>
    </div>

    <!-- ===== CHAT BUTTON (TOP RIGHT) ===== -->
    <div id="chat-btn" onclick="window.location.href='commentes'">
        <div class="chat-circle">
            <svg width="34" height="34" viewBox="0 0 24 24" fill="none">
                <path d="M21 15.5C21 16.3284 20.3284 17 19.5 17H6.41421L3 20.4142V4.5C3 3.67157 3.67157 3 4.5 3H19.5C20.3284 3 21 3.67157 21 4.5V15.5Z"
                    stroke="#fff" stroke-width="2"/>
                <circle cx="8" cy="10" r="1" fill="#fff"/>
                <circle cx="12" cy="10" r="1" fill="#fff"/>
                <circle cx="16" cy="10" r="1" fill="#fff"/>
            </svg>
        </div>
    </div>

    <script>
        if (!sessionStorage.getItem('sl_welcome')) {
            alert('Welcome to SL app');
            sessionStorage.setItem('sl_welcome', '1');
        }
    </script>

</body>
</html>