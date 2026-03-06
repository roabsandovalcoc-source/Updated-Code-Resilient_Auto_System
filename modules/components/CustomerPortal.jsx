// Customer Portal Component
function CustomerPortal({ onBack }) {
    const [step, setStep] = React.useState(1);
    const [service, setService] = React.useState(null);
    const [showPricing, setShowPricing] = React.useState(false);
    const [config, setConfig] = React.useState({ vlt: 35, seatColor: 'black', price: 0 });

    const selectService = (type) => {
        setService(type);
        setConfig({ ...config, price: type === 'tint' ? 3500 : 15000 });
        setStep(2);
    };

    const COLOR_NAMES = { black: 'Onyx', red: 'Crimson', tan: 'Saddle', cream: 'Ivory' };

    const submitBooking = async (details) => {
        const bookingDetails = service === 'tint'
            ? `VLT ${config.vlt}%`
            : `${service === 'upholstery' ? 'Upholstery' : 'Custom'} | Color: ${COLOR_NAMES[config.seatColor] || config.seatColor}`;

        const bookingData = {
            name: details.name,
            phone: details.phone,
            serviceType: service === 'tint' ? 'Window Tinting' : 'Upholstery',
            vehicleType: 'sedan',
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
                alert(`Booking confirmed for ${details.name} on ${details.date} at ${details.time}.\nDetails: ${bookingDetails}`);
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
            {showPricing && <WindowTintingDashboard onBack={() => setShowPricing(false)} />}
            {!showPricing && (
            <>
            <nav className="glass-panel px-8 py-4 flex justify-between items-center sticky top-0 z-50 border-b-0 rounded-b-2xl mx-4 mt-2 fade-in">
                <button onClick={onBack} className="text-slate-400 hover:text-cyan-400 text-xs font-bold uppercase tracking-widest flex items-center gap-2 transition-colors">
                    <i className="ph-bold ph-arrow-u-up-left text-lg"></i> Return
                </button>
                <span className="font-tech font-bold text-2xl text-white tracking-widest">RESILIENT<span className="text-cyan-400">.LAB</span></span>
                <button onClick={() => setShowPricing(true)} className="text-slate-400 hover:text-cyan-400 text-xs font-bold uppercase tracking-widest flex items-center gap-2 transition-colors">
                    <i className="ph-bold ph-tag text-lg"></i> Pricing
                </button>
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
                                        <label className="text-xs font-bold text-slate-400 tracking-widest mb-4 block">MATERIAL SELECTION</label>
                                        <div className="grid grid-cols-2 gap-3">
                                            {[{id: 'black', label: 'ONYX'}, {id: 'red', label: 'CRIMSON'}, {id: 'tan', label: 'SADDLE'}, {id: 'cream', label: 'IVORY'}].map(opt => (
                                                <button key={opt.id} onClick={() => setConfig({...config, seatColor: opt.id})} className={`h-12 rounded-lg border border-white/10 flex items-center justify-center text-xs font-bold tracking-widest transition-all ${config.seatColor === opt.id ? 'bg-white text-black border-white shadow-[0_0_15px_white]' : 'bg-white/5 hover:bg-white/10 text-slate-300'}`}>{opt.label}</button>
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
                                <button onClick={() => setStep(3)} className="w-full bg-gradient-to-r from-cyan-600 to-blue-600 text-white font-bold py-4 rounded-xl hover:shadow-[0_0_20px_rgba(6,182,212,0.5)] transition-all flex justify-center items-center gap-2 uppercase tracking-widest text-sm font-tech">Confirm Spec <i className="ph-bold ph-caret-right"></i></button>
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
            </>
            )}
        </div>
    );
}
