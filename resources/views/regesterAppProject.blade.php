<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Document App</title>

<style>
body {
    margin: 0;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: #1e1e2f;
    font-family: Arial, sans-serif;
}

/* wrapper for perspective */
.wrapper {
    perspective: 1200px;
}

/* form container */
form {
    width: 350px;
    padding: 30px;
    border-radius: 15px;
    background: #2c2c54;
    transform: rotateX(12deg) rotateY(-10deg);
    transform-style: preserve-3d;
    box-shadow:
        20px 20px 40px rgba(0,0,0,0.7),
        -10px -10px 20px rgba(255,255,255,0.05);
    transition: 0.4s;
}

/* hover effect */
form:hover {
    transform: rotateX(0deg) rotateY(0deg) translateY(-10px);
}

/* labels */
.form-label {
    color: #fff;
    display: block;
    margin-bottom: 5px;
    transition: 0.3s;
}

/* inputs */
.form-control {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border-radius: 8px;
    border: none;
    outline: none;
    background: #1a1a2e;
    color: #fff;
    box-shadow:
        inset 3px 3px 6px rgba(0,0,0,0.7),
        inset -3px -3px 6px rgba(255,255,255,0.05);
    transition: 0.3s;
}

/* glowing focus */
.form-control:focus {
    border: 1px solid #0096ff;
    box-shadow:
        0 0 15px rgba(0,150,255,0.6),
        inset 2px 2px 5px rgba(0,0,0,0.6);
}

/* floating labels */
.form-control:focus + .form-label,
.form-control:not(:placeholder-shown) + .form-label {
    transform: translateY(-20px);
    font-size: 12px;
    color: #0096ff;
}

/* checkbox */
.form-check {
    display: flex;
    align-items: center;
    margin-bottom: 15px;
}

.form-check-input {
    margin-right: 8px;
}

/* help text */
.form-text {
    font-size: 12px;
    color: #aaa;
    margin-bottom: 10px;
}

/* button */
.btn {
    width: 100%;
    padding: 10px;
    border-radius: 8px;
    border: none;
    cursor: pointer;
    background: linear-gradient(145deg, #3a3a6a, #1a1a2e);
    color: #fff;
    font-weight: bold;
    box-shadow:
        5px 5px 15px rgba(0,0,0,0.7),
        -3px -3px 10px rgba(255,255,255,0.05);
    transition: 0.3s;
}

/* hover effect */
.btn:hover {
    background: linear-gradient(145deg, #4a4a8a, #2a2a4e);
    box-shadow: 0 0 15px rgba(0,150,255,0.7);
}

/* click effect */
.btn:active {
    transform: translateY(3px);
    box-shadow:
        inset 3px 3px 10px rgba(0,0,0,0.7),
        inset -2px -2px 6px rgba(255,255,255,0.05);
}
form:hover{
    
    background: linear-gradient(145deg, #4a4a8a, #2a2a4e);
    box-shadow: 0 10px 15px rgba(0,150,255,0.7);
}

/* spacing */
.mb-3 {
    margin-bottom: 15px;
}
.form-check-label{
    color:white;
}
</style>

</head>
<body>

<div class="wrapper">

@if($errors->any())
  @foreach($errors->all() as $error)
     <center><h1 style='color:white'>{{$error}}</h1></center>
  @endforeach
@endif

<form method='post' action='dashbored'>

    @csrf 
  
  <div class="mb-3">
     <label for="exampleInputEmail1" class="form-label">Email address</label><br>
    <input type="email" class="form-control" id="exampleInputEmail1" placeholder=" Email"  name='email' value="{{old('email')}}">
    <br>
   
    <div class="form-text">We'll never share your email with anyone else.</div>
  </div>

  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Password</label><br>
    <input type="password" class="form-control" id="exampleInputPassword1" placeholder=" password" name='password' value="{{old('password')}}">
    <br>
    
  </div>

  <div class="mb-3 form-check">
    <input type="checkbox" class="form-check-input" id="exampleCheck1">
    <label class="form-check-label" for="exampleCheck1">Check me out</label>
  </div>

  <button type="submit" class="btn">Submit</button>

</form>

</div>

<script>
/* Interactive tilt effect */
const form = document.querySelector("form");
document.querySelector(".wrapper").addEventListener("mousemove", (e) => {
  const { offsetWidth: w, offsetHeight: h } = form;
  const { offsetX: x, offsetY: y } = e;
  const rotateX = ((y / h) - 0.5) * 20;
  const rotateY = ((x / w) - 0.5) * 20;
  form.style.transform = `rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
});

document.querySelector(".wrapper").addEventListener("mouseleave", () => {
  form.style.transform = "rotateX(12deg) rotateY(-10deg)";
});
</script>

</body>
</html>
