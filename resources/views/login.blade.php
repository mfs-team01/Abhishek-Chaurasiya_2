<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Login</title>

    <!-- SweetAlert2 (for stylish success/error) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@sweetalert2/theme-dark@5/dark.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root { --pri1:#6a11cb; --pri2:#2575fc; }
        * { box-sizing: border-box; }
        body{
            margin:0;
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            font-family: "Poppins", system-ui, -apple-system, Arial, sans-serif;
            background: linear-gradient(130deg,var(--pri1),var(--pri2));
            padding: 24px;
        }
        .card{
            width: 100%;
            max-width: 360px;
            background: rgba(255,255,255,0.12);
            border: 1px solid rgba(255,255,255,0.18);
            backdrop-filter: blur(10px);
            border-radius: 18px;
            padding: 28px 24px;
            color:#fff;
            box-shadow: 0 20px 45px rgba(0,0,0,0.25);
            animation: pop 0.6s ease;
        }
        @keyframes pop{
            from{ transform: translateY(18px) scale(.98); opacity:0; }
            to{ transform: translateY(0) scale(1); opacity:1; }
        }
        h2{
            margin: 0 0 20px;
            font-size: 24px;
            font-weight: 700;
            letter-spacing: .3px;
        }
        .field{
            margin-bottom:16px;
        }
        .label{
            display:block;
            margin-bottom:8px;
            font-size:13px;
            opacity:.9;
        }
        .input{
            width:100%;
            padding:12px 14px;
            border-radius:12px;
            border:2px solid rgba(255,255,255,0.35);
            background: rgba(255,255,255,0.15);
            color:#fff;
            outline:none;
            font-size:14px;
            transition:.25s;
        }
        .input::placeholder{ color: rgba(255,255,255,0.7); }
        .input:focus{
            border-color:#fff;
            box-shadow: 0 0 0 6px rgba(255,255,255,0.12);
            transform: scale(1.02);
        }
        .btn{
            width:100%;
            border:none;
            padding:12px 16px;
            border-radius:12px;
            font-weight:700;
            color:#fff;
            background: linear-gradient(135deg,var(--pri2),var(--pri1));
            cursor:pointer;
            position:relative;
            overflow:hidden;
            transition: transform .2s ease, filter .2s ease;
        }
        .btn:hover{ transform: translateY(-2px); filter: brightness(1.05); }
        .btn:active{ transform: translateY(0); }
        .btn:active::after{
            content:"";
            position:absolute; left:50%; top:50%;
            width:300%; height:300%;
            background: rgba(255,255,255,0.35);
            border-radius:50%;
            transform: translate(-50%,-50%) scale(0);
            animation: ripple .6s linear forwards;
        }
        @keyframes ripple{ to{ transform: translate(-50%,-50%) scale(1); opacity:0; } }

        /* Inline alert (fallback if not using SweetAlert) */
        .inline-msg{
            display:none;
            margin-bottom:14px;
            padding:10px 12px;
            border-radius:10px;
            font-size:14px;
            font-weight:600;
            animation: pop .4s ease;
        }
        .inline-msg.success{ display:block; background:#2ecc71; color:#fff; }
        .inline-msg.error{ display:block; background:#e74c3c; color:#fff; }

        /* Small helper link row */
        .row{
            display:flex; justify-content:space-between; align-items:center; margin-top:10px; font-size:12px; opacity:.9;
        }
        .row a{ color:#fff; text-decoration:underline; }
    </style>
</head>
<body>

    <!-- Inline flash fallback (optional) -->
    

    <div class="card">
        <h2>Welcome back 👋</h2>
        @if(session('success'))
        <div class="inline-msg success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="inline-msg error">{{ session('error') }}</div>
    @endif

        <form action="{{route('login')}}" method="post" id="loginForm">
            @csrf
            <div class="field">
                <label class="label" for="email">Email</label>
                <input class="input" id="email" type="email" name="email" placeholder="you@example.com" required>
            </div>

            <div class="field">
                <label class="label" for="password">Password</label>
                <input class="input" id="password" type="password" name="password" placeholder="••••••••" required>
            </div>

            <button class="btn" type="submit">Login</button>

            <div class="row">
                <span>Forgot password?</span>
                <a href="">Reset</a>
            </div>
        </form>
    </div>

    <!-- SweetAlert flash (Laravel session) -->
    @if(session('success'))
    <script>
        Swal.fire({ icon:'success', title:'Success', text:`{{ session('success') }}`, timer:1800, showConfirmButton:false });
    </script>
    @endif

    @if(session('error'))
    <script>
        Swal.fire({ icon:'error', title:'Oops!', text:`{{ session('error') }}` });
    </script>
    @endif

    <!-- Client-side tiny UX niceties (optional) -->
    <script>
        // Auto-hide inline messages after 3s (if visible)
        setTimeout(() => {
            document.querySelectorAll('.inline-msg').forEach(el=>{
                el.style.transition='0.4s';
                el.style.opacity='0';
                el.style.transform='translateY(-6px)';
            });
        }, 3000);

        // (Optional) Prevent double submit
        document.getElementById('loginForm').addEventListener('submit', function(){
            const btn = this.querySelector('.btn');
            btn.disabled = true;
            btn.style.opacity = .8;
            btn.textContent = 'Signing in...';
        });
    </script>
</body>
</html>
