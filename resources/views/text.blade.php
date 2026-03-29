<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Editor</title>
<link href='image/texticon.png' rel='icon' type='image/x=icon'>
<link rel='stylesheet' href='style2.css'>

</head>

<body class='pdf'>

<header>
<nav>

<div id='save'>
    
    <img src='image/home.png' class='home' onclick="window.location.href='index'" title='home page'>
    <img src='image/pointer.png' class='home' onclick="printt()" title='print'>
</div>

<center>

<!-- ===== BUTTONS ===== -->
<div id='fetchars'>
    <img src='image/color.png' class='fet' onclick="togglePanel('bg')" title='background colors'>
    <img src='image/bold.png' class='fet' onclick="toggleBold()" title='bold'>
    <img src='image/font.png' class='fet' onclick="togglePanel('fonts')" title='font styles'>
    <img src='image/textColor.png' class='fet' onclick="togglePanel('colors')" title='colors'>
    <img src='image/stickers.png' class='fet' onclick="togglePanel('sticres')" title='stikers'>
</div>

<!-- ===== PANELS ===== -->
<div id='colors'>
    <div onclick="setColor('red')" id="red"></div>
    <div onclick="setColor('purple')" id="purple"></div>
    <div onclick="setColor('blue')" id="blue"></div>
    <div onclick="setColor('navy')" id="navy"></div>
</div>

<div id='fonts'>
    <div onclick="setFont('normal')" id="normal">normal</div>
    <div onclick="setFont('italic')" id="italic"><i>italic</i></div>
    <div onclick="setFont('oblique')" id="oblique">oblique</div>
</div>

<div id='bg'>
    <div onclick="setBg('rgba(255, 0, 0, 0.74)')" id="redBg"></div>
    <div onclick="setBg('rgba(128,0,128,0.5)')" id="purpleBg"></div>
    <div onclick="setBg('rgba(0,0,255,0.4)')" id="blueBg"></div>
    <div onclick="setBg('rgba(0,0,128,0.4)')" id="navyBg"></div>
</div>

<div id='sticres'>
    <img src='image/c.png' class='img' onclick="setSticker('c.png')">
    <img src='image/r.png' class='img' onclick="setSticker('r.png')">
    <img src='image/j.png' class='img' onclick="setSticker('j.png')">
    <img src='image/sandy.png' class='img' onclick="setSticker('sandy.png')">
    <img src='image/simple.png' class='img' onclick="setSticker('simple.png')">
    <img src='image/fast.png' class='img' onclick="setSticker('fast.png')">
    <img src='image/san.png' class='img' onclick="setSticker('san.png')">
    <img src='image/jury.png' class='img' onclick="setSticker('jury.png')">
    <img src='image/beer.png' class='img' onclick="setSticker('beer.png')">
</div>

</center>
</nav>

<main>
       @if($errors->any())
       @foreach($errors->all() as $error)
          <script>
              alert('please fill both name path and your file content');
          </script>
       @endforeach

       @endif
<!--***********************************form***********************************-->
    <form method='post' action='textStorefile' id="editorForm">
        @csrf
<textarea id='editor' name='content' value="{{old('content')}}"></textarea>
<input type="hidden" id="text_color" name="text_color" value="">
<input type="hidden" id="bg_color" name="bg_color" value="">
<input type="hidden" id="font_style" name="font_style" value="normal">
<input type="hidden" id="is_bold" name="is_bold" value="0">
<input type="hidden" id="sticker" name="sticker" value="">
<input type='text' name='file_name' id='fileName' title='file name' placeholder='file name'>
<button type='submit' name='sendContent' title='save file'><img src='image/Save.png' class='home'></button>

</form>
<div id="editorMeta" style="margin-top:10px;color:#222;font-size:14px;">
    <span id="counter">Chars: 0 | Words: 0</span>
    <span id="saveState" style="margin-left:14px;">Not saved yet</span>
</div>
<!--***********************************form***********************************-->
</main>

</header>

<!-- ================= JS ================= -->
<script>

const textarea = document.getElementById('editor');
const form = document.getElementById('editorForm');
const fileNameInput = document.getElementById('fileName');
const hiddenTextColor = document.getElementById('text_color');
const hiddenBgColor = document.getElementById('bg_color');
const hiddenFontStyle = document.getElementById('font_style');
const hiddenIsBold = document.getElementById('is_bold');
const hiddenSticker = document.getElementById('sticker');
const counter = document.getElementById('counter');
const saveState = document.getElementById('saveState');
const DRAFT_KEY = 'editor_draft_text';

function updateCounter(){
    const text = textarea.value || '';
    const words = text.trim() ? text.trim().split(/\s+/).length : 0;
    counter.textContent = `Chars: ${text.length} | Words: ${words}`;
}

function storeDraft(){
    const draft = {
        content: textarea.value,
        file_name: fileNameInput.value,
        text_color: hiddenTextColor.value,
        bg_color: hiddenBgColor.value,
        font_style: hiddenFontStyle.value,
        is_bold: hiddenIsBold.value,
        sticker: hiddenSticker.value
    };
    localStorage.setItem(DRAFT_KEY, JSON.stringify(draft));
    saveState.textContent = 'Draft auto-saved';
}

function applyDraft(){
    const raw = localStorage.getItem(DRAFT_KEY);
    if(!raw){ return; }
    const draft = JSON.parse(raw);
    if(!draft){ return; }
    if(draft.content){ textarea.value = draft.content; }
    if(draft.file_name){ fileNameInput.value = draft.file_name; }
    hiddenTextColor.value = draft.text_color || '';
    hiddenBgColor.value = draft.bg_color || '';
    hiddenFontStyle.value = draft.font_style || 'normal';
    hiddenIsBold.value = draft.is_bold || '0';
    hiddenSticker.value = draft.sticker || '';
    if(hiddenTextColor.value){ textarea.style.color = hiddenTextColor.value; }
    if(hiddenBgColor.value){ textarea.style.backgroundColor = hiddenBgColor.value; }
    if(hiddenFontStyle.value){ textarea.style.fontStyle = hiddenFontStyle.value; }
    textarea.style.fontWeight = hiddenIsBold.value === '1' ? 'bold' : 'normal';
    if(hiddenSticker.value){
        textarea.style.backgroundImage = `url('image/${hiddenSticker.value}')`;
        textarea.style.backgroundRepeat = "no-repeat";
        textarea.style.backgroundSize = "contain";
    }
    saveState.textContent = 'Draft restored';
}

/* ===== PANEL CONTROL ===== */
function togglePanel(id){
    const panels = ['colors','fonts','bg','sticres'];

    panels.forEach(p=>{
        if(p===id){
            document.getElementById(p).classList.toggle('open');
        }else{
            document.getElementById(p).classList.remove('open');
        }
    });
}

/* ===== TEXT STYLE ===== */
function toggleBold(){
    const newWeight =
        textarea.style.fontWeight === 'bold' ? 'normal' : 'bold';
    textarea.style.fontWeight = newWeight;
    hiddenIsBold.value = newWeight === 'bold' ? '1' : '0';
}

function setFont(type){
    textarea.style.fontStyle = type;
    hiddenFontStyle.value = type;
}

/* ===== TEXT COLOR ===== */
function setColor(color){
    textarea.style.color = color;
    hiddenTextColor.value = color;
}

/* ===== BACKGROUND COLOR ===== */
function setBg(color){
    textarea.style.backgroundColor = color;
    hiddenBgColor.value = color;
    hiddenSticker.value = '';
}

/* ===== STICKERS ===== */
function setSticker(img){
    textarea.style.backgroundImage = `url('image/${img}')`;
    textarea.style.backgroundRepeat = "no-repeat";
    textarea.style.backgroundSize = "contain";
    hiddenSticker.value = img;
    hiddenBgColor.value = '';
}

/* ===== PRINT ===== */
function printt(){

let content = textarea.value;
let bg = window.getComputedStyle(textarea).background;

let newWindow = window.open('', '', 'width=600,height=400');

newWindow.document.write(`
<html>
<head>
<style>
body{margin:0;}
.box{
height:100vh;
background:${bg};
white-space:pre-wrap;
padding:10px;
}
</style>
</head>
<body>
<div class="box">${content}</div>
</body>
</html>
`);

newWindow.document.close();
newWindow.print();
}

textarea.addEventListener('input', () => { updateCounter(); storeDraft(); });
fileNameInput.addEventListener('input', storeDraft);
document.addEventListener('keydown', (e) => {
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 's') {
        e.preventDefault();
        form.requestSubmit();
    }
});
form.addEventListener('submit', () => {
    saveState.textContent = 'Saving...';
    localStorage.removeItem(DRAFT_KEY);
});

applyDraft();
updateCounter();

</script>

</body>
</html>