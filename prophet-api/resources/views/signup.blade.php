<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prophet AI | Sign Up</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@700;900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #ffffff; }
        .font-logo { font-family: 'Orbitron', sans-serif; }
        .text-neon { color: #26ce61; }
        .bg-neon { background-color: #26ce61; }
        .input-field { 
            border: 1px solid #e5e7eb; 
            border-radius: 2rem; 
            padding: 0.8rem 1.5rem; 
            width: 100%; 
            outline: none; 
            transition: 0.3s;
            font-size: 0.85rem;
            color: #4b5563;
        }
        .input-field:focus { border-color: #26ce61; box-shadow: 0 0 8px rgba(38, 206, 97, 0.1); }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-4">

    <div class="w-full max-w-sm text-center">
        <div class="mb-6">
            <img src="https://cdn-icons-png.flaticon.com/512/3652/3652191.png" alt="Logo" class="w-16 mx-auto mb-2">
            <h1 class="font-logo text-xl font-black tracking-[0.2em] text-slate-700 italic leading-none">PROPHET</h1>
            <p class="font-logo text-[8px] tracking-[0.3em] text-neon font-bold uppercase mt-1">AI Scheduling</p>
        </div>

        <div class="text-left mb-6">
            <h2 class="text-2xl font-black text-slate-800 tracking-tight">Sign Up</h2>
            <p class="text-slate-400 text-xs font-medium">Enter Your Account Details!</p>
        </div>

        <form onsubmit="handleSignup(event)" class="space-y-3 text-left">
            @csrf
            <input type="text" id="username" placeholder="Username..." class="input-field" required>
            <input type="text" id="full_name" placeholder="Full Name.." class="input-field" required>
            <input type="email" id="email" placeholder="Email Address..." class="input-field" required>
            <input type="text" id="phone_number" placeholder="Phone Number.." class="input-field" required>
            <input type="text" id="home_address" placeholder="Home Address..." class="input-field" required>
            <input type="password" id="password" placeholder="Password...." class="input-field" required>
            <input type="password" id="confirm_password" placeholder="Confirm Password...." class="input-field" required>

            <div class="flex items-center gap-2 px-2 py-2">
                <input type="checkbox" id="terms" class="accent-neon" required>
                <label for="terms" class="text-[10px] text-slate-500 font-bold uppercase tracking-tighter">
                    I agree with all <span class="text-neon">Terms & Conditions</span> and <span class="text-neon">Privacy Policy</span>
                </label>
            </div>

            <button type="submit" class="w-full bg-neon text-white p-3.5 rounded-[2rem] font-black uppercase tracking-widest shadow-lg shadow-green-100 hover:scale-[1.01] transition-transform mt-2">
                Sign Up
            </button>
        </form>

        <p class="mt-6 text-[11px] font-bold text-slate-400 uppercase tracking-widest">
            Already have an account? <a href="/" class="text-neon underline">Sign In</a>
        </p>
    </div>

    
    <script>
        async function handleSignup(event) {
            event.preventDefault();
            
            const signupData = {
                username: document.getElementById('username').value,
                full_name: document.getElementById('full_name').value,
                email: document.getElementById('email').value,
                phone_number: document.getElementById('phone_number').value,
                home_address: document.getElementById('home_address').value,
                password: document.getElementById('password').value,
                password_confirmation: document.getElementById('confirm_password').value
            };

            if (signupData.password !== signupData.password_confirmation) {
                alert("Passwords do not match!");
                return;
            }

            try {
                const response = await fetch('/api/signup', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify(signupData)
                });

                const data = await response.json();

                if (response.ok) {
                    alert("Account Created Successfully!");
                    window.location.href = '/'; 
                } else {
                    alert("Signup Failed: " + (data.message || "Invalid Details"));
                    console.log(data.errors);
                }
            } catch (error) {
                alert("Server connection failed! Check if XAMPP and artisan are running.");
            }
        }
    </script>
</body>
</html>