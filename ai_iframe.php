<?php
include "header.php";

if($_SESSION['account_type'] != 1 && $_SESSION['account_type'] != 2)
{
    $return_data['head'] = "error";
    $return_data['body'] = "خطأ في الجلسة";
    echo json_encode($return_data);
    exit();
}
?>


    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/chess.js/0.10.3/chess.min.js"></script>
    <style>
        :root { --bg: #fff; --card: #262421; --green: #629924; --blue: #4096ee; --orange: #ff9800; --red: #f44336; }
        body { direction:rtl;font-family: 'Segoe UI', Tahoma, sans-serif; background: var(--bg); color: #fff; margin: 0; padding: 20px; }
        .main-layout { display: grid; grid-template-columns: 1fr 350px; gap: 20px; max-width: 1200px; margin: auto; }
        .panel { background: var(--card); padding: 20px; border-radius: 12px; border: 1px solid #333; }
        textarea { width: 100%; height: 80px; background: #111; color: #0f0; border: 1px solid #444; padding: 10px; border-radius: 8px; direction: ltr; resize: none; }
        button { background: var(--green); color: white; border: none; padding: 15px; width: 100%; border-radius: 8px; font-weight: bold; cursor: pointer; margin: 10px 0; font-size: 1.1em; }
        button:disabled { background: #444; cursor: not-allowed; }
        
        /* شريط التقدم */
        #progress-container { width: 100%; background: #111; height: 8px; border-radius: 4px; margin: 10px 0; display: none; }
        #progress-bar { width: 0%; height: 100%; background: var(--green); transition: width 0.3s; }

        /* بطاقات اللاعبين */
        .player-card { background: #2a2825; padding: 15px; border-radius: 10px; margin-bottom: 20px; border-right: 5px solid var(--green); }
        .stat-line { display: flex; justify-content: space-between; margin-bottom: 8px; border-bottom: 1px solid #383531; padding-bottom: 4px; }
        .accuracy-box { text-align: center; margin-top: 15px; }
        .accuracy-num { font-size: 2.5em; font-weight: 900; color: #fff; }
        
        .c-blue { color: var(--blue); } .c-orange { color: var(--orange); } .c-red { color: var(--red); }
        #log { height: 150px; overflow-y: auto; background: #000; padding: 10px; border-radius: 5px; font-family: monospace; font-size: 12px; margin-top: 15px; color: #888; }
        canvas { background: #1a1917; border-radius: 8px; padding: 10px; margin-top: 10px; }
    </style>


<br><br><br><br><br><br>

<div class="main-layout">
    <div class="right-col">
        <div class="panel">
            <h2 style="margin:0;font-size:1.3em;color:#fff !important;">تحليل المباراة</h2>
            <br>
            <!--p style="font-size: 0.9em; color: #888;">يعمل الآن عبر محرك Stockfish 10 المحلي</p-->
            
            <textarea id="pgnInput" placeholder="الصق PGN هنا..."></textarea>
            <button id="startBtn" onclick="runFullAnalysis()">بدء التحليل الشامل</button>
            
            <div id="progress-container"><div id="progress-bar"></div></div>
            <div id="status" style="text-align:center; color: var(--orange); margin: 5px 0;"></div>
            
            <canvas id="mainChart"></canvas>
            <div id="log">-- سجل عمليات المحرك --</div>
        </div>
    </div>

    <div class="panel" id="statsOutput">
        <div style="text-align: center; padding: 100px; color: #666;">انتظار إدخال المباراة...</div>
    </div>
</div>

<script>
let stockfish;
let chart;

// تشغيل المحرك فور تحميل الصفحة
try {
    stockfish = new Worker('stockfish.js');
    stockfish.postMessage('uci');
    stockfish.onmessage = (e) => {
        if(e.data === 'uciok') document.getElementById('log').innerHTML += "<div>[System] المحرك جاهز ومتصل.</div>";
    };
} catch(e) {
    document.getElementById('log').innerHTML += `<div style="color:red">[Error] فشل تحميل المحرك: تأكد من وجود ملف stockfish.js بجانب الصفحة.</div>`;
}

function getEvaluation(fen) {
    return new Promise(resolve => {
        stockfish.postMessage(`position fen ${fen}`);
        stockfish.postMessage('go depth 12'); // عمق متوازن للدقة والسرعة 12 وممكن يكون 18
        
        const listener = (e) => {
            if (e.data.includes('score cp')) {
                const match = e.data.match(/score cp (-?\d+)/);
                if (match) {
                    stockfish.removeEventListener('message', listener);
                    resolve(parseInt(match[1]) / 100);
                }
            } else if (e.data.includes('score mate')) {
                const match = e.data.match(/score mate (-?\d+)/);
                stockfish.removeEventListener('message', listener);
                resolve(match[1] > 0 ? 12 : -12); // قيمة افتراضية للمات
            }
        };
        stockfish.addEventListener('message', listener);
    });
}

async function runFullAnalysis() {
    const chess = new Chess();
    const pgn = document.getElementById('pgnInput').value;
    if (!chess.load_pgn(pgn)) return alert("الـ PGN غير صحيح!");

    const history = chess.history();
    const startBtn = document.getElementById('startBtn');
    const progressBar = document.getElementById('progress-bar');
    const progressContainer = document.getElementById('progress-container');
    
    // تجهيز الواجهة
    startBtn.disabled = true;
    progressContainer.style.display = 'block';
    let stats = { 
        w: { in:0, mis:0, blu:0, loss:0, n:0 }, 
        b: { in:0, mis:0, blu:0, loss:0, n:0 } 
    };
    let evals = [0.2], labels = ['Start'], prevEval = 0.2;

    chess.reset();
    for (let i = 0; i < history.length; i++) {
        document.getElementById('status').innerText = `جاري تحليل النقلة ${i+1} من ${history.length}...`;
        chess.move(history[i]);
        
        const currentEval = await getEvaluation(chess.fen());
        
        // حساب خسارة الأفضلية
        let diff = (i % 2 === 0) ? (prevEval - currentEval) : (currentEval - prevEval);
        diff = Math.max(0, diff);

        let p = (i % 2 === 0) ? stats.w : stats.b;
        p.loss += diff; p.n++;

        if (diff >= 2.5) p.blu++;
        else if (diff >= 1.2) p.mis++;
        else if (diff >= 0.5) p.in++;

        evals.push(currentEval);
        labels.push(i + 1);
        prevEval = currentEval;

        // تحديث حي للرسم والتقدم
        progressBar.style.width = ((i + 1) / history.length * 100) + "%";
        renderStatsUI(stats);
        updateChart(labels, evals);
    }

    document.getElementById('status').innerText = "تم التحليل بنجاح ✅";
    startBtn.disabled = false;
}

function renderStatsUI(s) {
    const calc = (p) => {
        let acpl = Math.round((p.loss / p.n) * 100) || 0;
        // معادلة الدقة اللوغاريتمية
        let acc = Math.max(0, Math.min(100, 103.1668 * Math.exp(-0.0438 * (acpl/10)) - 3.1668)).toFixed(1);
        return { acpl, acc };
    };
    const w = calc(s.w), b = calc(s.b);

    document.getElementById('statsOutput').innerHTML = `
        ${getPlayerHTML("⚪ <span style='color:white;'>الأبيض</span>", s.w, w, "var(--green)")}
        ${getPlayerHTML("⚫ الأسود", s.b, b, "#888")}
    `;
}

function getPlayerHTML(name, s, c, border) {
    return `
        <div class="player-card" style="border-right-color: ${border}">
            <h3>${name}</h3>
            <div class="stat-line"><span>عدم دقة</span><b class="c-blue">${s.in}</b></div>
            <div class="stat-line"><span>أخطاء</span><b class="c-orange">${s.mis}</b></div>
            <div class="stat-line"><span>هفوات</span><b class="c-red">${s.blu}</b></div>
            <div class="stat-line"><span>متوسط السنتيباون</span><b>${c.acpl}</b></div>
            <div class="accuracy-box">
                <div class="accuracy-num">${c.acc}%</div>
                <div style="color:#888; font-size:0.8em">الدقة الكلية</div>
            </div>
        </div>`;
}

function updateChart(l, d) {
    if (chart) chart.destroy();
    chart = new Chart(document.getElementById('mainChart'), {
        type: 'line',
        data: {
            labels: l,
            datasets: [{
                label: 'التقييم',
                data: d,
                borderColor: '#629924',
                backgroundColor: 'rgba(98, 153, 36, 0.1)',
                fill: true,
                tension: 0.3,
                pointRadius: 0
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { x: { display: false }, y: { grid: { color: '#333' } } }
        }
    });
}
</script>


<?php
include "footer.php";
?>
