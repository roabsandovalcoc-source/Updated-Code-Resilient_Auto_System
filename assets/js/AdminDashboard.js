function AdminDashboard() {
    // 1. Setup State
    const [view, setView] = React.useState('dashboard');
    const [isLoggedIn, setIsLoggedIn] = React.useState(false);
    
    // Database Data Containers
    const [employees, setEmployees] = React.useState([]); 
    const [bookings, setBookings] = React.useState([]);
    const [attendanceRecords, setAttendanceRecords] = React.useState([]);
    
    // UI Helpers
    const [selectedDate, setSelectedDate] = React.useState(new Date().toISOString().split('T')[0]);
    const [saleInputs, setSaleInputs] = React.useState({}); 

    // 2. Fetch Data Functions
    const loadSystemData = async () => {
        try {
            const res = await fetch('api/get_dashboard_data.php');
            const data = await res.json();
            
            if (data.status === 'success') {
                // Ensure numeric values are actually numbers for calculation
                setEmployees(data.employees.map(e => ({
                    ...e,
                    id: parseInt(e.id),
                    sales: parseFloat(e.sales),
                    quota: parseFloat(e.quota),
                    dailyRate: parseFloat(e.daily_rate),
                    commissionRate: parseFloat(e.commission_rate)
                })));
                setBookings(data.bookings);
            }
        } catch (err) {
            console.error("Dashboard Data Error:", err);
        }
    };

    const fetchAttendance = async () => {
        try {
            const res = await fetch(`api/get_attendance.php?date=${selectedDate}`);
            const data = await res.json();
            setAttendanceRecords(data);
        } catch (err) {
            console.error("Attendance Error:", err);
        }
    };

    // Auto-load on Login
    React.useEffect(() => {
        if (isLoggedIn) {
            loadSystemData();
            fetchAttendance();
        }
    }, [isLoggedIn, selectedDate]);

    // 3. Button Handlers (Actions)
    
    // Add Sale (Performance)
    const handleAddSale = async (empId) => {
        const amount = saleInputs[empId];
        if (!amount) return;
        
        await fetch('api/update_sale.php', {
            method: 'POST',
            body: JSON.stringify({ id: empId, amount: amount })
        });
        setSaleInputs({ ...saleInputs, [empId]: '' });
        loadSystemData(); // Refresh to see new totals
    };

    // Complete Booking (History)
    const updateBooking = async (id, status) => {
        await fetch('api/update_booking_status.php', {
            method: 'POST',
            body: JSON.stringify({ id, status })
        });
        loadSystemData();
    };

    // Toggle Attendance (Attendance)
    const toggleAttendance = async (record) => {
        const newStatus = record.status === 'Present' ? 'Absent' : 'Present';
        const timeIn = newStatus === 'Present' ? new Date().toLocaleTimeString([], {hour:'2-digit', minute:'2-digit'}) : '--';
        
        await fetch('api/save_attendance.php', {
            method: 'POST',
            body: JSON.stringify({
                empId: record.empId,
                date: selectedDate,
                status: newStatus,
                checkIn: timeIn,
                checkOut: '--',
                hours: newStatus === 'Present' ? 8 : 0
            })
        });
        fetchAttendance(); // Refresh table
    };

    // 4. Render Login Screen
    if (!isLoggedIn) {
        return (
            <div className="min-h-screen flex items-center justify-center bg-slate-900">
                <div className="bg-slate-800 p-8 rounded-xl border border-slate-700 w-96">
                    <h2 className="text-white text-center text-xl font-bold mb-6">ADMIN ACCESS</h2>
                    <input type="password" placeholder="Enter Password (admin123)" className="w-full p-3 bg-slate-900 text-white border border-slate-600 rounded mb-4 text-center" onChange={(e) => { if(e.target.value === 'admin123') setIsLoggedIn(true) }} />
                </div>
            </div>
        );
    }

    // 5. Render Main Dashboard
    return (
        <div className="flex h-screen bg-[#0B1120] text-slate-300 font-sans">
            {/* Sidebar */}
            <aside className="w-64 bg-slate-900 border-r border-slate-800 p-4 flex flex-col">
                <h1 className="text-white font-bold text-xl mb-8 tracking-widest px-4">RESILIENT<span className="text-cyan-500">.SYS</span></h1>
                <nav className="space-y-2 flex-1">
                    {['dashboard', 'history', 'attendance', 'performance', 'payroll'].map(tab => (
                        <button key={tab} onClick={() => setView(tab)} className={`w-full text-left px-4 py-3 rounded uppercase text-xs font-bold tracking-wider ${view === tab ? 'bg-cyan-500/10 text-cyan-400 border border-cyan-500/50' : 'hover:bg-slate-800'}`}>
                            {tab}
                        </button>
                    ))}
                </nav>
            </aside>

            {/* Main Content */}
            <main className="flex-1 overflow-y-auto p-8">
                <div className="flex justify-between items-center mb-8">
                    <h2 className="text-2xl text-white font-bold uppercase">{view}</h2>
                    <button onClick={() => { loadSystemData(); fetchAttendance(); }} className="text-xs bg-slate-800 hover:bg-slate-700 px-3 py-2 rounded text-cyan-400 border border-slate-600">SYNC DATA</button>
                </div>

                {view === 'dashboard' && (
                    <div className="grid grid-cols-3 gap-6">
                        <div className="bg-slate-800/50 p-6 rounded-xl border border-white/5">
                            <p className="text-xs uppercase text-slate-500">Total Revenue</p>
                            <h3 className="text-3xl font-bold text-white mt-2">₱{employees.reduce((a,b)=>a+b.sales,0).toLocaleString()}</h3>
                        </div>
                        <div className="bg-slate-800/50 p-6 rounded-xl border border-white/5">
                            <p className="text-xs uppercase text-slate-500">Bookings</p>
                            <h3 className="text-3xl font-bold text-cyan-400 mt-2">{bookings.length}</h3>
                        </div>
                        <div className="bg-slate-800/50 p-6 rounded-xl border border-white/5">
                            <p className="text-xs uppercase text-slate-500">Active Staff</p>
                            <h3 className="text-3xl font-bold text-green-400 mt-2">{attendanceRecords.filter(r => r.status === 'Present').length}</h3>
                        </div>
                    </div>
                )}

                {view === 'history' && (
                    <div className="bg-slate-800/30 rounded-xl overflow-hidden border border-slate-700">
                        <table className="w-full text-sm text-left">
                            <thead className="bg-slate-900 text-slate-400 uppercase text-xs">
                                <tr><th className="p-4">Client</th><th className="p-4">Service</th><th className="p-4">Details</th><th className="p-4">Status</th><th className="p-4 text-right">Action</th></tr>
                            </thead>
                            <tbody className="divide-y divide-slate-700">
                                {bookings.map(b => (
                                    <tr key={b.id}>
                                        <td className="p-4 text-white font-bold">{b.client_name}<div className="text-xs text-slate-500">{b.phone}</div></td>
                                        <td className="p-4">{b.service_type}</td>
                                        <td className="p-4 text-xs text-slate-400 font-mono">{b.details || '-'}</td>
                                        <td className="p-4"><span className={`px-2 py-1 rounded text-xs font-bold ${b.status === 'Completed' ? 'text-green-400 bg-green-900/30' : 'text-yellow-400 bg-yellow-900/30'}`}>{b.status}</span></td>
                                        <td className="p-4 text-right">
                                            {b.status !== 'Completed' && <button onClick={() => updateBooking(b.id, 'Completed')} className="text-xs bg-green-600 text-white px-3 py-1 rounded hover:bg-green-500">COMPLETE</button>}
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                )}

                {view === 'attendance' && (
                    <div className="bg-slate-800/30 rounded-xl overflow-hidden border border-slate-700">
                        <div className="p-4 bg-slate-900/50 border-b border-slate-700">
                            <input type="date" value={selectedDate} onChange={(e) => setSelectedDate(e.target.value)} className="bg-slate-950 text-white p-2 rounded text-xs border border-slate-600" />
                        </div>
                        <table className="w-full text-sm text-left">
                            <thead className="bg-slate-900 text-slate-400 uppercase text-xs">
                                <tr><th className="p-4">ID</th><th className="p-4">Name</th><th className="p-4">Time In</th><th className="p-4">Status</th><th className="p-4 text-right">Toggle</th></tr>
                            </thead>
                            <tbody className="divide-y divide-slate-700">
                                {attendanceRecords.map(r => (
                                    <tr key={r.empId}>
                                        <td className="p-4 font-mono text-cyan-500">#{r.empId}</td>
                                        <td className="p-4 text-white font-bold">{r.empName}</td>
                                        <td className="p-4 font-mono">{r.checkIn}</td>
                                        <td className="p-4"><span className={`px-2 py-1 rounded text-xs font-bold ${r.status === 'Present' ? 'text-green-400 bg-green-900/30' : 'text-red-400 bg-red-900/30'}`}>{r.status}</span></td>
                                        <td className="p-4 text-right">
                                            <button onClick={() => toggleAttendance(r)} className="text-xs border border-slate-500 text-slate-300 px-3 py-1 rounded hover:bg-cyan-600 hover:text-white hover:border-cyan-600">TOGGLE</button>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                )}

                {view === 'performance' && (
                    <div className="grid grid-cols-2 gap-6">
                        {employees.map(e => (
                            <div key={e.id} className="bg-slate-800/50 p-6 rounded-xl border border-white/5">
                                <div className="flex justify-between mb-4">
                                    <h3 className="text-white font-bold">{e.name}</h3>
                                    <span className="text-cyan-400 font-bold font-mono">₱{e.sales.toLocaleString()}</span>
                                </div>
                                <div className="w-full bg-slate-900 h-2 rounded-full mb-4 overflow-hidden">
                                    <div className="bg-cyan-500 h-full transition-all" style={{width: `${Math.min((e.sales/e.quota)*100, 100)}%`}}></div>
                                </div>
                                <div className="flex gap-2">
                                    <input type="number" placeholder="Add Sale Amount" className="flex-1 bg-slate-900 text-white p-2 text-xs rounded border border-slate-600" onChange={(ev) => setSaleInputs({...saleInputs, [e.id]: ev.target.value})} value={saleInputs[e.id] || ''} />
                                    <button onClick={() => handleAddSale(e.id)} className="bg-cyan-600 text-white px-4 py-2 rounded text-xs font-bold">+</button>
                                </div>
                            </div>
                        ))}
                    </div>
                )}

                {view === 'payroll' && (
                    <div className="bg-slate-800/30 rounded-xl overflow-hidden border border-slate-700">
                         <table className="w-full text-sm text-left">
                            <thead className="bg-slate-900 text-slate-400 uppercase text-xs">
                                <tr><th className="p-4">Employee</th><th className="p-4 text-right">Base (15 Days)</th><th className="p-4 text-right">Commission</th><th className="p-4 text-right">Total</th></tr>
                            </thead>
                            <tbody className="divide-y divide-slate-700">
                                {employees.map(e => (
                                    <tr key={e.id}>
                                        <td className="p-4 text-white font-bold">{e.name}</td>
                                        <td className="p-4 text-right font-mono">₱{(e.dailyRate * 15).toLocaleString()}</td>
                                        <td className="p-4 text-right font-mono text-blue-400">+₱{(e.sales * e.commissionRate).toLocaleString()}</td>
                                        <td className="p-4 text-right font-mono text-lg font-bold text-white">₱{((e.dailyRate * 15) + (e.sales * e.commissionRate)).toLocaleString()}</td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                )}
            </main>
        </div>
    );
}

// Make globally available
window.AdminDashboard = AdminDashboard;