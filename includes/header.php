<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resilient Auto | Next Gen Systems</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script crossorigin src="https://unpkg.com/react@18/umd/react.development.js"></script>
    <script crossorigin src="https://unpkg.com/react-dom@18/umd/react-dom.development.js"></script>
    <script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Rajdhani:wght@500;600;700;800&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Outfit', 'sans-serif'], tech: ['Rajdhani', 'sans-serif'] },
                    colors: { brand: { dark: '#020617', slate: '#0f172a', cyan: '#39B54A', violet: '#818cf8' },
                        cyan: { 50: '#f0fdf4', 100: '#dcfce7', 200: '#bbf7d0', 300: '#66CB6A', 400: '#39B54A', 500: '#2E7D32', 600: '#1B5E20', 700: '#15803d', 800: '#166534', 900: '#0a3a0a', 950: '#052e16' }
                    },
                    animation: { 'pulse-slow': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite', 'float': 'float 6s ease-in-out infinite' },
                    keyframes: { float: { '0%, 100%': { transform: 'translateY(0)' }, '50%': { transform: 'translateY(-10px)' } } }
                }
            }
        }
    </script>

    <style>
        body { background-color: #020617; color: white; overflow-x: hidden; -webkit-font-smoothing: antialiased; }
        .brand-bg { background-color: #0f172a; background-image: radial-gradient(circle at 50% 0%, #1e293b 0%, #0f172a 80%); background-size: cover; background-position: center; background-attachment: fixed; }
        .bg-grid { background-size: 50px 50px; background-image: linear-gradient(to right, rgba(255, 255, 255, 0.03) 1px, transparent 1px), linear-gradient(to bottom, rgba(255, 255, 255, 0.03) 1px, transparent 1px); mask-image: linear-gradient(to bottom, black 40%, transparent 100%); }
        .glass-panel { background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px); border: 1px solid rgba(255, 255, 255, 0.08); box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1); }
        .glass-card-hover { transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); position: relative; z-index: 1; }
        .glass-card-hover:hover { background: rgba(57, 181, 74, 0.05); transform: translateY(-5px) scale(1.01); box-shadow: 0 20px 40px -10px rgba(57, 181, 74, 0.1); }
        .text-glow { text-shadow: 0 0 30px rgba(57, 181, 74, 0.4); }
        .text-gradient-cyan { background: linear-gradient(to right, #39B54A, #66CB6A); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .multiply-mix { mix-blend-mode: multiply; }
        .fade-in { animation: fadeIn 0.8s cubic-bezier(0.16, 1, 0.3, 1); }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px) scale(0.98); } to { opacity: 1; transform: translateY(0) scale(1); } }
    </style>
</head>
<body class="brand-bg min-h-screen relative selection:bg-cyan-500/30 selection:text-cyan-200">
    <div class="fixed inset-0 bg-grid pointer-events-none z-0"></div>
    <div class="fixed top-0 left-0 w-[800px] h-[800px] bg-cyan-500/5 rounded-full blur-[150px] pointer-events-none z-0 -translate-x-1/2 -translate-y-1/2"></div>
    <div class="fixed bottom-0 right-0 w-[600px] h-[600px] bg-violet-600/5 rounded-full blur-[150px] pointer-events-none z-0 translate-x-1/3 translate-y-1/3"></div>
    <div id="root" class="relative z-10 flex flex-col min-h-screen"></div>