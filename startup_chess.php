<?php
include "header.php";
?>
<br><br><br><br><br><br><br>
<!-- Chess Challenge Game Section -->
<div class="container my-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            <div class="game-container shadow-lg rounded-4 p-3"
                 style="background:linear-gradient(135deg,#1f1f2e,#2d3436); border:3px solid #e67e22;">

                <!-- MAIN LAYOUT -->
                <div class="game-layout d-flex justify-content-between align-items-center flex-wrap gap-3">

                    <!-- LEFT PANEL -->
                    <div class="side-panel text-center text-lg-start"
                         style="flex:1; min-width:180px; color:white;">

                        <div class="score-box mb-2 p-2 rounded-4"
                             style="background:rgba(255,255,255,0.08);">
                            <div style="font-size:0.9rem;text-align:center;">النقاط</div>
                            <div id="score-live" style="font-size:1.6rem; font-weight:bold; color:#f1c40f;text-align:center;">0</div>
                        </div>

                        <div class="score-box mb-2 p-2 rounded-4"
                             style="background:rgba(255,255,255,0.08);">
                            <div style="font-size:0.85rem;text-align:center;">أفضل نتيجة</div>
                            <div id="high-score" style="font-size:1.3rem; font-weight:bold; color:#2ecc71;text-align:center;">0</div>
                        </div>

                        <div class="target-box text-center mt-3">
                            <div style="font-size:0.85rem; color:#ddd; margin-bottom:6px;">المربع المطلوب</div>
                            <div id="target-cell"
                                 style="font-size:1.7rem; font-weight:bold;
                                 color:#fff; background:linear-gradient(135deg,#e67e22,#d35400);
                                 padding:8px 18px; border-radius:14px;
                                 display:inline-block; min-width:75px;
                                 box-shadow:0 4px 12px rgba(0,0,0,0.4);">
                                ?
                            </div>
                        </div>
                    </div>

                    <!-- CENTER BOARD -->
                    <div style="flex:2; display:flex; justify-content:center;">
                        <div id="chessboard" class="board"></div>
                    </div>

                    <!-- RIGHT PANEL -->
                    <div class="side-panel text-center text-lg-end"
                         style="flex:0.8; min-width:150px; color:white; display:flex; flex-direction:column; align-items:flex-end;">

                        <button onclick="startGame();$(this).hide();$('#re-btn').show();" class="start-btn">
                            ابدأ التحدي
                        </button>
                        <button id="re-btn" onclick="location.reload()" class="btn btn-light" style="display:none;">
                            اعادة مرة اخرى
                        </button>

                        <!-- زر عرض الحل المضاف حديثاً -->
                        <button onclick="showHint()" class="start-btn hint-btn" style="background:linear-gradient(135deg,#3498db,#2980b9); margin-top:10px;">
                            عرض الحل
                        </button>

                        <p id="feedback"
                           style="margin-top:16px; font-size:1rem; font-weight:bold; min-height:40px;">
                            اضغط ابدأ
                        </p>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<style>
/* BOARD - smaller size */
.board{
    display:grid;
    grid-template-columns:repeat(8,52px);
    grid-template-rows:repeat(8,52px);
    border:6px solid #5d4037;
    border-radius:10px;
    overflow:hidden;
    box-shadow:0 8px 20px rgba(0,0,0,0.5);
}

.white { background:#f0d9b5; }
.black { background:#b58863; }

.cell {
    width:52px;
    height:52px;
    cursor:pointer;
    transition:0.12s;
}

.cell:hover {
    filter:brightness(1.12);
    transform:scale(0.97);
}

/* الكلاس الخاص بتمييز المربع عند المساعدة */
.hint-highlight {
    background-color: #3498db !important;
    box-shadow: inset 0 0 10px #000;
}

/* BUTTONS */
.start-btn{
    padding:10px 22px;
    font-size:1rem;
    background:linear-gradient(135deg,#27ae60,#1e8449);
    color:white;
    border:none;
    border-radius:10px;
    font-weight:bold;
    cursor:pointer;
    box-shadow:0 5px 12px rgba(0,0,0,0.3);
    transition:0.2s;
    width: 100%; /* لتوحيد حجم الأزرار في القائمة الجانبية */
}

.start-btn:hover{
    transform:translateY(-2px);
    filter:brightness(1.08);
}

/* MOBILE responsive */
@media (max-width: 992px) {
    .game-layout{
        flex-direction:column;
        text-align:center !important;
    }

    .side-panel{
        text-align:center !important;
        align-items:center !important;
    }
    
    .start-btn {
        margin-top: 5px;
        max-width: 200px;
    }
}

@media (max-width: 768px) {
    .board{
        grid-template-columns:repeat(8,38px);
        grid-template-rows:repeat(8,38px);
        border-width:4px;
    }

    .cell{
        width:38px;
        height:38px;
    }

    #target-cell{
        font-size:1.4rem !important;
        padding:6px 14px !important;
        min-width:60px;
    }
}

@media (max-width: 550px) {
    .board{
        grid-template-columns:repeat(8,32px);
        grid-template-rows:repeat(8,32px);
    }
    
    .cell{
        width:32px;
        height:32px;
    }
}
</style>

<script>
const board = document.getElementById('chessboard');
const targetDisplay = document.getElementById('target-cell');
const feedback = document.getElementById('feedback');

const files = ['A','B','C','D','E','F','G','H'];
const ranks = ['8','7','6','5','4','3','2','1'];

let currentTarget = "";
let score = 0;

// دالة لإنشاء البورد مع إضافة "id" لكل خلية لسهولة الوصول إليها
function createBoard() {
    board.innerHTML = "";
    for (let r = 0; r < 8; r++) {
        for (let f = 0; f < 8; f++) {
            const cell = document.createElement('div');
            const isWhite = (r + f) % 2 === 0;
            const name = files[f] + ranks[r];

            cell.className = `cell ${isWhite ? 'white' : 'black'}`;
            cell.id = "cell-" + name; // إضافة ID فريد لكل مربع
            cell.onclick = () => checkClick(name);

            board.appendChild(cell);
        }
    }
    loadHighScore();
}

function setRandomTarget() {
    currentTarget =
        files[Math.floor(Math.random()*8)] +
        ranks[Math.floor(Math.random()*8)];

    targetDisplay.innerText = currentTarget;
}

// دالة عرض الحل (المساعدة)
function showHint() {
    if (!currentTarget) return;
    
    const correctCell = document.getElementById("cell-" + currentTarget);
    if (correctCell) {
        correctCell.classList.add('hint-highlight');
        // إزالة التمييز بعد 800 مللي ثانية
        setTimeout(() => {
            correctCell.classList.remove('hint-highlight');
        }, 800);
    }
}

function checkClick(clicked) {
    if (!currentTarget) return;

    if (clicked === currentTarget) {
        score++;
        feedback.innerText = "ممتاز ✔";
        feedback.style.color = "#2ecc71";
        setRandomTarget();
    } else {
        score = 0;
        feedback.innerText = "خطأ ❌";
        feedback.style.color = "#e74c3c";
    }

    document.getElementById("score-live").innerText = score;
    updateHighScore();
}

function updateHighScore() {
    let high = getCookie("high") || 0;
    if (score > high) {
        setCookie("high", score, 30);
        high = score;
    }
    document.getElementById("high-score").innerText = high;
}

function setCookie(n,v,d){
    const date = new Date();
    date.setTime(date.getTime() + d*86400000);
    document.cookie = n+"="+v+";expires="+date.toUTCString()+";path=/";
}

function getCookie(n){
    const v = "; "+document.cookie;
    const p = v.split("; "+n+"=");
    if(p.length==2) return p.pop().split(";").shift();
}

function loadHighScore(){
    document.getElementById("high-score").innerText = getCookie("high") || 0;
}

function startGame(){
    score = 0;
    document.getElementById("score-live").innerText = 0;
    feedback.innerText = "ابدأ!";
    feedback.style.color = "#f1c40f";
    setRandomTarget();
}

createBoard();
</script>

<?php include "footer.php"; ?>
