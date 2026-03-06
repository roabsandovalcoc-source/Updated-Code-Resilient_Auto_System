// Window Tinting Dashboard Component
function WindowTintingDashboard({ onBack }) {
    return (
        <div className="relative min-h-screen flex flex-col">
            <nav className="glass-panel px-8 py-4 flex justify-between items-center sticky top-0 z-50 border-b-0 rounded-b-2xl mx-4 mt-2 fade-in">
                <button onClick={onBack} className="text-slate-400 hover:text-cyan-400 text-xs font-bold uppercase tracking-widest flex items-center gap-2 transition-colors">
                    <i className="ph-bold ph-arrow-u-up-left text-lg"></i> Return
                </button>
                <span className="font-tech font-bold text-2xl text-white tracking-widest">MAXFORD<span className="text-cyan-400">.TINT</span></span>
                <div className="w-20 text-right"><span className="text-[10px] text-green-500 font-mono animate-pulse">● ONLINE</span></div>
            </nav>

            <div className="flex-1 flex flex-col items-center justify-center p-4 md:p-8">
                <div className="fade-in max-w-6xl w-full">
                    <div className="text-center mb-12">
                        <h2 className="text-4xl md:text-5xl font-bold mb-4 font-tech text-white">AUTO WINDOW FILM</h2>
                        <p className="text-slate-400 font-light">Advanced ceramic heat rejection with premium protection.</p>
                    </div>

                    {/* Pricing Table */}
                    <div className="glass-panel p-8 rounded-3xl overflow-x-auto">
                        <table className="w-full">
                            <thead>
                                <tr className="border-b border-white/10">
                                    <th className="px-6 py-4 text-left">
                                        <span className="text-xs font-bold text-slate-400 tracking-widest uppercase">TINT SERIES</span>
                                    </th>
                                    <th className="px-6 py-4 text-center">
                                        <span className="text-xs font-bold text-slate-400 tracking-widest uppercase">SEDAN</span>
                                    </th>
                                    <th className="px-6 py-4 text-center">
                                        <span className="text-xs font-bold text-slate-400 tracking-widest uppercase">SUV</span>
                                    </th>
                                    <th className="px-6 py-4 text-center">
                                        <span className="text-xs font-bold text-slate-400 tracking-widest uppercase">VAN</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr className="border-b border-white/5 hover:bg-white/5 transition-all">
                                    <td className="px-6 py-6">
                                        <span className="text-white font-bold text-lg tracking-wider">BLACK SERIES</span>
                                    </td>
                                    <td className="px-6 py-6 text-center">
                                        <span className="text-cyan-400 font-tech font-bold text-xl">₱2,500</span>
                                    </td>
                                    <td className="px-6 py-6 text-center">
                                        <span className="text-cyan-400 font-tech font-bold text-xl">₱3,500</span>
                                    </td>
                                    <td className="px-6 py-6 text-center">
                                        <span className="text-cyan-400 font-tech font-bold text-xl">₱4,500</span>
                                    </td>
                                </tr>
                                <tr className="border-b border-white/5 hover:bg-white/5 transition-all">
                                    <td className="px-6 py-6">
                                        <span className="text-white font-bold text-lg tracking-wider">MAGIC SERIES</span>
                                    </td>
                                    <td className="px-6 py-6 text-center">
                                        <span className="text-cyan-400 font-tech font-bold text-xl">₱3,000</span>
                                    </td>
                                    <td className="px-6 py-6 text-center">
                                        <span className="text-cyan-400 font-tech font-bold text-xl">₱4,000</span>
                                    </td>
                                    <td className="px-6 py-6 text-center">
                                        <span className="text-cyan-400 font-tech font-bold text-xl">₱5,000</span>
                                    </td>
                                </tr>
                                <tr className="hover:bg-white/5 transition-all">
                                    <td className="px-6 py-6">
                                        <span className="text-white font-bold text-lg tracking-wider">NANO CERAMIC</span>
                                    </td>
                                    <td className="px-6 py-6 text-center">
                                        <span className="text-cyan-400 font-tech font-bold text-xl">₱5,500</span>
                                    </td>
                                    <td className="px-6 py-6 text-center">
                                        <span className="text-cyan-400 font-tech font-bold text-xl">₱6,500</span>
                                    </td>
                                    <td className="px-6 py-6 text-center">
                                        <span className="text-cyan-400 font-tech font-bold text-xl">₱7,500</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    {/* Series Description */}
                    <div className="grid md:grid-cols-3 gap-6 mt-12">
                        <div className="glass-panel p-6 rounded-2xl">
                            <h3 className="text-white font-bold text-lg mb-3 font-tech">BLACK SERIES</h3>
                            <p className="text-slate-400 text-sm font-light">Standard window tinting film with basic UV protection and heat reduction.</p>
                        </div>
                        <div className="glass-panel p-6 rounded-2xl">
                            <h3 className="text-white font-bold text-lg mb-3 font-tech">MAGIC SERIES</h3>
                            <p className="text-slate-400 text-sm font-light">Enhanced performance tint with superior heat rejection and clarity.</p>
                        </div>
                        <div className="glass-panel p-6 rounded-2xl">
                            <h3 className="text-white font-bold text-lg mb-3 font-tech">NANO CERAMIC</h3>
                            <p className="text-slate-400 text-sm font-light">Premium ceramic film with maximum heat rejection and longevity.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    );
}
