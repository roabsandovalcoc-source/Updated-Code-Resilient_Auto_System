<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MAXFORD Window Tinting</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Outfit', sans-serif; background-color: #020617; color: white; }</style>
</head>
<body class="p-10">

    <h1 class="text-3xl font-bold text-center mb-10 text-cyan-400">SELECT TINT SERIES</h1>

    <div class="grid grid-cols-3 gap-6 max-w-6xl mx-auto">
        <div onclick="selectSeries('BLACK SERIES')" class="bg-slate-800 p-6 rounded-xl border border-slate-700 hover:border-cyan-500 cursor-pointer transition text-center">
            <h2 class="text-2xl font-bold">BLACK SERIES</h2>
            <p class="text-slate-400 text-sm mt-2">Standard</p>
        </div>
        <div onclick="selectSeries('MAGIC SERIES')" class="bg-slate-800 p-6 rounded-xl border border-slate-700 hover:border-cyan-500 cursor-pointer transition text-center">
            <h2 class="text-2xl font-bold text-purple-400">MAGIC SERIES</h2>
            <p class="text-slate-400 text-sm mt-2">Privacy</p>
        </div>
        <div onclick="selectSeries('NANO CERAMIC')" class="bg-slate-800 p-6 rounded-xl border border-slate-700 hover:border-cyan-500 cursor-pointer transition text-center">
            <h2 class="text-2xl font-bold text-cyan-400">NANO CERAMIC</h2>
            <p class="text-slate-400 text-sm mt-2">Heat Rejection</p>
        </div>
    </div>

    <div id="vehicleModal" class="fixed inset-0 bg-black/80 hidden flex items-center justify-center backdrop-blur-sm z-40">
        <div class="bg-slate-900 p-8 rounded-2xl border border-slate-700 w-full max-w-md text-center">
            <h3 class="text-xl font-bold mb-6 text-white" id="modalTitle">Select Vehicle</h3>
            <div class="space-y-3">
                <button onclick="checkPrice('sedan')" class="w-full py-3 bg-slate-800 hover:bg-cyan-600 rounded-lg font-bold">SEDAN</button>
                <button onclick="checkPrice('suv')" class="w-full py-3 bg-slate-800 hover:bg-cyan-600 rounded-lg font-bold">SUV / AUV</button>
                <button onclick="checkPrice('van')" class="w-full py-3 bg-slate-800 hover:bg-cyan-600 rounded-lg font-bold">VAN / PICKUP</button>
            </div>
            <button onclick="document.getElementById('vehicleModal').classList.add('hidden')" class="mt-6 text-slate-500 hover:text-white">Cancel</button>
        </div>
    </div>

    <div id="bookingModal" class="fixed inset-0 bg-black/90 hidden flex items-center justify-center backdrop-blur-md z-50">
        <div class="bg-slate-900 p-8 rounded-2xl border border-cyan-500/50 w-full max-w-md shadow-2xl">
            <h3 class="text-xl font-bold mb-2 text-white">Confirm Booking</h3>
            <div class="bg-slate-800 p-3 rounded mb-4 text-sm">
                <p class="text-slate-400">Service: <span id="confSeries" class="text-white font-bold"></span></p>
                <p class="text-slate-400">Vehicle: <span id="confVehicle" class="text-white font-bold uppercase"></span></p>
                <p class="text-slate-400">Price: <span id="confPrice" class="text-cyan-400 font-bold text-lg"></span></p>
            </div>

            <form id="bookingForm" onsubmit="submitBooking(event)" class="space-y-4">
                <input type="text" name="name" placeholder="Client Name" required class="w-full p-3 bg-black border border-slate-700 rounded text-white outline-none">
                <input type="tel" name="phone" placeholder="Phone Number" required class="w-full p-3 bg-black border border-slate-700 rounded text-white outline-none">
                <div class="grid grid-cols-2 gap-4">
                    <input type="date" name="date" required class="w-full p-3 bg-black border border-slate-700 rounded text-white outline-none">
                    <input type="time" name="time" required class="w-full p-3 bg-black border border-slate-700 rounded text-white outline-none">
                </div>
                <button type="submit" class="w-full py-3 bg-cyan-600 hover:bg-cyan-500 rounded font-bold text-white transition mt-2">CONFIRM</button>
            </form>
            <button onclick="document.getElementById('bookingModal').classList.add('hidden')" class="w-full mt-4 text-slate-500 hover:text-white">Cancel</button>
        </div>
    </div>

    <script>
        let currentSeries = '', currentVehicle = '', currentPrice = 0;

        function selectSeries(series) {
            currentSeries = series;
            document.getElementById('modalTitle').innerText = "Select Vehicle for " + series;
            document.getElementById('vehicleModal').classList.remove('hidden');
        }

        async function checkPrice(vehicle) {
            currentVehicle = vehicle;
            try {
                const res = await fetch(`window_tinting_api.php?action=get_price&series=${encodeURIComponent(currentSeries)}&vehicle=${vehicle}`);
                const data = await res.json();
                
                if (data.status === 'success') {
                    currentPrice = data.price;
                    document.getElementById('vehicleModal').classList.add('hidden');
                    document.getElementById('confSeries').innerText = currentSeries;
                    document.getElementById('confVehicle').innerText = currentVehicle;
                    document.getElementById('confPrice').innerText = '₱' + currentPrice.toLocaleString();
                    document.getElementById('bookingModal').classList.remove('hidden');
                } else {
                    alert("Error: " + data.message);
                }
            } catch (err) { alert("Network Error: " + err); }
        }

        async function submitBooking(e) {
            e.preventDefault();
            const formData = new FormData(e.target);
            
            const payload = {
                name: formData.get('name'),
                phone: formData.get('phone'),
                date: formData.get('date'),
                time: formData.get('time'),
                series: currentSeries,
                vehicle: currentVehicle,
                price: currentPrice
            };

            try {
                const res = await fetch('window_tinting_api.php?action=book_appointment', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify(payload)
                });
                
                // Read text first to debug fatal errors
                const text = await res.text();
                
                try {
                    const data = JSON.parse(text);
                    if (data.status === 'success') {
                        alert("✅ Success! Appointment Booked.");
                        location.reload();
                    } else {
                        // The backend is now guaranteed to send a readable message here
                        alert("❌ Server Error: " + data.message);
                    }
                } catch (e) {
                    // If JSON parse fails, it means PHP crashed (Fatal Error)
                    alert("System Crash (Raw Output):\n" + text);
                }
            } catch (err) { alert("Network Connection Error: " + err); }
        }
    </script>
</body>
</html>