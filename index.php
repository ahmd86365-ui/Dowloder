<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Downloader Pro | الفخامة في التحميل</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap');
        
        body { 
            font-family: 'Cairo', sans-serif;
            background: radial-gradient(circle at top right, #2d1b4e, #1a1a2e, #0f3460);
            min-height: 100vh;
            overflow-x: hidden;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .input-glow:focus {
            box-shadow: 0 0 20px rgba(139, 92, 246, 0.3);
        }

        /* أنيميشن خلفية متحركة */
        .circles { position: absolute; top: 0; left: 0; width: 100%; height: 100%; overflow: hidden; z-index: -1; }
        .circles li { position: absolute; display: block; list-style: none; width: 20px; height: 20px; background: rgba(255, 255, 255, 0.05); animation: animate 25s linear infinite; bottom: -150px; }
        @keyframes animate { 
            0% { transform: translateY(0) rotate(0deg); opacity: 1; border-radius: 0; }
            100% { transform: translateY(-1000px) rotate(720deg); opacity: 0; border-radius: 50%; }
        }
    </style>
</head>
<body class="flex items-center justify-center p-6">

    <ul class="circles">
        <li style="left: 25%; width: 80px; height: 80px; animation-delay: 0s;"></li>
        <li style="left: 10%; width: 20px; height: 20px; animation-delay: 2s; animation-duration: 12s;"></li>
        <li style="left: 70%; width: 20px; height: 20px; animation-delay: 4s;"></li>
        <li style="left: 40%; width: 60px; height: 60px; animation-delay: 0s; animation-duration: 18s;"></li>
    </ul>

    <div class="glass-card w-full max-w-xl rounded-[2rem] p-10 animate__animated animate__fadeInDown">
        <div class="text-center mb-8">
            <div class="inline-block p-4 rounded-full bg-gradient-to-tr from-purple-600 to-blue-500 mb-4 shadow-lg shadow-purple-500/30">
                <i class="fas fa-bolt text-3xl text-white"></i>
            </div>
            <h1 class="text-4xl font-extrabold text-white mb-2 tracking-tight">تيك داون <span class="text-purple-400">PRO</span></h1>
            <p class="text-gray-400 font-medium">حمل فيديوهاتك المفضلة بلمحة بصر</p>
        </div>

        <div class="space-y-6">
            <div class="relative group">
                <input type="text" id="videoUrl" 
                       class="w-full p-5 bg-black/20 rounded-2xl border border-white/10 text-white outline-none transition-all input-glow text-center placeholder-gray-500 group-hover:border-purple-500/50" 
                       placeholder="صق رابط الفيديو هنا...">
                <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none">
                    <i class="fas fa-link text-purple-500 opacity-50"></i>
                </div>
            </div>

            <button onclick="processDownload()" id="mainBtn" 
                    class="w-full bg-gradient-to-r from-purple-600 via-indigo-600 to-blue-600 text-white font-bold py-5 rounded-2xl shadow-xl hover:shadow-purple-500/40 transform transition-all hover:-translate-y-1 active:scale-95 flex items-center justify-center space-x-3 space-x-reverse">
                <span id="btnText">تحميل الآن</span>
                <i id="btnIcon" class="fas fa-arrow-down"></i>
            </button>
        </div>

        <div id="resultBox" class="mt-8 hidden animate__animated animate__zoomIn">
            <div class="p-1 rounded-2xl bg-gradient-to-r from-green-400 to-blue-500">
                <div class="bg-[#1a1a2e] rounded-xl p-6 text-center">
                    <p class="text-green-400 font-bold mb-4">جاهز للتحميل بدقة عالية!</p>
                    <a id="downloadLink" href="#" target="_blank" 
                       class="inline-block bg-white text-black px-10 py-3 rounded-full font-bold hover:bg-gray-200 transition-colors">
                        اضغط هنا للحفظ <i class="fas fa-file-download mr-2"></i>
                    </a>
                </div>
            </div>
        </div>

        <div id="loader" class="mt-6 hidden flex-col items-center">
            <div class="w-12 h-12 border-4 border-purple-500 border-t-transparent rounded-full animate-spin"></div>
            <p class="text-purple-400 mt-3 text-sm">جاري سحب الفيديو من السيرفر...</p>
        </div>
    </div>

    <script>
        async function processDownload() {
            const url = document.getElementById('videoUrl').value;
            const mainBtn = document.getElementById('mainBtn');
            const btnText = document.getElementById('btnText');
            const loader = document.getElementById('loader');
            const resultBox = document.getElementById('resultBox');

            if (!url.includes('tiktok.com') && !url.includes('instagram.com')) {
                alert('يرجى إدخال رابط تيك توك أو إنستغرام صحيح');
                return;
            }

            // بداية الحركات
            mainBtn.disabled = true;
            btnText.innerText = "جاري المعالجة...";
            loader.classList.remove('hidden');
            resultBox.classList.add('hidden');

            try {
                const response = await fetch('api.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                    body: 'url=' + encodeURIComponent(url)
                });
                
                const data = await response.json();

                if (data.success) {
                    document.getElementById('downloadLink').href = data.link;
                    resultBox.classList.remove('hidden');
                } else {
                    alert('تعذر جلب الفيديو، تأكد من أن الحساب عام وليس خاصاً.');
                }
            } catch (error) {
                alert('خطأ في السيرفر، حاول مرة أخرى');
            } finally {
                mainBtn.disabled = false;
                btnText.innerText = "تحميل الآن";
                loader.classList.add('hidden');
            }
        }
    </script>
</body>
</html>
