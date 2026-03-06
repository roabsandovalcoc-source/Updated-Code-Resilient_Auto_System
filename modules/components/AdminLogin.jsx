// Admin Login Component
function AdminLogin({ onLogin, onBack }) {
    const [username, setUsername] = React.useState('');
    const [password, setPassword] = React.useState('');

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
