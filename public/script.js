function printt(){
    let textarea = document.getElementById('bold');

let content = textarea.value;
let bg = window.getComputedStyle(textarea).background;

let newWindow = window.open('', '', 'width=600,height=400');

newWindow.document.write(`
    <html>
    <head>
        <style>
            body {
                margin: 0;
            }
            .box {
                width: 100%;
                height: 100vh;
                background-image:${bg};
                white-space: pre-wrap;
                padding: 10px;
                box-sizing: border-box;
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

function bold(){
    document.getElementById('bold').style.fontWeight="bold";
}
function normal(){
    document.getElementById('bold').style.fontWeight="normal";
}
function showTextColor(){
    document.getElementById('colors').style.visibility='visible';
}
function hide(){
    document.getElementById('colors').style.visibility="hidden";
}
function red(){
    document.getElementById('bold').style.color="red";
}
function black(){
    document.getElementById('bold').style.color="black";
}
function purple(){
    document.getElementById('bold').style.color="purple";
}
function blue(){
    document.getElementById('bold').style.color="blue";
}
function navy(){
    document.getElementById('bold').style.color="navy";
}
function fontShow(){
    document.getElementById('fonts').style.visibility="visible";
}
function hideFont(){
    document.getElementById('fonts').style.visibility="hidden";
}
function normal(){
    document.getElementById('bold').style.fontStyle='normal';
}
function italic(){
    document.getElementById('bold').style.fontStyle='italic';
}
function oblique(){
    document.getElementById('bold').style.fontStyle='oblique';
}
function showColor(){
    document.getElementById('bg').style.visibility="visible";
}
function redBg(){
    document.getElementById('bold').style.backgroundColor=' rgba(255, 0, 0, 0.488)';
}
function purpleBg(){
    document.getElementById('bold').style.backgroundColor='rgba(128, 0, 128, 0.634)';
}
function blueBg(){
    document.getElementById('bold').style.backgroundColor=' rgba(7, 7, 239, 0.568)';
}
function navyBg(){
    document.getElementById('bold').style.backgroundColor=' rgba(0, 0, 128, 0.508) ';
}
function white(){
    document.getElementById('bold').style.backgroundColor='white';
}
function hideElement(){
    document.getElementById('bg').style.visibility="hidden";
}
function stiker(){
    document.getElementById('sticres').style.visibility="visible";
}
function stikerHide(){
    document.getElementById('sticres').style.visibility="hidden";
}
function appear1(){
    document.getElementById('bold').style.backgroundImage="url('/image/c.png')";
    document.getElementById('bold').style.backgroundAttachment="scroll";
    document.getElementById('bold').style.backgroundSize="contain";
    document.getElementById('bold').style.backgroundRepeat="no-repeat";
}
function nothaing(){
  document.getElementById('bold').style.backgroundImage="url('/image/w.png')";
  document.getElementById('bold').style.backgroundAttachment="scroll";
    document.getElementById('bold').style.backgroundSize="contain";
    document.getElementById('bold').style.backgroundRepeat="no-repeat";
}
function appear2(){
    document.getElementById('bold').style.backgroundImage="url('/image/r.png')";
    document.getElementById('bold').style.backgroundAttachment="scroll";
    document.getElementById('bold').style.backgroundSize="contain";
    document.getElementById('bold').style.backgroundRepeat="no-repeat";
}

function appear3(){
    document.getElementById('bold').style.backgroundImage="url('/image/j.png')";
    document.getElementById('bold').style.backgroundAttachment="scroll";
    document.getElementById('bold').style.backgroundSize="contain";
    document.getElementById('bold').style.backgroundRepeat="no-repeat";
}

function appear4(){
    document.getElementById('bold').style.backgroundImage="url('/image/sandy.png')";
    document.getElementById('bold').style.backgroundAttachment="scroll";
    document.getElementById('bold').style.backgroundSize="contain";
    document.getElementById('bold').style.backgroundRepeat="no-repeat";
}

function appear5(){
    document.getElementById('bold').style.backgroundImage="url('/image/simple.png')";
    document.getElementById('bold').style.backgroundAttachment="scroll";
    document.getElementById('bold').style.backgroundSize="contain";
    document.getElementById('bold').style.backgroundRepeat="no-repeat";
}

function appear6(){
    document.getElementById('bold').style.backgroundImage="url('/image/fast.png')";
    document.getElementById('bold').style.backgroundAttachment="scroll";
    document.getElementById('bold').style.backgroundSize="contain";
    document.getElementById('bold').style.backgroundRepeat="no-repeat";
}

function appear7(){
    document.getElementById('bold').style.backgroundImage="url('/image/san.png')";
    document.getElementById('bold').style.backgroundAttachment="scroll";
    document.getElementById('bold').style.backgroundSize="contain";
    document.getElementById('bold').style.backgroundRepeat="no-repeat";
}

function appear8(){
    document.getElementById('bold').style.backgroundImage="url('/image/jury.png')";
    document.getElementById('bold').style.backgroundAttachment="scroll";
    document.getElementById('bold').style.backgroundSize="contain";
    document.getElementById('bold').style.backgroundRepeat="no-repeat";
}

function appear9(){
    document.getElementById('bold').style.backgroundImage="url('/image/beer.png')";
    document.getElementById('bold').style.backgroundAttachment="scroll";
    document.getElementById('bold').style.backgroundSize="contain";
    document.getElementById('bold').style.backgroundRepeat="no-repeat";
}