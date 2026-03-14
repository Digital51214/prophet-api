<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prophet AI | Enterprise Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@700;900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f4f6f8; color: #334155; }
        .font-logo { font-family: 'Orbitron', sans-serif; }
        .bg-neon { background-color: #26ce61; }
        .text-neon { color: #26ce61; }
        .sidebar-link { transition: 0.2s ease; font-size: 0.85rem; letter-spacing: 0.025em; }
        .sidebar-link.active { background: rgba(255,255,255,0.15); border-right: 3px solid white; font-weight: 700; }
        .glass-card { background: white; border: 1px solid #e2e8f0; border-radius: 1.5rem; transition: 0.3s; }
        .glass-card:hover { border-color: #26ce61; box-shadow: 0 10px 25px -5px rgba(38, 206, 97, 0.1); }
        .tab-content { display: none; animation: fadeIn 0.3s ease-in; }
        .tab-content.active { display: block; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    </style>
</head>
<body class="overflow-hidden">

<div class="flex h-screen">
    <aside class="w-64 bg-neon text-white flex flex-col p-5 shadow-2xl z-50">
        <div class="flex items-center gap-3 mb-10 px-2 pt-2">
            <div class="bg-white p-1.5 rounded-xl shadow-sm">
                <svg class="w-6 h-6 text-neon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
            </div>
            <h1 class="font-logo text-lg font-black tracking-widest italic uppercase">PROPHET</h1>
        </div>
        <nav class="space-y-1.5 flex-1">
            <button onclick="showTab('dashboard')" id="btn-dashboard" class="sidebar-link active flex items-center gap-3 w-full p-3 rounded-xl hover:bg-white/10 uppercase">Dashboard</button>
            <button onclick="showTab('schedule')"  id="btn-schedule"  class="sidebar-link flex items-center gap-3 w-full p-3 rounded-xl hover:bg-white/10 uppercase">Schedule</button>
            <button onclick="showTab('pricebook')" id="btn-pricebook" class="sidebar-link flex items-center gap-3 w-full p-3 rounded-xl hover:bg-white/10 uppercase">Price Book</button>
            <button onclick="showTab('team')"      id="btn-team"      class="sidebar-link flex items-center gap-3 w-full p-3 rounded-xl hover:bg-white/10 uppercase">My Team</button>
        </nav>
        <div class="mt-auto border-t border-white/20 pt-5">
            <div class="flex items-center gap-3 mb-4 px-2">
                <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center font-bold text-[10px]">PD</div>
                <div>
                    <p class="text-[10px] font-black uppercase tracking-widest leading-none">Prophet Dashboard</p>
                    <p class="text-[9px] opacity-60">Admin</p>
                </div>
            </div>
            <button onclick="logout()" class="w-full bg-black/20 hover:bg-red-500 transition p-3 rounded-xl flex items-center justify-center gap-2 text-[10px] font-black uppercase tracking-widest">Logout</button>
        </div>
    </aside>
    <main class="flex-1 overflow-y-auto p-10">
        <div id="dashboard" class="tab-content active">
            <div class="flex justify-between items-center mb-10">
                <div>
                    <h2 class="text-2xl font-black text-slate-800 tracking-tight italic uppercase">Operations Overview</h2>
                    <p class="text-slate-400 text-[10px] font-bold uppercase tracking-widest mt-1">Real-time system telemetry</p>
                </div>
                <button onclick="openModal('appointmentModal')" class="bg-neon text-white px-6 py-3 rounded-xl font-black text-[10px] uppercase tracking-widest shadow-lg hover:scale-105 transition">New Appointment</button>
            </div>
            <div class="grid grid-cols-4 gap-4 mb-8">
                <div class="glass-card p-5"><p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Revenue</p><div class="flex items-end justify-between mt-2"><h3 class="text-xl font-black text-slate-800 leading-none italic">$12,450</h3><span class="text-[9px] font-bold text-neon">+12%</span></div></div>
                <div class="glass-card p-5"><p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Tasks</p><div class="flex items-end justify-between mt-2"><h3 class="text-xl font-black text-slate-800 leading-none italic">48</h3><span class="text-[9px] font-bold text-neon">Active</span></div></div>
                <div class="glass-card p-5"><p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Efficiency</p><div class="flex items-end justify-between mt-2"><h3 class="text-xl font-black text-slate-800 leading-none italic">94%</h3><span class="text-[9px] font-bold text-neon">Peak</span></div></div>
                <div class="glass-card p-5"><p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Tickets</p><div class="flex items-end justify-between mt-2"><h3 class="text-xl font-black text-slate-800 leading-none italic">03</h3><span class="text-[9px] font-bold text-neon">Open</span></div></div>
            </div>
            <div class="glass-card p-8 border-l-[6px] border-neon flex items-center justify-between">
                <div class="flex items-center gap-6">
                    <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center text-xl font-black text-slate-300 shadow-inner italic">JD</div>
                    <div>
                        <h4 id="upcoming-client" class="text-lg font-black text-slate-800 leading-none italic">Loading...</h4>
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-2 italic">No Location Assigned</p>
                    </div>
                </div>
                <div class="text-right">
                    <p id="upcoming-time" class="text-3xl font-black text-neon italic leading-none">--:--</p>
                    <p class="text-[9px] font-black text-slate-400 uppercase mt-2 italic tracking-widest">Upcoming Slot</p>
                </div>
            </div>
        </div>
        <div id="schedule" class="tab-content">
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-2xl font-black text-slate-800 tracking-tight italic uppercase">Service Schedule</h2>
                <input type="text" placeholder="Search appointments..." class="text-xs bg-white border border-slate-200 px-4 py-2 rounded-lg outline-none w-64 focus:border-neon">
            </div>
            <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden shadow-sm">
                <table class="w-full text-left">
                    <thead class="bg-slate-50 border-b border-slate-100">
                        <tr>
                            <th class="p-4 text-[9px] font-black text-slate-400 uppercase tracking-widest">Client</th>
                            <th class="p-4 text-[9px] font-black text-slate-400 uppercase tracking-widest">Time</th>
                            <th class="p-4 text-[9px] font-black text-slate-400 uppercase tracking-widest">Location</th>
                            <th class="p-4 text-[9px] font-black text-slate-400 uppercase tracking-widest text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody id="schedule-list" class="divide-y divide-slate-50 text-[11px] font-semibold text-slate-600"></tbody>
                </table>
            </div>
        </div>
        <div id="pricebook" class="tab-content">
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h2 class="text-2xl font-black text-slate-800 tracking-tight italic uppercase">Service Catalog</h2>
                    <p class="text-slate-400 text-[10px] font-bold uppercase tracking-widest mt-1 italic">Manage your service pricing</p>
                </div>
                <button onclick="openModal('priceBookModal')" class="bg-neon text-white px-6 py-3 rounded-xl font-black text-[10px] uppercase shadow-lg hover:scale-105 transition">Add Service</button>
            </div>
            <div id="price-book-grid" class="grid grid-cols-3 gap-6">
                <div class="col-span-3 text-center py-20 text-slate-400 font-bold uppercase italic">Loading services...</div>
            </div>
        </div>
        <div id="team" class="tab-content">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-black text-slate-800 italic uppercase">Workforce Management</h2>
                <div class="flex gap-3">
                    <button onclick="openCreateTeamModal()" class="border-2 border-neon text-neon px-5 py-2.5 rounded-xl font-black text-[10px] uppercase transition hover:shadow-lg" style="transition:all 0.2s ease" onmouseover="this.style.background='#26ce61';this.style.color='white'" onmouseout="this.style.background='transparent';this.style.color='#26ce61'">Create Team</button>
                    <button onclick="openModal('addStaffModal')" class="bg-neon text-white px-5 py-2.5 rounded-xl font-black text-[10px] uppercase shadow-lg hover:scale-105 transition">Add Staff</button>
                </div>
            </div>
            <div id="team-info-card" class="hidden mb-6">
                <div class="glass-card p-6 border-l-[6px] border-neon">
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                        <div>
                            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Team Name</p>
                            <h3 id="team-name-display" class="text-base font-black text-slate-800 italic mt-1">—</h3>
                        </div>
                        <div>
                            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Business Address</p>
                            <p id="team-address-display" class="text-sm font-bold text-slate-600 italic mt-1">—</p>
                        </div>
                        <div>
                            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Employee Count</p>
                            <p id="team-employees-display" class="text-sm font-bold text-slate-600 italic mt-1">—</p>
                        </div>
                        <div>
                            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Plan</p>
                            <span id="team-plan-display" class="text-[10px] font-black bg-slate-900 text-white px-3 py-1 rounded-lg uppercase mt-1 inline-block">—</span>
                        </div>
                    </div>
                    <div class="mt-5 pt-5 border-t border-slate-100 flex items-center justify-between">
                        <div>
                            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Team Join Code — Share with staff</p>
                            <div class="flex items-center gap-2">
                                <span id="team-code-display" class="text-2xl font-black text-neon italic tracking-widest bg-green-50 px-5 py-2 rounded-xl border border-neon/20">——</span>
                                <button onclick="copyTeamCode()" class="flex items-center gap-2 bg-slate-100 hover:bg-neon hover:text-white text-slate-600 px-3 py-2 rounded-lg transition text-[9px] font-black uppercase">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                    Copy Code
                                </button>
                            </div>
                        </div>
                        <div id="copy-success" class="hidden text-neon text-[10px] font-black uppercase">✓ Copied!</div>
                    </div>
                </div>
            </div>
            <div id="no-team-state" class="hidden mb-6">
                <div class="glass-card p-12 text-center border-dashed border-2 border-slate-200">
                    <div class="w-16 h-16 bg-slate-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <p class="font-black text-slate-500 uppercase italic tracking-widest text-sm">No Team Created Yet</p>
                    <p class="text-slate-400 text-xs mt-2">Click "Create Team" to get started</p>
                    <button onclick="openCreateTeamModal()" class="mt-5 bg-neon text-white px-6 py-3 rounded-xl font-black text-[10px] uppercase shadow-lg hover:scale-105 transition">Create Team Now</button>
                </div>
            </div>
            <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden shadow-sm">
                <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Team Members</p>
                    <span id="member-count" class="text-[9px] font-black bg-slate-100 text-slate-500 px-3 py-1 rounded-lg">0 Members</span>
                </div>
                <table class="w-full text-left">
                    <thead class="bg-slate-50 border-b border-slate-100">
                        <tr>
                            <th class="p-4 text-[9px] font-black text-slate-400 uppercase tracking-widest">Member Name</th>
                            <th class="p-4 text-[9px] font-black text-slate-400 uppercase tracking-widest">Email</th>
                            <th class="p-4 text-[9px] font-black text-slate-400 uppercase tracking-widest">Joined On</th>
                            <th class="p-4 text-[9px] font-black text-slate-400 uppercase tracking-widest text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody id="team-list" class="divide-y divide-slate-50 text-[11px] font-semibold text-slate-600"></tbody>
                </table>
            </div>
        </div>

    </main>
</div>

<div id="appointmentModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-[100] backdrop-blur-sm">
    <div class="bg-white w-full max-w-md p-8 rounded-[2rem] shadow-2xl relative">
        <button onclick="closeModal('appointmentModal')" class="absolute right-6 top-6 text-slate-400 hover:text-red-500">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
        <h2 class="text-xl font-black text-slate-800 uppercase italic mb-6">Schedule Service</h2>
        <form id="appointmentForm" onsubmit="saveAppointment(event)" class="space-y-4">
            <input type="text"  id="client_name"       placeholder="Client Name..."      class="w-full border border-slate-200 p-4 rounded-2xl outline-none focus:border-neon text-sm" required>
            <div class="grid grid-cols-2 gap-4">
                <input type="time" id="appointment_time" class="w-full border border-slate-200 p-4 rounded-2xl outline-none focus:border-neon text-sm" required>
                <input type="date" id="appointment_date" class="w-full border border-slate-200 p-4 rounded-2xl outline-none focus:border-neon text-sm" required>
            </div>
            <input type="text"  id="phone_number"       placeholder="Phone Number..."    class="w-full border border-slate-200 p-4 rounded-2xl outline-none focus:border-neon text-sm" required>
            <input type="text"  id="location"           placeholder="Service Location..." class="w-full border border-slate-200 p-4 rounded-2xl outline-none focus:border-neon text-sm" required>
            <button type="submit" class="w-full bg-neon text-white p-4 rounded-2xl font-black uppercase tracking-widest shadow-lg hover:scale-[1.02] transition">Confirm Appointment</button>
        </form>
    </div>
</div>
<div id="priceBookModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-[110] backdrop-blur-sm">
    <div class="bg-white w-full max-w-md p-8 rounded-[2rem] shadow-2xl relative">
        <button onclick="closeModal('priceBookModal')" class="absolute right-6 top-6 text-slate-400 hover:text-red-500">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
        <h2 class="text-xl font-black text-slate-800 uppercase italic mb-6">Add New Service</h2>
        <form id="priceBookForm" onsubmit="savePriceItem(event)" class="space-y-4">
            <input type="text"   id="service_name"     placeholder="Service Name (e.g. AC Repair)" class="w-full border border-slate-200 p-4 rounded-2xl outline-none focus:border-neon text-sm" required>
            <input type="text"   id="service_category" placeholder="Category (e.g. Maintenance)"   class="w-full border border-slate-200 p-4 rounded-2xl outline-none focus:border-neon text-sm" required>
            <input type="number" id="service_price"    placeholder="Price ($)"                     class="w-full border border-slate-200 p-4 rounded-2xl outline-none focus:border-neon text-sm" required>
            <button type="submit" class="w-full bg-neon text-white p-4 rounded-2xl font-black uppercase tracking-widest shadow-lg hover:scale-[1.02] transition">Add to Price Book</button>
        </form>
    </div>
</div>
<div id="addStaffModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-[120] backdrop-blur-sm">
    <div class="bg-white w-full max-w-md p-8 rounded-[2rem] shadow-2xl relative">
        <button onclick="closeModal('addStaffModal')" class="absolute right-6 top-6 text-slate-400 hover:text-red-500">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
        <h2 class="text-xl font-black text-slate-800 uppercase italic mb-1">Add Staff Member</h2>
        <p class="text-[10px] text-slate-400 uppercase font-bold tracking-widest mb-6">Staff joins using the team code below</p>
                <div class="bg-green-50 border border-neon/20 rounded-2xl p-4 mb-5">
            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-2">Your Team Join Code</p>
            <div class="flex items-center justify-between">
                <span id="modal-team-code" class="text-2xl font-black text-neon italic tracking-widest">—</span>
                <button onclick="copyTeamCode()" class="text-[9px] font-black uppercase bg-white border border-neon/30 text-neon px-3 py-1.5 rounded-lg hover:bg-neon hover:text-white transition">Copy</button>
            </div>
            <p class="text-[9px] text-slate-400 mt-1">Share this code with your staff member</p>
        </div>

        <div class="border-t border-slate-100 pt-5">
            <p class="text-[9px] font-black text-slate-500 uppercase tracking-widest mb-3">Or enter staff code to add them:</p>
            <form id="addStaffForm" onsubmit="saveStaffMember(event)" class="space-y-4">
                <div>
                    <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest block mb-1">Team Code</label>
                    <input type="text" id="staff_team_code" placeholder="Enter team code (e.g. BBA49F)" class="w-full border border-slate-200 p-4 rounded-2xl outline-none focus:border-neon text-sm tracking-widest uppercase font-bold" required>
                </div>
                <button type="submit" class="w-full bg-neon text-white p-4 rounded-2xl font-black uppercase tracking-widest shadow-lg hover:scale-[1.02] transition">Add to Team</button>
            </form>
        </div>
    </div>
</div>
<div id="createTeamModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-[130] backdrop-blur-sm">
    <div class="bg-white w-full max-w-md p-8 rounded-[2rem] shadow-2xl relative">
        <button onclick="closeModal('createTeamModal')" class="absolute right-6 top-6 text-slate-400 hover:text-red-500">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
        <h2 id="teamModalTitle" class="text-xl font-black text-slate-800 uppercase italic mb-6">Create New Team</h2>
        <form id="createTeamForm" onsubmit="saveTeam(event)" class="space-y-4">
            <input type="hidden" id="team_mode" value="create">
            <div>
                <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest block mb-1">Team Name *</label>
                <input type="text" id="new_team_name" placeholder="e.g. Sumera Services" class="w-full border border-slate-200 p-4 rounded-2xl outline-none focus:border-neon text-sm" required>
            </div>
            <div>
                <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest block mb-1">Business Address</label>
                <input type="text" id="business_address" placeholder="e.g. Lahore, Pakistan" class="w-full border border-slate-200 p-4 rounded-2xl outline-none focus:border-neon text-sm">
            </div>
            <div>
                <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest block mb-1">Employee Count</label>
                <input type="number" id="employee_count" placeholder="e.g. 10" class="w-full border border-slate-200 p-4 rounded-2xl outline-none focus:border-neon text-sm">
            </div>
            <div>
                <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest block mb-1">Plan Type</label>
                <select id="plan_type" class="w-full border border-slate-200 p-4 rounded-2xl outline-none bg-white focus:border-neon text-sm">
                    <option value="Standard Plan">Standard Plan</option>
                    <option value="Premium Plan">Premium Plan</option>
                </select>
            </div>
            <button type="submit" id="teamSubmitBtn" class="w-full bg-neon text-white p-4 rounded-2xl font-black uppercase tracking-widest shadow-lg hover:scale-[1.02] transition">Create Team</button>
        </form>
    </div>
</div>
<script>
const token = localStorage.getItem('bearer_token');
const apiHeaders = {
    'Authorization': `Bearer ${token}`,
    'Accept':        'application/json',
    'Content-Type':  'application/json'
};

window.onload = () => {
    if (!token) { window.location.href = '/'; return; }
    loadUpcoming();
    loadPriceBook();
    loadSchedule();
    loadTeam();
};

async function showTab(tabId) {
    document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
    document.getElementById(tabId)?.classList.add('active');
    document.querySelectorAll('.sidebar-link').forEach(el => el.classList.remove('active'));
    document.getElementById('btn-' + tabId)?.classList.add('active');
    if (tabId === 'pricebook') await loadPriceBook();
    if (tabId === 'schedule')  await loadSchedule();
    if (tabId === 'team')      await loadTeam();
}

function openModal(id) {
    const m = document.getElementById(id);
    if (m) { m.classList.remove('hidden'); m.classList.add('flex'); }
}
function closeModal(id) {
    const m = document.getElementById(id);
    if (m) { m.classList.add('hidden'); m.classList.remove('flex'); }
}
async function saveAppointment(event) {
    event.preventDefault();
    const payload = {
        client_name:      document.getElementById('client_name').value,
        appointment_time: document.getElementById('appointment_time').value,
        appointment_date: document.getElementById('appointment_date').value,
        phone_number:     document.getElementById('phone_number').value,
        location:         document.getElementById('location').value,
    };
    try {
        const res    = await fetch('/api/store-appointment', { method:'POST', headers: apiHeaders, body: JSON.stringify(payload) });
        const result = await res.json();
        if (result.success) {
            alert("Appointment Scheduled!");
            closeModal('appointmentModal');
            document.getElementById('appointmentForm').reset();
            await loadSchedule();
        } else {
            alert("Error: " + (result.message || "Could not save"));
        }
    } catch (e) { alert("Connection Error"); }
}

async function loadSchedule() {
    const list = document.getElementById('schedule-list');
    if (!list) return;
    try {
        const res    = await fetch('/api/appointments/schedule', { headers: apiHeaders });
        const result = await res.json();
        if (result.success && result.data?.length > 0) {
            list.innerHTML = result.data.map(app => `
                <tr class="hover:bg-slate-50 transition">
                    <td class="p-4 font-bold italic text-slate-900">${app.client_name}</td>
                    <td class="p-4 italic text-slate-500">${app.appointment_time}</td>
                    <td class="p-4 italic text-slate-500">${app.location}</td>
                    <td class="p-4 text-right"><span class="px-2 py-1 bg-green-50 text-neon rounded-md text-[9px] font-black uppercase">${app.status}</span></td>
                </tr>`).join('');
        } else {
            list.innerHTML = '<tr><td colspan="4" class="p-10 text-center text-slate-400 italic">No appointments scheduled</td></tr>';
        }
    } catch (e) { console.error(e); }
}

async function loadUpcoming() {
    try {
        const res    = await fetch('/api/dashboard/upcoming', { headers: apiHeaders });
        const result = await res.json();
        if (result.success && result.data) {
            document.getElementById('upcoming-client').innerText = result.data.client_name;
            document.getElementById('upcoming-time').innerText   = result.data.appointment_time;
        } else {
            document.getElementById('upcoming-client').innerText = "No Upcoming Appointment";
        }
    } catch (e) { console.error(e); }
}

async function savePriceItem(event) {
    event.preventDefault();
    const payload = {
        name:     document.getElementById('service_name').value,
        category: document.getElementById('service_category').value,
        price:    document.getElementById('service_price').value,
    };
    try {
        const res    = await fetch('/api/price-book/add', { method:'POST', headers: apiHeaders, body: JSON.stringify(payload) });
        const result = await res.json();
        if (result.success) {
            alert("Service added successfully!");
            closeModal('priceBookModal');
            document.getElementById('priceBookForm').reset();
            await loadPriceBook();
        } else {
            alert("Error: " + (result.message || "Could not add service"));
        }
    } catch (e) { alert("Connection Error"); }
}

async function loadPriceBook() {
    const grid = document.getElementById('price-book-grid');
    if (!grid) return;
    grid.innerHTML = '<div class="col-span-3 text-center py-20 text-slate-400 font-bold uppercase italic">Loading...</div>';
    try {
        const res    = await fetch('/api/price-book', { headers: apiHeaders });
        const result = await res.json();

        const services = (result.success && Array.isArray(result.data)) ? result.data : [];

        if (services.length === 0) {
            grid.innerHTML = '<div class="col-span-3 text-center py-20 text-slate-400 font-bold uppercase italic">No Services in Catalog</div>';
            return;
        }

        grid.innerHTML = services.map(item => `
            <div class="glass-card p-6 flex flex-col justify-between h-44">
                <div>
                    <span class="text-[8px] bg-slate-900 text-white px-2 py-0.5 rounded font-black uppercase">
                        ${item.category || 'General'}
                    </span>
                    <h4 class="text-sm font-black text-slate-800 mt-2 italic">
                        ${item.service_name || item.name || 'Untitled Service'}
                    </h4>
                </div>
                <div class="flex justify-between items-end border-t border-slate-50 pt-4 mt-auto">
                    <span class="text-lg font-black text-neon italic">$${parseFloat(item.price || 0).toFixed(2)}</span>
                    <button onclick="deletePriceItem(${item.id})" class="text-red-400 hover:text-red-600 font-black uppercase text-[9px]">Remove</button>
                </div>
            </div>`).join('');
    } catch (e) {
        grid.innerHTML = '<div class="col-span-3 text-center py-20 text-red-400 font-bold uppercase italic">Failed to load</div>';
    }
}

async function deletePriceItem(id) {
    if (!confirm("Remove this service?")) return;
    try {
        await fetch(`/api/price-book/delete/${id}`, { method:'DELETE', headers: apiHeaders });
        await loadPriceBook();
    } catch (e) { console.error(e); }
}

async function loadTeam() {
    const list = document.getElementById('team-list');
    if (!list) return;
    list.innerHTML = '<tr><td colspan="3" class="p-10 text-center text-slate-400 italic">Loading...</td></tr>';

    try {
        const teamRes    = await fetch('/api/teams/my-team', { headers: apiHeaders });
        const teamResult = await teamRes.json();

        if (!teamResult.success) {
            document.getElementById('team-info-card').classList.add('hidden');
            document.getElementById('no-team-state').classList.remove('hidden');
            document.getElementById('member-count').innerText = '0 Members';
            list.innerHTML = '<tr><td colspan="3" class="p-10 text-center text-slate-400 italic">No team found — Click "Create Team" to get started</td></tr>';
            return;
        }

        document.getElementById('no-team-state').classList.add('hidden');
        document.getElementById('team-info-card').classList.remove('hidden');

        const td = teamResult.data;
        window._currentTeamData = td; 
        document.getElementById('team-name-display').innerText     = td.team_name     || '—';
        document.getElementById('team-address-display').innerText  = td.business_address || 'Not set';
        document.getElementById('team-employees-display').innerText = td.employee_count  ? td.employee_count + ' employees' : 'Not set';
        document.getElementById('team-plan-display').innerText     = td.plan           || 'Standard Plan';
        document.getElementById('team-code-display').innerText     = td.team_code      || '—';
        document.getElementById('modal-team-code').innerText       = td.team_code      || '—';
        window._teamCode = td.team_code;
        const memRes    = await fetch('/api/teams/members', { headers: apiHeaders });
        const memResult = await memRes.json();
        const members   = (memResult.success && Array.isArray(memResult.members)) ? memResult.members : [];

        document.getElementById('member-count').innerText = members.length + ' Member' + (members.length !== 1 ? 's' : '');

        if (members.length === 0) {
            list.innerHTML = '<tr><td colspan="4" class="p-10 text-center text-slate-400 italic">No staff members yet — Share the team code to add members</td></tr>';
            return;
        }

        list.innerHTML = members.map(m => {
            const joinDate = m.joined_at ? new Date(m.joined_at).toLocaleDateString('en-GB', {day:'2-digit', month:'short', year:'numeric'}) : '—';
            return `
            <tr class="hover:bg-slate-50 transition">
                <td class="p-4">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-neon/10 rounded-xl flex items-center justify-center font-black text-neon text-sm">
                            ${m.full_name ? m.full_name.charAt(0).toUpperCase() : '?'}
                        </div>
                        <span class="font-bold text-slate-800">${m.full_name || 'Team Member'}</span>
                    </div>
                </td>
                <td class="p-4 text-slate-500">${m.email || '—'}</td>
                <td class="p-4">
                    <span class="text-[10px] font-bold text-slate-400 bg-slate-50 px-2 py-1 rounded-lg">${joinDate}</span>
                </td>
                <td class="p-4 text-right">
                    <button onclick="removeMember(${m.id})" class="text-red-400 hover:text-red-600 font-black uppercase text-[9px] px-3 py-1.5 rounded-lg hover:bg-red-50 transition">Remove</button>
                </td>
            </tr>`;
        }).join('');

    } catch (e) {
        console.error('loadTeam error:', e);
        document.getElementById('no-team-state').classList.remove('hidden');
        list.innerHTML = '<tr><td colspan="3" class="p-10 text-center text-red-400 uppercase italic">Failed to load team data</td></tr>';
    }
}

function copyTeamCode() {
    const code = window._teamCode || document.getElementById('team-code-display').innerText;
    if (code && code !== '—' && code !== '——') {
        navigator.clipboard.writeText(code).then(() => {
            const el = document.getElementById('copy-success');
            if (el) { el.classList.remove('hidden'); setTimeout(() => el.classList.add('hidden'), 2000); }
        });
    }
}

async function saveStaffMember(event) {
    event.preventDefault();
    const code = document.getElementById('staff_team_code').value.trim().toUpperCase();
    try {
        const res    = await fetch('/api/teams/join', { method:'POST', headers: apiHeaders, body: JSON.stringify({ team_code: code }) });
        const result = await res.json();
        if (result.success) {
            alert('Staff member successfully added to team!');
            closeModal('addStaffModal');
            document.getElementById('addStaffForm').reset();
            await loadTeam();
        } else {
            alert('Error: ' + (result.message || 'Invalid team code'));
        }
    } catch (e) { alert('Connection Error'); }
}

async function removeMember(id) {
    if (!confirm('Remove this member from the team?')) return;
    try {
        await fetch(`/api/teams/remove-member/${id}`, { method:'DELETE', headers: apiHeaders });
        await loadTeam();
    } catch (e) { console.error(e); }
}

function openCreateTeamModal() {
    const mode = window._currentTeamData ? 'update' : 'create';
    document.getElementById('team_mode').value = mode;
    document.getElementById('teamModalTitle').innerText = mode === 'update' ? 'Update Team Info' : 'Create New Team';
    document.getElementById('teamSubmitBtn').innerText  = mode === 'update' ? 'Update Team' : 'Create Team';

    if (mode === 'update' && window._currentTeamData) {
        const td = window._currentTeamData;
        document.getElementById('new_team_name').value     = td.team_name        || '';
        document.getElementById('business_address').value  = td.business_address || '';
        document.getElementById('employee_count').value    = td.employee_count   || '';
        const planSelect = document.getElementById('plan_type');
        for (let opt of planSelect.options) {
            if (opt.value === td.plan) { opt.selected = true; break; }
        }
    } else {
        document.getElementById('createTeamForm').reset();
    }
    openModal('createTeamModal');
}

async function saveTeam(event) {
    event.preventDefault();
    const mode    = document.getElementById('team_mode').value;
    const payload = {
        team_name:        document.getElementById('new_team_name').value,
        business_address: document.getElementById('business_address').value,
        employee_count:   document.getElementById('employee_count').value,
        plan_type:        document.getElementById('plan_type').value
    };

    try {
        let res, result;

        if (mode === 'update') {
            res    = await fetch('/api/teams/update', { method:'POST', headers: apiHeaders, body: JSON.stringify(payload) });
            result = await res.json();
            if (result.success) {
                closeModal('createTeamModal');
                await loadTeam();
            } else {
                alert('Error: ' + (result.message || 'Could not update team'));
            }
        } else {
            res    = await fetch('/api/teams/create', { method:'POST', headers: apiHeaders, body: JSON.stringify(payload) });
            result = await res.json();
            if (result.success) {
                const code = result.team?.team_code || '';
                alert('Team created!\n\nYour Team Code: ' + code + '\n\nShare this with staff to join.');
                closeModal('createTeamModal');
                document.getElementById('createTeamForm').reset();
                await loadTeam();
            } else {
                alert('Error: ' + (result.message || 'Could not create team'));
            }
        }
    } catch (e) { alert('Connection Error'); }
}

function logout() {
    localStorage.removeItem('bearer_token');
    window.location.href = '/';
}
</script>

</body>
</html>