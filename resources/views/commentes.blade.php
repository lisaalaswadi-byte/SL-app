<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Discussion Chat</title>

<style>
body{
    margin:0;
    font-family: 'Segoe UI', Arial;
    background:linear-gradient(145deg, #5d89e0c2, #122a5c);
    display:flex;
    flex-direction:column;
    height:100vh;
}

/* HEADER */
header{
    display:flex;
    align-items:center;
    gap:10px;
    padding:10px 15px;
    background-color:#202c50;
    color:#fff;
}

header img{
    width:40px;
    height:40px;
    border-radius:50%;
}

.header-info{
    display:flex;
    flex-direction:column;
}

.header-info span:first-child{
    font-weight:bold;
}

.header-info span:last-child{
    font-size:12px;
    color:#8696a0;
}

/* SCREEN */
#screen{
    flex:1;
    overflow-y:auto;
    padding:15px;
    display:flex;
    flex-direction:column;
    gap:8px;
    background:linear-gradient(30deg, #184baf9f, #12295cc9);
}

/* MESSAGE BASE */
.msg{
    max-width:70%;
    padding:8px 12px;
    border-radius:8px;
    position:relative;
    font-size:14px;
}

/* LEFT */
.chat-left{
    align-self:flex-start;
    background:#202c33;
    color:#fff;
}

.chat-left::before{
    content:"";
    position:absolute;
    left:-6px;
    top:0;
    border-right:6px solid #202c33;
    border-top:6px solid transparent;
}

/* RIGHT (UPDATED GRADIENT) */
.chat-right{
    align-self:flex-end;
    background: linear-gradient(145deg, rgba(10,24,51,0.95), rgba(135,206,250,0.6));
    color:#fff;
}

.chat-right::before{
    content:"";
    position:absolute;
    right:-6px;
    top:0;
    border-left:6px solid rgba(10,24,51,0.95);
    border-top:6px solid transparent;
}

/* TIME */
.timestamp{
    font-size:10px;
    display:block;
    text-align:right;
    margin-top:4px;
    color:#cfd6e6;
}

/* INPUT BAR */
form{
    display:flex;
    align-items:center;
    gap:8px;
    padding:10px;
    background:#202c33;
}

/* INPUT */
.input-box{
    flex:1;
    display:flex;
    align-items:center;
    background:#2a3942;
    border-radius:25px;
    padding:5px 10px;
}

.input-box input{
    flex:1;
    border:none;
    outline:none;
    background:transparent;
    color:#fff;
    padding:8px;
}

/* BUTTON (UPDATED GRADIENT) */
button{
    width:45px;
    height:45px;
    border:none;
    border-radius:50%;
    cursor:pointer;
    font-size:18px;
    color:#fff;

    background: linear-gradient(145deg, rgba(10,24,51,1), rgba(135,206,250,0.7));

    box-shadow:
        0 5px 10px rgba(0,0,0,0.5),
        inset 0 2px 5px rgba(255,255,255,0.2);

    transition:0.2s;
}

button:hover{
    transform:translateY(-3px);
    box-shadow:
        0 10px 15px rgba(0,0,0,0.6),
        inset 0 2px 5px rgba(255,255,255,0.3);
}

button:active{
    transform:translateY(2px);
}
</style>
</head>

<body>

<header>
    <img src="image/user.png">
    <div class="header-info">
        <span>Chat Room</span>
        <span>online</span>
    </div>
</header>

<section id="screen">
    @if($errors->any())
 @foreach($errors->all() as $error)
   <script>
     alert('make shure you have content in your docment and file name ☺');
     </script>
 @endforeach
 @endif
@foreach($messges as $ms)

    @if($ms->user_id == auth()->id())
        <div class="msg chat-right">
            {{ $ms->comment }}
            <span class="timestamp">{{ $ms->created_at }}</span>
        </div>
    @else
        <div class="msg chat-left">
            {{ $ms->comment }}
            <span class="timestamp">{{ $ms->created_at }}</span>
        </div>
    @endif

@endforeach

</section>

<form action="commentControl" method="post">
    @csrf

    <div class="input-box">
        <input type="text" name="comment" placeholder="Type a message">
    </div>

    <button type="submit">&#9658;</button>
</form>

</body>
</html>