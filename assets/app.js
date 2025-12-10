document.addEventListener("DOMContentLoaded", () => {
    const playBtn   = document.getElementById("play-btn");
    const workLayer = document.getElementById("work-layer");
    const startBtn  = document.getElementById("start-btn");
    const stopBtn   = document.getElementById("stop-btn");
    const reloadBtn = document.getElementById("reload-btn");
    const closeBtn  = document.getElementById("close-btn");
    const msgBox    = document.getElementById("controls-messages");
    const tableBox  = document.getElementById("events-table-container");
    const animBox   = document.getElementById("anim");
    const canvas    = document.getElementById("anim-canvas");
    const ctx       = canvas ? canvas.getContext("2d") : null;

    let events = [];
    let animTimer = null;
    let x = 0, y = 0;
    let dx = 0, dy = 0;
    const size = 10;
    let eventId = 1;
    let isRunning = false;
    let isOutOfAnim = false;

    let texturePattern = null;
    if (ctx) {
        const img = new Image();
        img.src = "assets/anim_texture.png";
        img.onload = () => {
            texturePattern = ctx.createPattern(img, "repeat");
            drawFrame();
        };
    }


    function loadLocalEvents() {
        try {
            const raw = localStorage.getItem("animEventsV9");
            events = raw ? JSON.parse(raw) : [];
        } catch (e) {
            events = [];
        }

        let maxId = 0;
        for (const ev of events) {
            if (typeof ev.id === "number" && ev.id > maxId) {
                maxId = ev.id;
            }
        }
        eventId = maxId + 1;
    }

    function saveLocalEvents() {
        localStorage.setItem("animEventsV9", JSON.stringify(events));
    }

    function nowTime() {
        const d = new Date();
        return d.toLocaleTimeString();
    }

    function addMessage(text) {
        if (!msgBox) return;
        const p = document.createElement("p");
        p.textContent = text;
        msgBox.appendChild(p);
        msgBox.scrollTop = msgBox.scrollHeight;
    }


    function logEvent(type, message) {
        const ev = {
            id: eventId++,
            time: nowTime(),
            type: type,
            message: message || type,
        };

        events.push(ev);
        saveLocalEvents();
        addMessage(ev.time + " — " + ev.message);

        fetch("save_events.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(ev),
        }).catch(() => {});
    }

    async function sendBatchToServer() {
        try {
            await fetch("save_events_method2.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify(events),
            });
        } catch (e) {
        }
    }


    function resizeCanvas() {
        if (!canvas || !animBox || !ctx) return;
        const rect = animBox.getBoundingClientRect();
        canvas.width  = rect.width  - 10;
        canvas.height = rect.height - 10;
    }

    function resetAnim() {
        resizeCanvas();
        x = canvas.width - size;
        y = 0;

        const angle = (Math.random() * 0.5 + 0.25) * Math.PI;
        const speed = 3;
        dx = speed * Math.cos(angle);
        dy = speed * Math.sin(angle);

        isOutOfAnim = false;
        drawFrame();
    }

    function updateButtons() {
        if (!startBtn || !stopBtn || !reloadBtn) return;

        if (isOutOfAnim) {
            startBtn.hidden  = true;
            stopBtn.hidden   = true;
            reloadBtn.hidden = false;
        } else if (isRunning) {
            startBtn.hidden  = true;
            stopBtn.hidden   = false;
            reloadBtn.hidden = true;
        } else {
            startBtn.hidden  = false;
            stopBtn.hidden   = true;
            reloadBtn.hidden = true;
        }
    }


    function drawFrame() {
        if (!ctx || !canvas) return;

        ctx.clearRect(0, 0, canvas.width, canvas.height);

        if (texturePattern) {
            ctx.fillStyle = texturePattern;
        } else {
            ctx.fillStyle = "#f0f0f0";
        }
        ctx.fillRect(0, 0, canvas.width, canvas.height);

        if (!isOutOfAnim) {
            ctx.fillStyle = "green";
            ctx.fillRect(x, y, size, size);
        }
    }

    function step() {
        if (isOutOfAnim || !canvas) return;

        logEvent("move", "крок квадрата");

        x += dx;
        y += dy;

        let bounced = false;

        if (x + size >= canvas.width) {
            x = canvas.width - size;
            dx = -dx;
            bounced = true;
            logEvent("hit-right", "дотик правої стінки");
        }

        if (y + size >= canvas.height) {
            y = canvas.height - size;
            dy = -dy;
            bounced = true;
            logEvent("hit-bottom", "дотик нижньої стінки");
        }

        if (y <= 0 && dy < 0) {
            y = 0;
            dy = -dy;
            bounced = true;
            logEvent("hit-top", "дотик верхньої стінки");
        }

        if (x + size < 0) {
            isOutOfAnim = true;
            isRunning   = false;
            stopAnim();
            updateButtons();
            logEvent("out-of-anim", "квадрат вийшов за межі anim");
        }

        drawFrame();
    }

    function startAnim() {
        if (animTimer !== null || isOutOfAnim) return;
        animTimer = setInterval(step, 30);
    }

    function stopAnim() {
        if (animTimer !== null) {
            clearInterval(animTimer);
            animTimer = null;
        }
    }


    async function buildEventsTable() {
        let serverEvents = [];
        try {
            const res = await fetch("get_events.php");
            if (res.ok) {
                serverEvents = await res.json();
            }
        } catch (e) {
            serverEvents = [];
        }

        if (!tableBox) return;
        tableBox.innerHTML = "";

        const maxLen = Math.max(events.length, serverEvents.length);
        if (maxLen === 0) {
            tableBox.textContent = "Подій не зафіксовано.";
            return;
        }

        const table = document.createElement("table");
        const thead = document.createElement("thead");
        const headRow = document.createElement("tr");
        ["#", "LocalStorage", "Server"].forEach((h) => {
            const th = document.createElement("th");
            th.textContent = h;
            headRow.appendChild(th);
        });
        thead.appendChild(headRow);
        table.appendChild(thead);

        const tbody = document.createElement("tbody");

        for (let i = 0; i < maxLen; i++) {
            const tr = document.createElement("tr");

            const localEv  = events[i];
            const serverEv = serverEvents[i];

            let localText = "";
            if (localEv) {
                localText =
                    (localEv.time || "") +
                    " — " +
                    (localEv.message || localEv.type || "");
            }

            let srvText = "";
            if (serverEv) {
                const t =
                    serverEv.time_server ||
                    serverEv.time_client ||
                    serverEv.time ||
                    "";
                srvText = t + " — " + (serverEv.message || serverEv.type || "");
            }

            [i + 1, localText, srvText].forEach((val) => {
                const td = document.createElement("td");
                td.textContent = val;
                tr.appendChild(td);
            });

            tbody.appendChild(tr);
        }

        table.appendChild(tbody);
        tableBox.appendChild(table);
    }


    loadLocalEvents();
    updateButtons();

    window.addEventListener("resize", () => {
        if (
            !workLayer.classList.contains("hidden") &&
            !isRunning &&
            !isOutOfAnim
        ) {
            resetAnim();
            updateButtons();
        }
    });

    if (playBtn) {
        playBtn.addEventListener("click", () => {
            workLayer.classList.remove("hidden");
            resetAnim();
            updateButtons();
            logEvent("open", "відкрито work");
        });
    }
    if (startBtn) {
        startBtn.addEventListener("click", () => {
            if (isOutOfAnim) return;
            logEvent("start", "квадрат стартує");
            isRunning = true;
            startAnim();
            updateButtons();
        });
    }

    if (stopBtn) {
        stopBtn.addEventListener("click", () => {
            logEvent("stop", "квадрат зупинено");
            isRunning = false;
            stopAnim();
            updateButtons();
        });
    }

    if (reloadBtn) {
        reloadBtn.addEventListener("click", () => {
            logEvent("reload", "квадрат повернено на початок");
            isRunning   = false;
            isOutOfAnim = false;
            stopAnim();
            resetAnim();
            updateButtons();
        });
    }

    if (closeBtn) {
        closeBtn.addEventListener("click", async () => {
            logEvent("close", "закрито work");
            isRunning = false;
            stopAnim();
            workLayer.classList.add("hidden");

            await sendBatchToServer();

            await buildEventsTable();
        });
    }
});
