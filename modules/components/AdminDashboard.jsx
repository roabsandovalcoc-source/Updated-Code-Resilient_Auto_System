// Admin Dashboard Component
function AdminDashboard({ onLogout }) {
    const [view, setView] = React.useState('dashboard'); 
    const [employees, setEmployees] = React.useState(INITIAL_EMPLOYEES);
    const [saleInputs, setSaleInputs] = React.useState({});

    const toggleFullScreen = () => {
        if (!document.fullscreenElement) document.documentElement.requestFullscreen();
        else if (document.exitFullscreen) document.exitFullscreen();
    };

    const handleAddSale = (empId) => {
        const amount = parseFloat(saleInputs[empId]);
        if (!amount || amount <= 0) return alert("Enter valid amount");
        const updated = employees.map(e => e.id === empId ? { ...e, sales: e.sales + amount } : e);
        setEmployees(updated);
        setSaleInputs({ ...saleInputs, [empId]: '' });
    };

    return (
        <div className="flex h-screen overflow-hidden bg-slate-950 text-slate-300 font-sans fade-in">
            <aside className="w-64 bg-slate-900 border-r border-slate-800 flex flex-col">
                <div className="p-6 border-b border-slate-800">
                    <h1 className="text-xl font-bold text-white tracking-widest font-tech">ADMIN<span className="text-cyan-500">.OS</span></h1>
                    <p className="text-[10px] text-slate-500 uppercase tracking-wider mt-1 font-mono">v2.4 Connected</p>
                </div>
                <nav className="flex-1 py-6 space-y-1">
                    {['dashboard', 'attendance', 'performance', 'payroll'].map(v => (
                        <button key={v} onClick={() => setView(v)} className={`w-full flex items-center gap-3 px-6 py-3 text-sm font-medium sidebar-link capitalize ${view === v ? 'active' : 'hover:text-white hover:bg-slate-800'}`}>
                            <i className={`ph ph-${v === 'dashboard' ? 'squares-four' : v === 'attendance' ? 'users' : v === 'performance' ? 'chart-line-up' : 'money'} text-lg`}></i> {v === 'performance' ? 'Goals & Sales' : v}
                        </button>
                    ))}
                </nav>
                <div className="p-4 border-t border-slate-800">
                    <button onClick={onLogout} className="flex items-center gap-2 text-xs font-bold text-slate-500 hover:text-red-400 transition w-full uppercase tracking-wider"><i className="ph-bold ph-power"></i> Terminate Session</button>
                </div>
            </aside>

            <main className="flex-1 overflow-y-auto">
                <header className="bg-slate-900/50 backdrop-blur-md border-b border-slate-800 p-6 flex justify-between items-center sticky top-0 z-10">
                    <h2 className="text-xl font-bold text-white capitalize tracking-wide font-tech">{view === 'performance' ? 'Sales & Incentives' : view}</h2>
                    <div className="flex gap-4 items-center">
                        <button onClick={toggleFullScreen} className="p-2 rounded-full hover:bg-slate-800 text-slate-400"><i className="ph-bold ph-arrows-out text-lg"></i></button>
                        <span className="bg-cyan-500/10 text-cyan-400 px-3 py-1 rounded-full text-[10px] font-bold border border-cyan-500/20 animate-pulse font-mono">LIVE FEED</span>
                    </div>
                </header>

                <div className="p-8">
                    {view === 'dashboard' && (
                        <div className="space-y-6">
                            <div className="grid grid-cols-3 gap-6">
                                <div className="stat-card p-6 rounded-xl">
                                    <p className="text-[10px] uppercase font-bold text-slate-500 tracking-widest font-mono">Monthly Revenue</p>
                                    <h3 className="text-3xl font-tech font-bold text-white mt-2">₱{employees.reduce((acc,e)=>acc+e.sales,0).toLocaleString()}</h3>
                                </div>
                                <div className="stat-card p-6 rounded-xl">
                                    <p className="text-[10px] uppercase font-bold text-slate-500 tracking-widest font-mono">Active Staff</p>
                                    <h3 className="text-3xl font-tech font-bold text-cyan-400 mt-2">{employees.filter(e=>e.status==='Present').length}/{employees.length}</h3>
                                </div>
                                <div className="stat-card p-6 rounded-xl">
                                    <p className="text-[10px] uppercase font-bold text-slate-500 tracking-widest font-mono">Quota Met</p>
                                    <h3 className="text-3xl font-tech font-bold text-yellow-500 mt-2">{employees.filter(e=>e.sales>=e.quota).length}</h3>
                                </div>
                            </div>
                            <div className="stat-card p-6 rounded-xl">
                                <h3 className="text-sm font-bold text-white mb-6 flex items-center gap-2"><i className="ph-fill ph-chart-bar text-cyan-500"></i> PERFORMANCE METRICS</h3>
                                <div className="space-y-6">
                                    {employees.map(emp => (
                                        <div key={emp.id}>
                                            <div className="flex justify-between text-xs mb-2">
                                                <span className="text-white font-bold">{emp.name}</span>
                                                <span className="font-mono text-cyan-400">₱{emp.sales.toLocaleString()} <span className="text-slate-600">/ {emp.quota.toLocaleString()}</span></span>
                                            </div>
                                            <div className="w-full bg-slate-800 h-1.5 rounded-full overflow-hidden">
                                                <div className={`h-full ${emp.sales >= emp.quota ? 'bg-gradient-to-r from-yellow-500 to-amber-600' : 'bg-cyan-600'}`} style={{ width: `${Math.min((emp.sales/emp.quota)*100, 100)}%` }}></div>
                                            </div>
                                        </div>
                                    ))}
                                </div>
                            </div>
                        </div>
                    )}
                    
                    {view === 'attendance' && (
                        <div className="stat-card rounded-xl overflow-hidden">
                            <table className="w-full text-left text-sm">
                                <thead className="bg-slate-800 text-slate-400 text-xs uppercase font-bold"><tr><th className="p-4">Employee</th><th className="p-4">Check In</th><th className="p-4">Status</th><th className="p-4 text-right">Action</th></tr></thead>
                                <tbody className="divide-y divide-slate-800 text-slate-300">{employees.map(e=>(
                                    <tr key={e.id} className="hover:bg-slate-800/50">
                                        <td className="p-4 font-bold text-white">{e.name}</td>
                                        <td className="p-4 font-mono text-xs">{e.checkIn}</td>
                                        <td className="p-4"><span className={`px-2 py-1 rounded text-[10px] font-bold uppercase tracking-wider ${e.status==='Present'?'bg-green-500/20 text-green-400 border border-green-500/30':'bg-red-500/20 text-red-400 border border-red-500/30'}`}>{e.status}</span></td>
                                        <td className="p-4 text-right"><button onClick={()=>{
                                            const updated = employees.map(emp => emp.id === e.id ? { ...emp, status: emp.status === 'Present' ? 'Clocked Out' : 'Present' } : emp);
                                            setEmployees(updated);
                                        }} className="text-[10px] border border-slate-600 px-3 py-1 rounded hover:bg-white hover:text-black transition uppercase font-bold">Switch</button></td>
                                    </tr>
                                ))}</tbody>
                            </table>
                        </div>
                    )}

                    {view === 'performance' && (
                        <div className="grid grid-cols-2 gap-6">
                            {employees.map(emp => {
                                const isUnlocked = emp.sales >= emp.quota;
                                return (
                                    <div key={emp.id} className={`p-6 rounded-xl border-2 transition-all relative overflow-hidden bg-white ${isUnlocked ? 'border-yellow-400 ring-4 ring-yellow-50' : 'border-slate-100'}`}>
                                        {isUnlocked && <div className="absolute top-0 right-0 bg-yellow-400 text-slate-900 text-[10px] font-bold px-3 py-1 rounded-bl-xl shadow-sm flex items-center gap-1 uppercase tracking-wider"><i className="ph-fill ph-star"></i> Bonus Active</div>}
                                        <div className="flex justify-between items-start mb-4">
                                            <div><h3 className="font-bold text-lg text-slate-800">{emp.name}</h3><p className="text-xs text-slate-400">{emp.role}</p></div>
                                            <div className="text-right"><p className="font-mono font-bold text-xl text-slate-700">₱{emp.sales.toLocaleString()}</p><p className="text-xs text-slate-400">Target: ₱{emp.quota.toLocaleString()}</p></div>
                                        </div>
                                        <div className="w-full h-2 bg-slate-100 rounded-full mb-3 overflow-hidden">
                                            <div className={`h-full progress-bar ${isUnlocked ? 'bg-gradient-to-r from-yellow-400 to-orange-500' : 'bg-blue-500'}`} style={{ width: `${Math.min((emp.sales/emp.quota)*100, 100)}%` }}></div>
                                        </div>
                                        <p className="text-xs text-slate-500 mb-4">{isUnlocked ? `Qualified for ₱${INCENTIVE_BONUS.toLocaleString()} bonus.` : `Needs ₱${(emp.quota - emp.sales).toLocaleString()} more for bonus.`}</p>
                                        
                                        <div className="flex gap-2 border-t border-slate-200 pt-3">
                                            <input type="number" placeholder="Add Sale" className="w-full p-2 bg-slate-50 border rounded text-xs text-black" value={saleInputs[emp.id] || ''} onChange={(e) => setSaleInputs({...saleInputs, [emp.id]: e.target.value})} />
                                            <button onClick={() => handleAddSale(emp.id)} className="bg-blue-600 text-white px-3 rounded text-xs font-bold hover:bg-blue-700">+</button>
                                        </div>
                                    </div>
                                );
                            })}
                        </div>
                    )}

                    {view === 'payroll' && (
                        <div className="stat-card rounded-xl overflow-hidden">
                            <div className="p-6 border-b border-slate-800 flex justify-between items-center">
                                <h3 className="font-bold text-white font-tech">Payroll Calculation</h3>
                                <span className="text-[10px] bg-indigo-500/20 text-indigo-300 px-3 py-1 rounded-full border border-indigo-500/30 font-mono">PERIOD: 15-DAY</span>
                            </div>
                            <table className="w-full text-left text-sm">
                                <thead className="bg-slate-800 text-slate-400 text-xs uppercase font-bold">
                                    <tr><th className="p-4">Employee</th><th className="p-4 text-right">Base</th><th className="p-4 text-right">Commission</th><th className="p-4 text-right">Bonus</th><th className="p-4 text-right">Total</th></tr>
                                </thead>
                                <tbody className="divide-y divide-slate-800 text-slate-300">
                                    {employees.map(emp => {
                                        const base = emp.hoursWorked * emp.hourlyRate;
                                        const comm = emp.sales * emp.commissionRate;
                                        const inc = emp.sales >= emp.quota ? INCENTIVE_BONUS : 0;
                                        return (
                                            <tr key={emp.id} className="hover:bg-slate-800/50">
                                                <td className="p-4 font-bold text-white">{emp.name}</td>
                                                <td className="p-4 text-right font-mono text-xs">₱{base.toLocaleString()}</td>
                                                <td className="p-4 text-right font-mono text-xs text-blue-400">+₱{comm.toLocaleString()}</td>
                                                <td className="p-4 text-right font-mono text-xs text-yellow-500">{inc > 0 ? `+₱${inc.toLocaleString()}` : '-'}</td>
                                                <td className="p-4 text-right font-mono font-bold text-white text-lg">₱{(base+comm+inc).toLocaleString()}</td>
                                            </tr>
                                        )
                                    })}
                                </tbody>
                            </table>
                        </div>
                    )}
                </div>
            </main>
        </div>
    );
}
