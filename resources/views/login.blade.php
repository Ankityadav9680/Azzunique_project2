<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<style>
    .main{
  display:flex;
  height:90vh;
}

/* LEFT */
.left{
  width:55%;
  text-align:center;
  padding-top:40px;
}

.phone-circle{
  width:355px;
  height:363px;
  background:#2e86de;
  border-radius:50%;
  margin:auto;
  display:flex;
  justify-content:center;
  align-items:center;
  position: relative;
  top: -10px;
}

.phone{
  width:191px;
}

.btn{
  width:260px;
  margin:25px auto;
  padding:14px;
  color:#fff;
  font-weight:bold;
  border-radius:30px;
}

.red{ background:#e74c3c; }
.green{ background:#27ae60; }

.aeps{
  width:277px;
}

/* RIGHT */
.right{
  width:45%;
  display:flex;
  justify-content:center;
  align-items:center;
}

.login-box{
  width:80%;
}

.login-box h3{
  margin-bottom:15px;
      font-size: 34px;
}

.login-box input{
  width:100%;
  padding:12px;
  margin-bottom:12px;
  border:1px solid #ccc;
}

.pass-box{
  position:relative;
}

.pass-box i{
  position:absolute;
  right:10px;
  top:14px;
  color:#888;
}

.forgot{
  float:right;
  font-size:13px;
  margin-bottom:15px;
}

.captcha{
  display:flex;
  gap:10px;
  margin-bottom:15px;
}

.code{
  background:#eee;
  padding:12px 18px;
  font-weight:bold;
  color:red;
}

.login-btn{
  width:100%;
  padding:12px;
  background:#1e3799;
  color:#fff;
  border:none;
}

.links{
  display:flex;
  justify-content:space-between;
  font-size:13px;
  margin-top:12px;
}

.play{
  width:160px;
  margin-top: -297px;
  margin-left: 375px;
}

/* FOOTER */
footer{
  background:#1e3799;
  color:#fff;
  padding:15px 40px;
  display:flex;
  position: relative;
    top: -100px;
  justify-content:space-between;
}

.social i{
  margin-left:10px;
  
}

/* RESPONSIVE */
@media(max-width:768px){
  .main{
    flex-direction:column;
  }
  .left,.right{
    width:100%;
  }
}
</style>
 <a class="navbar-brand" href="#">
    <img src="{{ asset('asset/azz1.png') }}" alt="Azzunique" height="60" style="    position: relative;
    left: 159px;">
    </a>
<div class="main">

  <!-- LEFT -->
   
 
    <div  >
      <img src="{{ asset('asset/man9.png') }}" style="position: relative;
     top: 69px;">
    </div>

    <!-- <div class="btn red" style="position: relative;
    left: 372px; top: -337px;">BALANCE ENQUIRY</div>

    <img src="{{ asset('asset/man8.jpg') }}" style="position: relative; top: -219px; left: 132px;" class="aeps">

    <div class="btn green" style="    position: relative;
         top: -129px;
    left: -87px; width: 214px;">CASH WITHDRAWAL</div>
  </div> -->

  <!-- RIGHT -->
  <div class="right">
    <div class="login-box" style="position: relative;
    top: -100px;">

      <h3 style="mar">Login</h3>

      <input type="text" placeholder="Registered Mobile No*">
      <div class="pass-box">
        <input type="password" placeholder="Password*">
        <i class="fa fa-eye-slash"></i>
      </div>

      <a href="#" class="forgot text-decoration-none">Forgot Password</a>

      <div class="captcha">
        <span class="code">MpraGC</span>
        <input type="text" placeholder="Enter Captcha">
      </div>

      <button  class="login-btn">Login</button>

      <div class="links">
        <a>How to do KYC</a>
        <a href="#">Training Video</a>
        <a href="#">Register here</a>
      </div>

      <img src="{{ asset('asset/sam2.png') }}" class="play">
    </div>
  </div>

</div>

<!-- FOOTER -->
<footer>
  <p>Copyright © 2025 All rights reserved.</p>
  <div class="social">
    <i class="fab fa-facebook-f"></i>
    <i class="fab fa-twitter"></i>
    <i class="fab fa-instagram"></i>
    <i class="fa-brands fa-youtube"></i>
  </div>
</footer>



