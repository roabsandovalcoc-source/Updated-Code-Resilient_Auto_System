<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>Resilient Auto | The Future</title>
    
    <!-- Dependencies -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script crossorigin src="https://unpkg.com/react@18/umd/react.development.js"></script>
    <script crossorigin src="https://unpkg.com/react-dom@18/umd/react-dom.development.js"></script>
    <script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&family=Rajdhani:wght@500;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* Global Styles */
        body { font-family: 'Outfit', sans-serif; background-color: #020617; color: white; overflow-x: hidden; }
        .font-tech { font-family: 'Rajdhani', sans-serif; }
        
        /* Custom Background */
        .brand-bg {
            background-color: #0f172a;
            background-image: radial-gradient(circle at center, #1e293b 0%, #0f172a 100%);
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }
        
        /* Glassmorphism */
        .glass-panel {
            background: rgba(15, 23, 42, 0.75);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
        }
        
        .glass-card {
            background: linear-gradient(145deg, rgba(255,255,255,0.05) 0%, rgba(255,255,255,0.01) 100%);
            border: 1px solid rgba(255, 255, 255, 0.05);
            transition: all 0.3s ease;
        }
        .glass-card:hover {
            border-color: rgba(57, 181, 74, 0.5);
            box-shadow: 0 0 30px -10px rgba(57, 181, 74, 0.3);
            transform: translateY(-5px);
        }

        /* Animations & Effects */
        .multiply-mix { mix-blend-mode: multiply; }
        .fade-in { animation: fadeIn 0.6s cubic-bezier(0.16, 1, 0.3, 1); }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        
        .text-gradient {
            background: linear-gradient(to right, #39B54A, #818cf8, #c084fc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-size: 200% auto;
            animation: gradient 5s linear infinite;
        }
        @keyframes gradient { 0% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } 100% { background-position: 0% 50%; } }

        /* Custom UI Elements */
        input[type=range] { -webkit-appearance: none; background: transparent; }
        input[type=range]::-webkit-slider-thumb {
            -webkit-appearance: none; height: 20px; width: 20px; border-radius: 50%;
            background: #39B54A; cursor: pointer; margin-top: -8px; box-shadow: 0 0 15px #39B54A;
        }
        input[type=range]::-webkit-slider-runnable-track { width: 100%; height: 4px; cursor: pointer; background: #334155; border-radius: 2px; }
        
        .sidebar-link.active { background: linear-gradient(90deg, rgba(56,189,248,0.1) 0%, transparent 100%); border-right: 2px solid #38bdf8; color: #38bdf8; }
        .stat-card { background: rgba(30, 41, 59, 0.4); border: 1px solid rgba(255,255,255,0.05); }
    </style>
</head>
<body class="brand-bg">
    
    <!-- Cinematic Overlay -->
    <div class="absolute inset-0 bg-slate-950/80 fixed z-0"></div>
    <!-- Decor -->
    <div class="absolute top-0 left-0 w-[500px] h-[500px] bg-cyan-500/10 rounded-full blur-[120px] pointer-events-none z-0 fixed"></div>
    <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-violet-600/10 rounded-full blur-[120px] pointer-events-none z-0 fixed"></div>

    <div id="root" class="relative z-10 min-h-screen flex flex-col"></div>

    <script type="text/babel">
        const { useState, useEffect } = React;

        // --- MOCK DATA: 15-DAY PERIOD, EXACTLY 100k REVENUE ---
        const INITIAL_EMPLOYEES = [
            { id: 1, name: "Alex Rivera", role: "Master Tinter", hourlyRate: 180, hoursWorked: 88, sales: 32000, quota: 30000, commissionRate: 0.05, status: 'Present', checkIn: '08:55 AM' },
            { id: 2, name: "Sarah Chen", role: "Sales Manager", hourlyRate: 200, hoursWorked: 80, sales: 41000, quota: 40000, commissionRate: 0.03, status: 'Present', checkIn: '09:00 AM' },
            { id: 3, name: "Mike Johnson", role: "Upholstery Tech", hourlyRate: 150, hoursWorked: 80, sales: 15000, quota: 25000, commissionRate: 0.05, status: 'Absent', checkIn: '--' },
            { id: 4, name: "David Kim", role: "Junior Installer", hourlyRate: 120, hoursWorked: 75, sales: 12000, quota: 20000, commissionRate: 0.02, status: 'Present', checkIn: '09:15 AM' }
        ];
        const INCENTIVE_BONUS = 2000;

        // --- MAIN APP COMPONENT ---
        function App() {
            const [view, setView] = useState('landing'); // landing, customer, admin_login, admin_dashboard

            return (
                <div className="w-full h-full">
                    {view === 'landing' && <LandingPage onNavigate={setView} />}
                    {view === 'customer' && <CustomerPortal onBack={() => setView('landing')} />}
                    {view === 'admin_login' && <AdminLogin onLogin={() => setView('admin_dashboard')} onBack={() => setView('landing')} />}
                    {view === 'admin_dashboard' && <AdminDashboard onLogout={() => setView('landing')} />}
                </div>
            );
        }

        // --- 1. LANDING PAGE ---
        function LandingPage({ onNavigate }) {
            return (
                <div className="min-h-screen flex flex-col p-6 md:p-10">
                    <header className="flex justify-between items-center w-full max-w-7xl mx-auto fade-in">
                        <div className="flex items-center gap-3">
                            <div className="w-10 h-10 rounded-lg bg-gradient-to-br from-cyan-500 to-blue-600 flex items-center justify-center shadow-[0_0_15px_rgba(6,182,212,0.5)]">
                                <i className="ph-bold ph-car-profile text-white text-xl"></i>
                            </div>
                            <span className="font-tech font-bold text-2xl tracking-widest text-white">
                                RESILIENT<span className="text-cyan-400">.SYS</span>
                            </span>
                        </div>
                        <button onClick={() => onNavigate('admin_login')} className="group flex items-center gap-2 px-5 py-2 rounded-full border border-white/10 hover:border-cyan-500/50 bg-white/5 hover:bg-cyan-500/10 transition-all duration-300 backdrop-blur-sm">
                            <span className="text-xs font-bold uppercase tracking-widest text-slate-400 group-hover:text-cyan-300 transition-colors">Admin Portal</span>
                            <i className="ph-bold ph-lock-key text-slate-400 group-hover:text-cyan-400 transition-colors"></i>
                        </button>
                    </header>

                    <main className="flex-1 flex flex-col items-center justify-center mt-8 md:mt-0 fade-in">
                        <div className="text-center mb-16 space-y-6 max-w-4xl mx-auto">
                            <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full border border-cyan-500/30 bg-cyan-500/10 backdrop-blur-md">
                                <span className="w-2 h-2 rounded-full bg-cyan-400 animate-pulse"></span>
                                <span className="text-[10px] font-bold tracking-[0.2em] text-cyan-300 uppercase">System Online</span>
                            </div>
                            <h1 className="text-5xl md:text-8xl font-black text-white leading-tight tracking-tight font-tech uppercase">
                                Upgrade Your <br/>
                                <span className="text-gradient">Reality</span>
                            </h1>
                            <p className="text-slate-400 text-lg max-w-2xl mx-auto font-light leading-relaxed">
                                Experience the synergy of aesthetic precision and material science. Customize your vehicle with our next-generation visualization studio.
                            </p>
                        </div>
                        
                        <div className="w-full max-w-md relative group cursor-pointer" onClick={() => onNavigate('customer')}>
                            <div className="absolute -inset-0.5 bg-gradient-to-r from-cyan-500 to-violet-600 rounded-2xl blur opacity-30 group-hover:opacity-100 transition duration-500"></div>
                            <div className="relative flex items-center gap-6 bg-slate-900 rounded-xl p-8 backdrop-blur-xl transition-all h-full border border-slate-800 hover:bg-slate-800">
                                <div className="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-cyan-500 to-blue-600 text-white shadow-lg shadow-cyan-500/20 group-hover:scale-110 transition-transform duration-300">
                                    <i className="ph-fill ph-calendar-plus text-3xl"></i>
                                </div>
                                <div className="text-left flex-1">
                                    <h3 className="text-2xl font-bold text-white font-tech tracking-wide group-hover:text-cyan-400 transition-colors">INITIATE BOOKING</h3>
                                    <p className="text-sm text-slate-400 mt-1">Launch Design Studio & Schedule</p>
                                </div>
                                <div className="text-slate-600 group-hover:text-white group-hover:translate-x-2 transition-all duration-300">
                                    <i className="ph-bold ph-caret-right text-2xl"></i>
                                </div>
                            </div>
                        </div>
                    </main>

                    <footer className="text-center py-6 border-t border-white/5 mt-auto fade-in">
                        <p className="text-slate-600 text-[10px] uppercase tracking-[0.2em] font-bold">
                            &copy; 2025 Resilient Auto Systems. Engineered for Excellence.
                        </p>
                    </footer>
                </div>
            );
        }

        // --- 2. CUSTOMER PORTAL ---
        function CustomerPortal({ onBack }) {
            const [step, setStep] = useState(1);
            const [service, setService] = useState(null);
            const [config, setConfig] = useState({ vlt: 35, seatColor: 'black', price: 0, upholsteryType: null, vehicleType: null });

            // Dynamic pricing from database
            const [upholsteryData, setUpholsteryData] = useState([]);
            const [tintPricesData, setTintPricesData] = useState({});
            const [pricesLoaded, setPricesLoaded] = useState(false);

            // Load prices from database on mount
            useEffect(() => {
                const loadPrices = async () => {
                    try {
                        const res = await fetch('api/handler.php?action=get_all_prices');
                        const data = await res.json();
                        if (data.status === 'success') {
                            // Build upholstery data array
                            const uphData = data.upholstery.map(item => ({
                                type: item.designName,
                                sedan: item.sedan,
                                suv: item.suv,
                                van: item.van
                            }));
                            setUpholsteryData(uphData);

                            // Build tint prices object
                            const tintObj = {};
                            data.tint.forEach(item => {
                                tintObj[item.seriesName] = {
                                    sedan: item.sedan,
                                    suv: item.suv,
                                    van: item.van,
                                    description: item.description
                                };
                            });
                            setTintPricesData(tintObj);
                            setPricesLoaded(true);
                        }
                    } catch(err) {
                        console.error('Failed to load prices:', err);
                        // Fallback to hardcoded data
                        setUpholsteryData([
                            { type: 'L-TYPE', sedan: 6000, suv: 9000, van: 15000 },
                            { type: 'BRUCE', sedan: 7000, suv: 10500, van: 17000 },
                            { type: 'L-TOUCH', sedan: 8000, suv: 12000, van: 19000 },
                            { type: 'PRESTIGE', sedan: 9000, suv: 13000, van: 21000 },
                            { type: 'CHITO', sedan: 10000, suv: 14000, van: 23000 }
                        ]);
                        setTintPricesData({
                            'BLACK SERIES': { sedan: 2500, suv: 3500, van: 4500 },
                            'MAGIC SERIES': { sedan: 3000, suv: 4000, van: 5000 },
                            'NANO CERAMIC': { sedan: 5500, suv: 6500, van: 7500 }
                        });
                        setPricesLoaded(true);
                    }
                };
                loadPrices();
            }, []);

            const selectService = (type) => {
                setService(type);
                if (type === 'tint') {
                    // Default tint price from database (Black Series Sedan)
                    const defaultPrice = tintPricesData['BLACK SERIES'] ? tintPricesData['BLACK SERIES'].sedan : 3500;
                    setConfig({ ...config, price: defaultPrice });
                } else {
                    setConfig({ ...config, price: 0, upholsteryType: null, vehicleType: null });
                }
                setStep(2);
            };

            const handleUpholsterySelect = (upholsteryType, vehicleType) => {
                const selectedData = upholsteryData.find(d => d.type === upholsteryType);
                let price = 0;
                if (vehicleType === 'sedan') price = selectedData.sedan;
                else if (vehicleType === 'suv') price = selectedData.suv;
                else if (vehicleType === 'van') price = selectedData.van;
                setConfig({ ...config, upholsteryType, vehicleType, price });
            };

            const COLOR_NAMES = { black: 'Onyx', red: 'Crimson', tan: 'Saddle', cream: 'Ivory', grey: 'Slate' };

            const submitBooking = async (details) => {
                const bookingDetails = service === 'tint'
                    ? `VLT ${config.vlt}%`
                    : `${config.upholsteryType || 'Custom'} | Color: ${COLOR_NAMES[config.seatColor] || config.seatColor}`;

                const bookingData = {
                    name: details.name,
                    phone: details.phone,
                    serviceType: service === 'tint' ? 'Window Tinting' : 'Upholstery',
                    vehicleType: config.vehicleType || 'sedan',
                    details: bookingDetails,
                    price: config.price,
                    date: details.date,
                    time: details.time
                };

                try {
                    const res = await fetch('api/handler.php?action=save_booking', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(bookingData)
                    });
                    const data = await res.json();
                    if (data.status === 'success') {
                        alert(`Booking confirmed for ${details.name} on ${details.date} at ${details.time}.\nService: ${bookingData.serviceType}\nDetails: ${bookingDetails}\nPrice: ₱${config.price.toLocaleString()}`);
                        onBack();
                    } else {
                        alert('Error: ' + (data.message || 'Failed to save booking'));
                    }
                } catch (err) {
                    alert('Network error: ' + err.message);
                }
            };

            return (
                <div className="relative min-h-screen flex flex-col">
                    <nav className="glass-panel px-8 py-4 flex justify-between items-center sticky top-0 z-50 border-b-0 rounded-b-2xl mx-4 mt-2 fade-in">
                        <button onClick={onBack} className="text-slate-400 hover:text-cyan-400 text-xs font-bold uppercase tracking-widest flex items-center gap-2 transition-colors">
                            <i className="ph-bold ph-arrow-u-up-left text-lg"></i> Return
                        </button>
                        <span className="font-tech font-bold text-2xl text-white tracking-widest">RESILIENT<span className="text-cyan-400">.LAB</span></span>
                        <div className="w-20 text-right"><span className="text-[10px] text-green-500 font-mono animate-pulse">● ONLINE</span></div>
                    </nav>
                    
                    <div className="flex-1 flex flex-col items-center justify-center p-4 md:p-8">
                         {step === 1 && (
                            <div className="fade-in max-w-5xl w-full">
                                <div className="text-center mb-12">
                                    <h2 className="text-4xl md:text-5xl font-bold mb-4 font-tech text-white">SELECT PROTOCOL</h2>
                                    <p className="text-slate-400 font-light">Initiate aesthetic upgrade sequence.</p>
                                </div>
                                <div className="grid md:grid-cols-2 gap-8">
                                    <button onClick={() => selectService('tint')} className="group glass-panel p-10 rounded-3xl text-left relative overflow-hidden hover:border-cyan-500/50 transition-all duration-300">
                                        <i className="ph-fill ph-sunglasses text-5xl text-cyan-400 mb-6 drop-shadow-[0_0_15px_rgba(57,181,74,0.5)]"></i>
                                        <h3 className="text-3xl font-bold mb-2 text-white">Window Tinting</h3>
                                        <p className="text-slate-400 font-light">Advanced ceramic heat rejection with privacy gradients.</p>
                                    </button>
                                    <button onClick={() => selectService('upholstery')} className="group glass-panel p-10 rounded-3xl text-left relative overflow-hidden hover:border-violet-500/50 transition-all duration-300">
                                        <i className="ph-fill ph-armchair text-5xl text-violet-500 mb-6 drop-shadow-[0_0_15px_rgba(139,92,246,0.5)]"></i>
                                        <h3 className="text-3xl font-bold mb-2 text-white">Interior Upholstery</h3>
                                        <p className="text-slate-400 font-light">Premium leather integration with custom stitch patterns.</p>
                                    </button>
                                </div>
                            </div>
                         )}
                         
                         {step === 2 && (
                            <div className="fade-in grid lg:grid-cols-3 gap-8 max-w-7xl w-full h-full">
                                <div className="lg:col-span-2 bg-black/50 rounded-3xl overflow-hidden relative shadow-2xl border border-slate-700 h-[600px]">
                                    <div className="absolute inset-0 bg-[linear-gradient(to_right,#ffffff05_1px,transparent_1px),linear-gradient(to_bottom,#ffffff05_1px,transparent_1px)] bg-[size:40px_40px] pointer-events-none z-20"></div>
                                    {service === 'tint' ? (
                                        <div className="w-full h-full relative">
                                            <img src="https://images.unsplash.com/photo-1494976388531-d1058494cdd8?q=80&w=2070&auto=format&fit=crop" className="w-full h-full object-cover opacity-80" />
                                            <div className="absolute inset-0 bg-black pointer-events-none transition-all duration-500 multiply-mix z-10" style={{ opacity: 1 - (config.vlt / 100) }}></div>
                                            <div className="absolute bottom-6 left-6 glass-panel px-4 py-2 rounded-xl text-white font-bold border border-white/10">
                                                <span className="text-cyan-400 text-xs uppercase block font-mono">VLT Level</span>
                                                <span className="font-tech text-2xl">{config.vlt}%</span>
                                            </div>
                                        </div>
                                    ) : (
                                        <div className="w-full h-full relative bg-gray-900">
                                            <img src="https://images.unsplash.com/photo-1552932971-5cb65e95514f?q=80&w=1000&auto=format&fit=crop" className="w-full h-full object-cover" />
                                            <div className={`absolute inset-0 multiply-mix opacity-70 transition-all duration-500 z-10 ${
                                                config.seatColor === 'black' ? 'bg-slate-900' : config.seatColor === 'red' ? 'bg-red-900' : config.seatColor === 'tan' ? 'bg-orange-800' : 'bg-yellow-100'
                                            }`}></div>
                                            <div className="absolute bottom-6 left-6 glass-panel px-4 py-2 rounded-xl text-white font-bold border border-white/10">
                                                <span className="text-violet-400 text-xs uppercase block font-mono">Material</span>
                                                <span className="font-tech text-2xl uppercase">{config.seatColor}</span>
                                            </div>
                                        </div>
                                    )}
                                </div>

                                <div className="glass-panel p-8 rounded-3xl h-full flex flex-col justify-between">
                                    <div>
                                        <h3 className="text-lg font-bold mb-8 text-white flex items-center gap-3 font-tech tracking-widest"><span className="w-1 h-6 bg-cyan-500"></span> PARAMETERS</h3>
                                        {service === 'tint' ? (
                                            <div className="mb-10">
                                                <div className="flex justify-between mb-4 text-xs font-bold tracking-widest text-slate-400"><span>DARK</span><span>LIGHT</span></div>
                                                <input type="range" min="5" max="70" value={config.vlt} onChange={(e) => setConfig({...config, vlt: e.target.value})} className="w-full" />
                                            </div>
                                        ) : (
                                            <div className="mb-10">
                                                <label className="text-xs font-bold text-slate-400 tracking-widest mb-6 block">UPHOLSTERY DESIGN SELECTION</label>
                                                <div className="overflow-x-auto">
                                                    <table className="w-full text-xs border-collapse">
                                                        <thead>
                                                            <tr>
                                                                <th className="border border-slate-700 px-3 py-2 text-left font-bold text-slate-300 bg-slate-800/50">TYPE</th>
                                                                <th className="border border-slate-700 px-3 py-2 text-center font-bold text-slate-300 bg-slate-800/50">SEDAN/2ROW</th>
                                                                <th className="border border-slate-700 px-3 py-2 text-center font-bold text-slate-300 bg-slate-800/50">SUV/3ROW</th>
                                                                <th className="border border-slate-700 px-3 py-2 text-center font-bold text-slate-300 bg-slate-800/50">VAN/5ROW</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            {upholsteryData.map(item => (
                                                                <tr key={item.type}>
                                                                    <td className="border border-slate-700 px-3 py-2 font-bold text-slate-200 bg-slate-900/30">{item.type}</td>
                                                                    <td className="border border-slate-700 px-3 py-2 text-center">
                                                                        <button
                                                                            onClick={() => handleUpholsterySelect(item.type, 'sedan')}
                                                                            className={`w-full py-1 rounded text-[10px] font-bold transition-all ${config.upholsteryType === item.type && config.vehicleType === 'sedan' ? 'bg-cyan-600 text-white border border-cyan-400' : 'bg-slate-700 text-slate-300 hover:bg-slate-600 border border-slate-600'}`}
                                                                        >
                                                                            ₱{item.sedan.toLocaleString()}
                                                                        </button>
                                                                    </td>
                                                                    <td className="border border-slate-700 px-3 py-2 text-center">
                                                                        <button
                                                                            onClick={() => handleUpholsterySelect(item.type, 'suv')}
                                                                            className={`w-full py-1 rounded text-[10px] font-bold transition-all ${config.upholsteryType === item.type && config.vehicleType === 'suv' ? 'bg-cyan-600 text-white border border-cyan-400' : 'bg-slate-700 text-slate-300 hover:bg-slate-600 border border-slate-600'}`}
                                                                        >
                                                                            ₱{item.suv.toLocaleString()}
                                                                        </button>
                                                                    </td>
                                                                    <td className="border border-slate-700 px-3 py-2 text-center">
                                                                        <button
                                                                            onClick={() => handleUpholsterySelect(item.type, 'van')}
                                                                            className={`w-full py-1 rounded text-[10px] font-bold transition-all ${config.upholsteryType === item.type && config.vehicleType === 'van' ? 'bg-cyan-600 text-white border border-cyan-400' : 'bg-slate-700 text-slate-300 hover:bg-slate-600 border border-slate-600'}`}
                                                                        >
                                                                            ₱{item.van.toLocaleString()}
                                                                        </button>
                                                                    </td>
                                                                </tr>
                                                            ))}
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <label className="text-xs font-bold text-slate-400 tracking-widest mt-6 mb-4 block flex items-center gap-2"><i className="ph-fill ph-paint-bucket text-violet-400"></i> MATERIAL COLOR</label>
                                                <div className="flex gap-3">
                                                    {[{id: 'black', hex: '#1a1a1a'}, {id: 'red', hex: '#6b1111'}, {id: 'tan', hex: '#8b5a2b'}, {id: 'cream', hex: '#e8e4c9'}, {id: 'grey', hex: '#4a5568'}].map(color => (
                                                        <button key={color.id} onClick={() => setConfig({...config, seatColor: color.id})} className={`w-10 h-10 rounded-full border-2 transition-all ${config.seatColor === color.id ? 'border-cyan-400 scale-110 shadow-[0_0_10px_rgba(6,182,212,0.5)]' : 'border-slate-600 hover:border-slate-400'}`} style={{backgroundColor: color.hex}} title={color.id.charAt(0).toUpperCase() + color.id.slice(1)}></button>
                                                    ))}
                                                </div>
                                            </div>
                                        )}
                                    </div>
                                    <div className="border-t border-white/10 pt-8">
                                        <div className="flex justify-between items-end mb-6">
                                            <span className="text-xs font-bold text-slate-500 tracking-widest">ESTIMATED COST</span>
                                            <span className="text-4xl font-bold text-white font-tech text-glow">₱{config.price.toLocaleString()}</span>
                                        </div>
                                        <button onClick={() => config.price > 0 ? setStep(3) : alert('Please select an upholstery design')} className="w-full bg-gradient-to-r from-cyan-600 to-blue-600 text-white font-bold py-4 rounded-xl hover:shadow-[0_0_20px_rgba(6,182,212,0.5)] transition-all flex justify-center items-center gap-2 uppercase tracking-widest text-sm font-tech disabled:opacity-50 disabled:cursor-not-allowed" disabled={config.price === 0}>Confirm Spec <i className="ph-bold ph-caret-right"></i></button>
                                    </div>
                                </div>
                            </div>
                         )}

                         {step === 3 && (
                            <div className="fade-in max-w-lg w-full mx-auto glass-panel p-10 rounded-3xl relative">
                                <button onClick={() => setStep(2)} className="absolute top-8 right-8 text-slate-500 hover:text-white transition"><i className="ph-bold ph-pencil-simple text-xl"></i></button>
                                <div className="mb-8 border-b border-white/10 pb-6">
                                    <div className="text-xs font-bold text-cyan-500 tracking-widest mb-2 font-mono">SYSTEM CHECK</div>
                                    <h2 className="text-3xl font-bold text-white font-tech">SECURE APPOINTMENT</h2>
                                </div>
                                {/* Booking Summary */}
                                <div className="bg-slate-950/50 rounded-xl p-4 mb-6 border border-white/10 space-y-2 text-sm">
                                    <div className="flex justify-between"><span className="text-slate-400">Service:</span><span className="text-white font-bold uppercase">{service === 'tint' ? 'Window Tinting' : 'Upholstery'}</span></div>
                                    {service === 'tint' ? (
                                        <div className="flex justify-between"><span className="text-slate-400">VLT:</span><span className="text-white font-bold">{config.vlt}%</span></div>
                                    ) : (
                                        <>
                                            <div className="flex justify-between"><span className="text-slate-400">Design:</span><span className="text-white font-bold">{config.upholsteryType || '-'}</span></div>
                                            <div className="flex justify-between"><span className="text-slate-400">Color:</span><span className="text-white font-bold uppercase">{config.seatColor}</span></div>
                                            <div className="flex justify-between"><span className="text-slate-400">Vehicle:</span><span className="text-white font-bold uppercase">{config.vehicleType || '-'}</span></div>
                                        </>
                                    )}
                                    <div className="flex justify-between border-t border-white/10 pt-2 mt-2"><span className="text-slate-400">Total:</span><span className="text-cyan-400 font-bold text-lg">₱{config.price.toLocaleString()}</span></div>
                                </div>
                                <form onSubmit={(e) => {
                                    e.preventDefault();
                                    const formData = new FormData(e.target);
                                    submitBooking({ name: formData.get('name'), phone: formData.get('phone'), date: formData.get('date'), time: formData.get('time') });
                                }} className="space-y-5">
                                    <input name="name" type="text" required placeholder="Full Name" className="w-full p-4 bg-slate-950/50 border border-white/10 rounded-xl text-white focus:border-cyan-500 outline-none transition-all placeholder:text-slate-600" />
                                    <input name="phone" type="tel" required placeholder="Phone Number" className="w-full p-4 bg-slate-950/50 border border-white/10 rounded-xl text-white focus:border-cyan-500 outline-none transition-all placeholder:text-slate-600" />
                                    <div className="grid grid-cols-2 gap-4">
                                        <input name="date" type="date" required className="w-full p-4 bg-slate-950/50 border border-white/10 rounded-xl text-white focus:border-cyan-500 outline-none transition-all [color-scheme:dark]" />
                                        <input name="time" type="time" required className="w-full p-4 bg-slate-950/50 border border-white/10 rounded-xl text-white focus:border-cyan-500 outline-none transition-all [color-scheme:dark]" />
                                    </div>
                                    <button type="submit" className="w-full bg-white text-slate-950 font-bold py-4 rounded-xl hover:bg-cyan-50 hover:shadow-[0_0_20px_rgba(255,255,255,0.4)] mt-6 transition-all uppercase tracking-widest text-sm font-tech">Initiate Booking</button>
                                </form>
                            </div>
                         )}
                    </div>
                </div>
            );
        }

        // --- 3. ADMIN LOGIN ---
        function AdminLogin({ onLogin, onBack }) {
            const [username, setUsername] = useState('');
            const [password, setPassword] = useState('');

            const handleLogin = async (e) => {
                e.preventDefault();
                // Mock Login Check for Preview
                if (username === 'admin' && password === 'admin123') {
                    onLogin();
                } else {
                    alert('Access Denied (Try admin / admin123)');
                }
            };

            return (
                <div className="min-h-screen flex items-center justify-center p-4 fade-in">
                    <div className="relative z-10 w-full max-w-sm bg-slate-900/80 backdrop-blur-xl p-8 rounded-2xl border border-slate-800 shadow-2xl">
                        <button onClick={onBack} className="absolute top-4 left-4 text-slate-500 hover:text-white"><i className="ph-bold ph-arrow-left"></i></button>
                        <div className="text-center mb-8">
                            <div className="w-12 h-12 bg-cyan-500/10 text-cyan-400 rounded-xl flex items-center justify-center mx-auto mb-4 border border-cyan-500/20"><i className="ph-bold ph-shield-check text-2xl"></i></div>
                            <h2 className="text-xl font-bold text-white tracking-wide font-tech">SECURE LOGIN</h2>
                        </div>
                        <form onSubmit={handleLogin} className="space-y-4">
                            <input type="text" placeholder="ID" className="w-full p-3 bg-slate-950 border border-slate-800 rounded-lg text-white focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 outline-none transition font-mono text-sm" value={username} onChange={(e) => setUsername(e.target.value)} />
                            <input type="password" placeholder="Key" className="w-full p-3 bg-slate-950 border border-slate-800 rounded-lg text-white focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 outline-none transition font-mono text-sm" value={password} onChange={(e) => setPassword(e.target.value)} />
                            <button type="submit" className="w-full bg-cyan-600 text-white font-bold py-3 rounded-lg hover:bg-cyan-500 hover:shadow-[0_0_20px_rgba(8,145,178,0.4)] transition text-sm uppercase tracking-wider font-tech">Authenticate</button>
                        </form>
                    </div>
                </div>
            );
        }

        // --- 4. ADMIN DASHBOARD ---
        function AdminDashboard({ onLogout }) {
            const [view, setView] = useState('dashboard'); 
            const [employees, setEmployees] = useState(INITIAL_EMPLOYEES);
            const [saleInputs, setSaleInputs] = useState({});

            // Performance Database State
            const [perfMonths, setPerfMonths] = useState([]);
            const [selectedMonthId, setSelectedMonthId] = useState(null);
            const [perfData, setPerfData] = useState(null);
            const [perfHistory, setPerfHistory] = useState([]);
            const [perfSaleInputs, setPerfSaleInputs] = useState({});
            const [showMonthDropdown, setShowMonthDropdown] = useState(false);
            const [expandedHistory, setExpandedHistory] = useState(null);

            // Pricing Management State
            const [tintPrices, setTintPrices] = useState([]);
            const [upholsteryPrices, setUpholsteryPrices] = useState([]);
            const [editingTint, setEditingTint] = useState(null);
            const [editingUpholstery, setEditingUpholstery] = useState(null);
            const [pricingSaveMsg, setPricingSaveMsg] = useState('');
            const [pricingTab, setPricingTab] = useState('tint');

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

            // === PERFORMANCE API FUNCTIONS ===
            const loadPerfMonths = async () => {
                try {
                    const res = await fetch('api/handler.php?action=get_performance_months');
                    const data = await res.json();
                    setPerfMonths(data);
                    const active = data.find(m => m.isActive);
                    if (active && !selectedMonthId) setSelectedMonthId(active.id);
                } catch(err) { console.error('Perf months error:', err); }
            };

            const loadPerfData = async (monthId) => {
                if (!monthId) return;
                try {
                    const res = await fetch('api/handler.php?action=get_performance&month_id=' + monthId);
                    const data = await res.json();
                    if (data.status === 'success') setPerfData(data);
                } catch(err) { console.error('Perf data error:', err); }
            };

            const loadPerfHistory = async () => {
                try {
                    const res = await fetch('api/handler.php?action=get_performance_history');
                    const data = await res.json();
                    setPerfHistory(data);
                    if (data.length > 0) setExpandedHistory(data[0].id);
                } catch(err) { console.error('Perf history error:', err); }
            };

            const handlePerfAddSale = async (empId) => {
                const amount = parseFloat(perfSaleInputs[empId]);
                if (!amount || amount <= 0) return alert('Enter a valid amount');
                try {
                    await fetch('api/handler.php?action=add_performance_sale', {
                        method: 'POST',
                        headers: {'Content-Type': 'application/json'},
                        body: JSON.stringify({ employeeId: empId, monthId: selectedMonthId, amount: amount })
                    });
                    setPerfSaleInputs({...perfSaleInputs, [empId]: ''});
                    loadPerfData(selectedMonthId);
                    loadPerfHistory();
                } catch(err) { console.error('Add sale error:', err); }
            };

            const handleNewMonth = async () => {
                const now = new Date();
                let newMonth = now.getMonth() + 2;
                let newYear = now.getFullYear();
                if (newMonth > 12) { newMonth -= 12; newYear++; }
                const mNames = ['','January','February','March','April','May','June','July','August','September','October','November','December'];
                if (!confirm('Archive current month and create ' + mNames[newMonth] + ' ' + newYear + '?')) return;
                try {
                    await fetch('api/handler.php?action=create_performance_month', {
                        method: 'POST',
                        headers: {'Content-Type': 'application/json'},
                        body: JSON.stringify({ month: newMonth, year: newYear })
                    });
                    const res = await fetch('api/handler.php?action=get_performance_months');
                    const months = await res.json();
                    setPerfMonths(months);
                    const active = months.find(m => m.isActive);
                    if (active) { setSelectedMonthId(active.id); loadPerfData(active.id); }
                    loadPerfHistory();
                } catch(err) { console.error('New month error:', err); }
            };

            // === PRICING API FUNCTIONS ===
            const loadTintPrices = async () => {
                try {
                    const res = await fetch('api/handler.php?action=get_tint_prices');
                    const data = await res.json();
                    if (data.status === 'success') setTintPrices(data.data);
                } catch(err) { console.error('Tint prices error:', err); }
            };

            const loadUpholsteryPrices = async () => {
                try {
                    const res = await fetch('api/handler.php?action=get_upholstery_prices');
                    const data = await res.json();
                    if (data.status === 'success') setUpholsteryPrices(data.data);
                } catch(err) { console.error('Upholstery prices error:', err); }
            };

            const saveTintPrice = async (item) => {
                try {
                    const res = await fetch('api/handler.php?action=update_tint_price', {
                        method: 'POST',
                        headers: {'Content-Type': 'application/json'},
                        body: JSON.stringify(item)
                    });
                    const data = await res.json();
                    if (data.status === 'success') {
                        setPricingSaveMsg('Tint price updated successfully!');
                        setEditingTint(null);
                        loadTintPrices();
                        setTimeout(() => setPricingSaveMsg(''), 3000);
                    }
                } catch(err) { console.error('Save tint error:', err); }
            };

            const saveUpholsteryPrice = async (item) => {
                try {
                    const res = await fetch('api/handler.php?action=update_upholstery_price', {
                        method: 'POST',
                        headers: {'Content-Type': 'application/json'},
                        body: JSON.stringify(item)
                    });
                    const data = await res.json();
                    if (data.status === 'success') {
                        setPricingSaveMsg('Upholstery price updated successfully!');
                        setEditingUpholstery(null);
                        loadUpholsteryPrices();
                        setTimeout(() => setPricingSaveMsg(''), 3000);
                    }
                } catch(err) { console.error('Save upholstery error:', err); }
            };

            // Load performance data when switching to performance tab
            useEffect(() => {
                if (view === 'performance') { loadPerfMonths(); loadPerfHistory(); }
                if (view === 'pricing') { loadTintPrices(); loadUpholsteryPrices(); }
            }, [view]);

            useEffect(() => {
                if (selectedMonthId && view === 'performance') loadPerfData(selectedMonthId);
            }, [selectedMonthId, view]);

            return (
                <div className="flex h-screen overflow-hidden bg-slate-950 text-slate-300 font-sans fade-in">
                    <aside className="w-64 bg-slate-900 border-r border-slate-800 flex flex-col">
                        <div className="p-6 border-b border-slate-800">
                            <h1 className="text-xl font-bold text-white tracking-widest font-tech">ADMIN<span className="text-cyan-500">.OS</span></h1>
                            <p className="text-[10px] text-slate-500 uppercase tracking-wider mt-1 font-mono">v2.4 Connected</p>
                        </div>
                        <nav className="flex-1 py-6 space-y-1">
                            {['dashboard', 'attendance', 'performance', 'payroll', 'pricing'].map(v => (
                                <button key={v} onClick={() => setView(v)} className={`w-full flex items-center gap-3 px-6 py-3 text-sm font-medium sidebar-link capitalize ${view === v ? 'active' : 'hover:text-white hover:bg-slate-800'}`}>
                                    <i className={`ph ph-${v === 'dashboard' ? 'squares-four' : v === 'attendance' ? 'users' : v === 'performance' ? 'chart-line-up' : v === 'payroll' ? 'money' : 'tag'} text-lg`}></i> {v === 'performance' ? 'Performance' : v}
                                </button>
                            ))}
                        </nav>
                        <div className="p-4 border-t border-slate-800">
                            <button onClick={onLogout} className="flex items-center gap-2 text-xs font-bold text-slate-500 hover:text-red-400 transition w-full uppercase tracking-wider"><i className="ph-bold ph-power"></i> Terminate Session</button>
                        </div>
                    </aside>

                    <main className="flex-1 overflow-y-auto">
                        <header className="bg-slate-900/50 backdrop-blur-md border-b border-slate-800 p-6 flex justify-between items-center sticky top-0 z-10">
                            <h2 className="text-xl font-bold text-white tracking-wide" style={{fontStyle: 'italic'}}>{view === 'performance' ? 'Performance' : <span className="capitalize font-tech">{view}</span>}</h2>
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
                                <div className="space-y-8">
                                    {/* Monthly Performance Header */}
                                    <div className="stat-card p-6 rounded-xl">
                                        <div className="flex justify-between items-start mb-6">
                                            <div>
                                                <h3 className="text-lg font-bold text-white flex items-center gap-2 mb-1">
                                                    <i className="ph-fill ph-trend-up text-cyan-400"></i> MONTHLY PERFORMANCE
                                                </h3>
                                                <p className="text-xs text-slate-500">Track employee sales and quota achievements</p>
                                            </div>
                                            <div className="flex items-center gap-3">
                                                <div className="relative">
                                                    <button onClick={() => setShowMonthDropdown(!showMonthDropdown)} className="flex items-center gap-2 bg-slate-800 border border-slate-700 px-4 py-2 rounded-lg text-sm text-white hover:border-cyan-500 transition">
                                                        <i className="ph-fill ph-calendar text-cyan-400"></i>
                                                        {perfData ? perfData.month.label : 'Loading...'}
                                                        <i className="ph ph-caret-down text-slate-400 text-xs"></i>
                                                    </button>
                                                    {showMonthDropdown && (
                                                        <div className="absolute right-0 mt-2 bg-slate-800 border border-slate-700 rounded-lg shadow-xl z-20 min-w-[200px]">
                                                            {perfMonths.map(m => (
                                                                <button key={m.id} onClick={() => { setSelectedMonthId(m.id); setShowMonthDropdown(false); }} className={`w-full text-left px-4 py-2 text-sm hover:bg-slate-700 transition ${m.id === selectedMonthId ? 'text-cyan-400 bg-slate-700/50' : 'text-white'}`}>
                                                                    {m.label} {m.isActive && <span className="text-[9px] text-green-400 ml-1">● ACTIVE</span>}
                                                                </button>
                                                            ))}
                                                        </div>
                                                    )}
                                                </div>
                                                <button onClick={handleNewMonth} className="flex items-center gap-2 bg-cyan-500/10 border border-cyan-500/50 text-cyan-400 px-4 py-2 rounded-lg text-sm font-bold hover:bg-cyan-500/20 transition">
                                                    <i className="ph-bold ph-arrows-clockwise"></i> NEW MONTH
                                                </button>
                                            </div>
                                        </div>

                                        {perfData && (
                                            <div className="grid grid-cols-4 gap-4">
                                                <div className="text-center">
                                                    <p className="text-[10px] uppercase text-slate-500 font-bold tracking-widest">Total Employees</p>
                                                    <p className="text-2xl font-bold text-white font-tech mt-1">{perfData.summary.totalEmployees}</p>
                                                </div>
                                                <div className="text-center">
                                                    <p className="text-[10px] uppercase text-slate-500 font-bold tracking-widest">Quota Achieved</p>
                                                    <p className="text-2xl font-bold text-cyan-400 font-tech mt-1">{perfData.summary.quotaAchieved}</p>
                                                </div>
                                                <div className="text-center">
                                                    <p className="text-[10px] uppercase text-slate-500 font-bold tracking-widest">Total Sales</p>
                                                    <p className="text-2xl font-bold text-white font-tech mt-1">₱{perfData.summary.totalSales.toLocaleString()}</p>
                                                </div>
                                                <div className="text-center">
                                                    <p className="text-[10px] uppercase text-slate-500 font-bold tracking-widest">Total Target</p>
                                                    <p className="text-2xl font-bold text-white font-tech mt-1">₱{perfData.summary.totalTarget.toLocaleString()}</p>
                                                </div>
                                            </div>
                                        )}
                                    </div>

                                    {/* Employee Performance Cards */}
                                    {perfData && (
                                        <div className="grid grid-cols-2 gap-6">
                                            {perfData.employees.map(emp => (
                                                <div key={emp.id} className={`stat-card p-6 rounded-xl relative overflow-hidden transition-all ${emp.isAchieved ? 'border !border-yellow-500/50 shadow-[0_0_20px_rgba(234,179,8,0.1)]' : ''}`}>
                                                    {emp.isAchieved && (
                                                        <div className="absolute top-3 right-3 bg-yellow-500/20 text-yellow-400 text-[10px] font-bold px-3 py-1 rounded-full flex items-center gap-1 border border-yellow-500/30">
                                                            <i className="ph-fill ph-star"></i> BONUS UNLOCKED
                                                        </div>
                                                    )}
                                                    <div className="flex justify-between items-start mb-5">
                                                        <div>
                                                            <h3 className="font-bold text-lg text-white">{emp.name}</h3>
                                                            <p className="text-[10px] uppercase tracking-widest text-slate-500 font-bold">{emp.role}</p>
                                                        </div>
                                                        <div className="text-right">
                                                            <p className="font-mono font-bold text-2xl text-cyan-400">{emp.totalSales.toLocaleString()}</p>
                                                            <p className="text-[10px] text-slate-500 uppercase tracking-wider">Target: ₱{emp.target.toLocaleString()}</p>
                                                        </div>
                                                    </div>
                                                    <div className="mb-4">
                                                        <div className="flex justify-between items-center mb-2">
                                                            <span className="text-[10px] text-slate-500 uppercase tracking-widest font-bold">Progress</span>
                                                            <span className={`text-xs font-bold font-mono ${emp.isAchieved ? 'text-yellow-400' : 'text-cyan-400'}`}>{emp.progress}%</span>
                                                        </div>
                                                        <div className="w-full h-2 bg-slate-800 rounded-full overflow-hidden">
                                                            <div className={`h-full rounded-full transition-all duration-500 ${emp.isAchieved ? 'bg-gradient-to-r from-yellow-500 to-orange-500' : 'bg-gradient-to-r from-blue-500 to-cyan-500'}`} style={{ width: `${Math.min(emp.progress, 100)}%` }}></div>
                                                        </div>
                                                        <div className="flex justify-between mt-1">
                                                            <span className="text-[9px] text-slate-600 font-mono">₱0</span>
                                                            <span className="text-[9px] text-slate-600 font-mono">₱{emp.target.toLocaleString()}</span>
                                                        </div>
                                                    </div>
                                                    <div className="flex gap-2 border-t border-slate-800 pt-4">
                                                        <input type="number" placeholder="Add Amount" className="flex-1 p-2 bg-slate-800/50 border border-slate-700 rounded-lg text-xs text-white placeholder-slate-600 outline-none focus:border-cyan-500 transition" value={perfSaleInputs[emp.id] || ''} onChange={(e) => setPerfSaleInputs({...perfSaleInputs, [emp.id]: e.target.value})} onKeyDown={(e) => e.key === 'Enter' && handlePerfAddSale(emp.id)} />
                                                        <button onClick={() => handlePerfAddSale(emp.id)} className="bg-cyan-500/10 hover:bg-cyan-500 text-cyan-400 hover:text-white px-4 py-2 rounded-lg text-sm font-bold border border-cyan-500/30 hover:border-cyan-500 transition">+</button>
                                                    </div>
                                                </div>
                                            ))}
                                        </div>
                                    )}

                                    {/* Incentive History */}
                                    {perfHistory.length > 0 && (
                                        <div className="stat-card p-6 rounded-xl">
                                            <h3 className="text-sm font-bold text-white mb-1 flex items-center gap-2">
                                                <i className="ph-fill ph-wallet text-cyan-400"></i> INCENTIVE HISTORY
                                            </h3>
                                            <p className="text-xs text-slate-500 mb-6">Click on a month to view detailed performance</p>
                                            <div className="space-y-4">
                                                {perfHistory.map(h => (
                                                    <div key={h.id} className="bg-slate-800/50 rounded-xl border border-slate-700/50 overflow-hidden cursor-pointer hover:border-slate-600 transition" onClick={() => setExpandedHistory(expandedHistory === h.id ? null : h.id)}>
                                                        <div className="flex justify-between items-center p-4">
                                                            <div className="flex items-center gap-3">
                                                                <div className="w-10 h-10 bg-slate-700 rounded-lg flex items-center justify-center"><i className="ph-fill ph-calendar-check text-slate-400"></i></div>
                                                                <div>
                                                                    <h4 className="text-white font-bold text-sm">{h.label}</h4>
                                                                    <p className="text-[10px] text-slate-500">Archived on {h.archivedDate}</p>
                                                                </div>
                                                            </div>
                                                            <div className="text-right flex items-center gap-4">
                                                                <div>
                                                                    <p className="text-xs text-slate-400"><span className="text-white font-bold">{h.achieved}</span>/{h.totalEmployees} achieved</p>
                                                                    <p className="text-xs text-cyan-400 font-bold">₱{h.totalIncentives.toLocaleString()} incentives</p>
                                                                </div>
                                                                <i className={`ph-bold ph-caret-${expandedHistory === h.id ? 'up' : 'right'} text-slate-500`}></i>
                                                            </div>
                                                        </div>
                                                        {expandedHistory === h.id && (
                                                            <div className="px-4 pb-4 grid grid-cols-4 gap-3">
                                                                {h.employees.map(emp => (
                                                                    <div key={emp.id} className={`p-3 rounded-lg text-xs ${emp.isAchieved ? 'bg-teal-500/10 border border-teal-500/30' : 'bg-slate-700/50 border border-slate-600/30'}`}>
                                                                        <div className="flex justify-between items-start">
                                                                            <div>
                                                                                <p className="text-white font-bold text-xs">{emp.name}</p>
                                                                                <p className="text-slate-400 font-mono mt-1">₱{emp.totalSales.toLocaleString()}</p>
                                                                            </div>
                                                                            {emp.isAchieved && <i className="ph-fill ph-star text-yellow-400"></i>}
                                                                        </div>
                                                                    </div>
                                                                ))}
                                                            </div>
                                                        )}
                                                    </div>
                                                ))}
                                            </div>
                                        </div>
                                    )}
                                </div>
                            )}

                            {view === 'pricing' && (
                                <div className="space-y-6">
                                    {/* Success Message */}
                                    {pricingSaveMsg && (
                                        <div className="bg-green-500/10 border border-green-500/30 text-green-400 px-4 py-3 rounded-xl text-sm font-bold flex items-center gap-2 fade-in">
                                            <i className="ph-fill ph-check-circle text-lg"></i> {pricingSaveMsg}
                                        </div>
                                    )}

                                    {/* Pricing Tab Switcher */}
                                    <div className="stat-card p-6 rounded-xl">
                                        <div className="flex justify-between items-center mb-6">
                                            <div>
                                                <h3 className="text-lg font-bold text-white flex items-center gap-2 mb-1">
                                                    <i className="ph-fill ph-tag text-cyan-400"></i> PRICING MANAGEMENT
                                                </h3>
                                                <p className="text-xs text-slate-500">Edit tint and upholstery prices. Changes reflect immediately on customer portal.</p>
                                            </div>
                                        </div>
                                        <div className="flex gap-2">
                                            <button onClick={() => setPricingTab('tint')} className={`px-6 py-2 rounded-lg text-sm font-bold transition-all ${pricingTab === 'tint' ? 'bg-cyan-500/20 text-cyan-400 border border-cyan-500/50' : 'bg-slate-800 text-slate-400 border border-slate-700 hover:text-white'}`}>
                                                <i className="ph-fill ph-sunglasses mr-2"></i>WINDOW TINTING
                                            </button>
                                            <button onClick={() => setPricingTab('upholstery')} className={`px-6 py-2 rounded-lg text-sm font-bold transition-all ${pricingTab === 'upholstery' ? 'bg-violet-500/20 text-violet-400 border border-violet-500/50' : 'bg-slate-800 text-slate-400 border border-slate-700 hover:text-white'}`}>
                                                <i className="ph-fill ph-armchair mr-2"></i>UPHOLSTERY
                                            </button>
                                        </div>
                                    </div>

                                    {/* Tint Pricing Table */}
                                    {pricingTab === 'tint' && (
                                        <div className="stat-card rounded-xl overflow-hidden">
                                            <div className="p-6 border-b border-slate-800 flex justify-between items-center">
                                                <h3 className="font-bold text-white font-tech">Tint Series Pricing</h3>
                                                <span className="text-[10px] bg-cyan-500/20 text-cyan-300 px-3 py-1 rounded-full border border-cyan-500/30 font-mono">₱ EDITABLE</span>
                                            </div>
                                            <table className="w-full text-left text-sm">
                                                <thead className="bg-slate-800 text-slate-400 text-xs uppercase font-bold">
                                                    <tr>
                                                        <th className="p-4">Series</th>
                                                        <th className="p-4">Description</th>
                                                        <th className="p-4 text-right">Sedan</th>
                                                        <th className="p-4 text-right">SUV/AUV</th>
                                                        <th className="p-4 text-right">Van/Pickup</th>
                                                        <th className="p-4 text-right">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody className="divide-y divide-slate-800 text-slate-300">
                                                    {tintPrices.map(item => (
                                                        <tr key={item.id} className="hover:bg-slate-800/50">
                                                            {editingTint === item.id ? (
                                                                <React.Fragment>
                                                                    <td className="p-4 font-bold text-white">{item.seriesName}</td>
                                                                    <td className="p-4">
                                                                        <input type="text" defaultValue={item.description} className="w-full bg-slate-900 border border-slate-600 rounded px-2 py-1 text-xs text-white outline-none focus:border-cyan-500" id={`tint-desc-${item.id}`} />
                                                                    </td>
                                                                    <td className="p-4 text-right">
                                                                        <input type="number" defaultValue={item.sedanPrice} className="w-24 bg-slate-900 border border-slate-600 rounded px-2 py-1 text-xs text-white text-right outline-none focus:border-cyan-500" id={`tint-sedan-${item.id}`} />
                                                                    </td>
                                                                    <td className="p-4 text-right">
                                                                        <input type="number" defaultValue={item.suvPrice} className="w-24 bg-slate-900 border border-slate-600 rounded px-2 py-1 text-xs text-white text-right outline-none focus:border-cyan-500" id={`tint-suv-${item.id}`} />
                                                                    </td>
                                                                    <td className="p-4 text-right">
                                                                        <input type="number" defaultValue={item.vanPrice} className="w-24 bg-slate-900 border border-slate-600 rounded px-2 py-1 text-xs text-white text-right outline-none focus:border-cyan-500" id={`tint-van-${item.id}`} />
                                                                    </td>
                                                                    <td className="p-4 text-right">
                                                                        <div className="flex gap-2 justify-end">
                                                                            <button onClick={() => saveTintPrice({
                                                                                id: item.id,
                                                                                sedanPrice: parseFloat(document.getElementById(`tint-sedan-${item.id}`).value),
                                                                                suvPrice: parseFloat(document.getElementById(`tint-suv-${item.id}`).value),
                                                                                vanPrice: parseFloat(document.getElementById(`tint-van-${item.id}`).value),
                                                                                description: document.getElementById(`tint-desc-${item.id}`).value
                                                                            })} className="text-[10px] bg-green-600 hover:bg-green-500 text-white px-3 py-1 rounded font-bold transition">SAVE</button>
                                                                            <button onClick={() => setEditingTint(null)} className="text-[10px] border border-slate-600 text-slate-400 px-3 py-1 rounded font-bold hover:text-white transition">CANCEL</button>
                                                                        </div>
                                                                    </td>
                                                                </React.Fragment>
                                                            ) : (
                                                                <React.Fragment>
                                                                    <td className="p-4 font-bold text-white">{item.seriesName}</td>
                                                                    <td className="p-4 text-xs text-slate-400">{item.description}</td>
                                                                    <td className="p-4 text-right font-mono text-cyan-400">₱{item.sedanPrice.toLocaleString()}</td>
                                                                    <td className="p-4 text-right font-mono text-cyan-400">₱{item.suvPrice.toLocaleString()}</td>
                                                                    <td className="p-4 text-right font-mono text-cyan-400">₱{item.vanPrice.toLocaleString()}</td>
                                                                    <td className="p-4 text-right">
                                                                        <button onClick={() => setEditingTint(item.id)} className="text-[10px] border border-slate-600 text-slate-300 px-3 py-1 rounded font-bold hover:bg-cyan-600 hover:text-white hover:border-cyan-600 transition uppercase">EDIT</button>
                                                                    </td>
                                                                </React.Fragment>
                                                            )}
                                                        </tr>
                                                    ))}
                                                </tbody>
                                            </table>
                                        </div>
                                    )}

                                    {/* Upholstery Pricing Table */}
                                    {pricingTab === 'upholstery' && (
                                        <div className="stat-card rounded-xl overflow-hidden">
                                            <div className="p-6 border-b border-slate-800 flex justify-between items-center">
                                                <h3 className="font-bold text-white font-tech">Upholstery Design Pricing</h3>
                                                <span className="text-[10px] bg-violet-500/20 text-violet-300 px-3 py-1 rounded-full border border-violet-500/30 font-mono">₱ EDITABLE</span>
                                            </div>
                                            <table className="w-full text-left text-sm">
                                                <thead className="bg-slate-800 text-slate-400 text-xs uppercase font-bold">
                                                    <tr>
                                                        <th className="p-4">Design</th>
                                                        <th className="p-4">Description</th>
                                                        <th className="p-4 text-right">Sedan/2Row</th>
                                                        <th className="p-4 text-right">SUV/3Row</th>
                                                        <th className="p-4 text-right">Van/5Row</th>
                                                        <th className="p-4 text-right">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody className="divide-y divide-slate-800 text-slate-300">
                                                    {upholsteryPrices.map(item => (
                                                        <tr key={item.id} className="hover:bg-slate-800/50">
                                                            {editingUpholstery === item.id ? (
                                                                <React.Fragment>
                                                                    <td className="p-4 font-bold text-white">{item.designName}</td>
                                                                    <td className="p-4">
                                                                        <input type="text" defaultValue={item.description} className="w-full bg-slate-900 border border-slate-600 rounded px-2 py-1 text-xs text-white outline-none focus:border-violet-500" id={`uph-desc-${item.id}`} />
                                                                    </td>
                                                                    <td className="p-4 text-right">
                                                                        <input type="number" defaultValue={item.sedanPrice} className="w-24 bg-slate-900 border border-slate-600 rounded px-2 py-1 text-xs text-white text-right outline-none focus:border-violet-500" id={`uph-sedan-${item.id}`} />
                                                                    </td>
                                                                    <td className="p-4 text-right">
                                                                        <input type="number" defaultValue={item.suvPrice} className="w-24 bg-slate-900 border border-slate-600 rounded px-2 py-1 text-xs text-white text-right outline-none focus:border-violet-500" id={`uph-suv-${item.id}`} />
                                                                    </td>
                                                                    <td className="p-4 text-right">
                                                                        <input type="number" defaultValue={item.vanPrice} className="w-24 bg-slate-900 border border-slate-600 rounded px-2 py-1 text-xs text-white text-right outline-none focus:border-violet-500" id={`uph-van-${item.id}`} />
                                                                    </td>
                                                                    <td className="p-4 text-right">
                                                                        <div className="flex gap-2 justify-end">
                                                                            <button onClick={() => saveUpholsteryPrice({
                                                                                id: item.id,
                                                                                sedanPrice: parseFloat(document.getElementById(`uph-sedan-${item.id}`).value),
                                                                                suvPrice: parseFloat(document.getElementById(`uph-suv-${item.id}`).value),
                                                                                vanPrice: parseFloat(document.getElementById(`uph-van-${item.id}`).value),
                                                                                description: document.getElementById(`uph-desc-${item.id}`).value
                                                                            })} className="text-[10px] bg-green-600 hover:bg-green-500 text-white px-3 py-1 rounded font-bold transition">SAVE</button>
                                                                            <button onClick={() => setEditingUpholstery(null)} className="text-[10px] border border-slate-600 text-slate-400 px-3 py-1 rounded font-bold hover:text-white transition">CANCEL</button>
                                                                        </div>
                                                                    </td>
                                                                </React.Fragment>
                                                            ) : (
                                                                <React.Fragment>
                                                                    <td className="p-4 font-bold text-white">{item.designName}</td>
                                                                    <td className="p-4 text-xs text-slate-400">{item.description}</td>
                                                                    <td className="p-4 text-right font-mono text-violet-400">₱{item.sedanPrice.toLocaleString()}</td>
                                                                    <td className="p-4 text-right font-mono text-violet-400">₱{item.suvPrice.toLocaleString()}</td>
                                                                    <td className="p-4 text-right font-mono text-violet-400">₱{item.vanPrice.toLocaleString()}</td>
                                                                    <td className="p-4 text-right">
                                                                        <button onClick={() => setEditingUpholstery(item.id)} className="text-[10px] border border-slate-600 text-slate-300 px-3 py-1 rounded font-bold hover:bg-violet-600 hover:text-white hover:border-violet-600 transition uppercase">EDIT</button>
                                                                    </td>
                                                                </React.Fragment>
                                                            )}
                                                        </tr>
                                                    ))}
                                                </tbody>
                                            </table>
                                        </div>
                                    )}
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

        const root = ReactDOM.createRoot(document.getElementById('root'));
        root.render(<App />);
    </script>
</body>
</html>