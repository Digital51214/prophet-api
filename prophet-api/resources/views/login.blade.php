<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prophet AI | Sign In</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@700;900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #ffffff; }
        .font-logo { font-family: 'Orbitron', sans-serif; }
        .text-neon { color: #26ce61; }
        .bg-neon { background-color: #26ce61; }
        .input-field { border: 1px solid #e5e7eb; border-radius: 2rem; padding: 1rem 1.5rem; width: 100%; outline: none; transition: 0.3s; font-size: 0.9rem; color: #6b7280; }
        .input-field:focus { border-color: #26ce61; box-shadow: 0 0 10px rgba(38, 206, 97, 0.1); }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen">
    <div class="w-full max-w-md p-8 text-center">
        <div class="mb-10">
            <div class="flex justify-center mb-4">
                <img src="https://cdn-icons-png.flaticon.com/512/3652/3652191.png" alt="Logo" class="w-20">
            </div>
            <h1 class="font-logo text-2xl font-black tracking-widest italic leading-none">PROPHET</h1>
            <p class="font-logo text-[10px] tracking-[0.4em] text-neon font-bold uppercase mt-1">AI Scheduling</p>
        </div>

        <div class="text-left mb-8">
            <h2 class="text-3xl font-black text-slate-800 tracking-tight">Sign In</h2>
            <p class="text-slate-400 text-sm font-medium mt-1">Welcome Back! Enter Your Account Details</p>
        </div>

        <form onsubmit="handleLogin(event)" class="space-y-5 text-left">
            @csrf
            <div>
                <input type="email" id="email" placeholder="Email Address..." class="input-field" required>
            </div>
            <div class="relative">
                <input type="password" id="password" placeholder="Password..." class="input-field" required>
            </div>
            <button type="submit" class="w-full bg-neon text-white p-4 rounded-[2rem] font-black uppercase tracking-widest shadow-lg shadow-green-100 hover:scale-[1.02] transition-transform mt-4">
                Sign In
            </button>
        </form>

        <p class="mt-12 text-sm font-bold text-slate-400">
            Don't have an account? <a href="/signup" class="text-neon underline">Sign Up</a>
        </p>
    </div>

    

    <script>
        async function handleLogin(event) {
            event.preventDefault();
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;

            try {
                const response = await fetch('/api/signin', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({ email, password })
                });

                const data = await response.json();

                if (response.ok) {
                    localStorage.setItem('bearer_token', data.token);
                    window.location.href = '/dashboard'; 
                } else {
                    alert("wrong details: " + (data.message || "Login failed"));
                }
            } catch (error) {
                alert("Server connection failed!");
            }
        }

        window.onload = () => {
            const checkToken = localStorage.getItem('bearer_token');
            if (checkToken) {
                window.location.href = '/dashboard';
            }
        };
    </script>
</body>
</html>