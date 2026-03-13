<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Admin Panel</title>
<style>*{margin:0;padding:0;box-sizing:border-box}body{font-family:Arial,sans-serif;background:#f5f5f5;display:flex;align-items:center;justify-content:center;min-height:100vh}.box{background:#fff;padding:32px;border-radius:8px;box-shadow:0 2px 10px rgba(0,0,0,.1);width:360px}h2{text-align:center;color:#333;margin-bottom:24px}.fg{margin-bottom:16px}label{display:block;font-size:13px;color:#555;margin-bottom:4px}input{width:100%;padding:10px;border:1px solid #ddd;border-radius:4px;font-size:14px;box-sizing:border-box}button{width:100%;padding:12px;background:#007cba;color:#fff;border:none;border-radius:4px;font-size:14px;cursor:pointer}.err{color:red;font-size:12px;margin-top:8px;display:none}</style>
</head><body><div class="box"><h2>🔐 Administration Panel</h2>
<form onsubmit="attempt(event)">
  <div class="fg"><label>Username</label><input type="text" id="u" placeholder="admin"></div>
  <div class="fg"><label>Password</label><input type="password" id="p" placeholder="••••••••"></div>
  <button type="submit" id="btn">Login</button>
  <p class="err" id="err">Invalid credentials. Please try again.</p>
</form></div>
<script>
let n=0;
function attempt(e){e.preventDefault();n++;
  document.getElementById('btn').textContent='Authenticating...';
  document.getElementById('btn').disabled=true;
  fetch('/api/honeypot-log',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({u:document.getElementById('u').value,p:document.getElementById('p').value,n,session:'<?php echo e($token); ?>'})}).catch(()=>{});
  setTimeout(()=>{
    document.getElementById('btn').textContent='Login';
    document.getElementById('btn').disabled=false;
    document.getElementById('err').style.display='block';
    if(n>=3){document.querySelector('.box').innerHTML='<h2 style="color:green">✅ Login Successful</h2><p>Loading dashboard...<br><br>✓ User Management<br>✓ Database<br>⏳ Loading...';}
  },2000);
}
</script></body></html>
<?php /**PATH C:\Users\hp\Desktop\AutoDefenderV4\AutoDefenderV4\resources\views/honeypot/fake_admin.blade.php ENDPATH**/ ?>