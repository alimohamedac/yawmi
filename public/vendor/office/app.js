/* ===========================================================
   يومي — المكتب  |  app.js
   الجزء الأول: العالم والرسم (أرضية، حيطة، أثاث)
   =========================================================== */
(function () {
  "use strict";

  /* ---------------- أبعاد العالم ---------------- */
  const W = 800, H = 480;
  const TILE = 16;
  const COLS = W / TILE;   // 50
  const ROWS = H / TILE;   // 30

  const WALL_TOP = 26;
  const FLOOR = { x0: 8, y0: WALL_TOP, x1: 792, y1: 474 };

  /* ---------------- لوحة الألوان ---------------- */
  const C = {
    floorA: "#c68856", floorB: "#cf9160", floorC: "#bf7d4c",
    seam: "#a86b43", grain: "rgba(90,48,20,.12)",
    wall: "#6d4a42", wallHi: "#8a5f54", wallLo: "#4a3228",
    trim: "#3d2a24",
    deskTop: "#e6cba4", deskHi: "#f4e0c1", deskLo: "#c3a074", deskEdge: "#8a6440",
    metal: "#6b7280", metalDk: "#414a56",
    bezel: "#2b2b35", bezelHi: "#3d3d4a",
    leaf: "#4e8c4a", leafDk: "#356630", leafLt: "#7bb85e",
    pot: "#b5643f", potDk: "#8c4a2c",
    sofa: "#c25a44", sofaDk: "#a8432f", sofaLt: "#d97456", sofaHi: "#e89173",
    rug: "#2e5f66", rug2: "#38737c", rugLt: "#4f939b", rugEdge: "#8fc4c8",
    felt: "#2f6b4f", feltDk: "#245540", rail: "#8a5a34", railLt: "#a9743f",
    glass: "rgba(150,210,232,.28)", glassEdge: "#8cc6da", glassHi: "#d6f2ff",
    carpet: "#3d4a5e", carpet2: "#45536a",
    wood: "#c78a56", woodDk: "#9a6538",
    cream: "#f6e6cf", paper: "#f0e2c8",
    shadow: "rgba(20,10,6,.30)"
  };

  /* ---------------- أدوات ---------------- */
  function rect(g, x, y, w, h, c) {
    if (w <= 0 || h <= 0) return;
    g.fillStyle = c;
    g.fillRect(Math.round(x), Math.round(y), Math.round(w), Math.round(h));
  }
  function shadowBlob(g, cx, cy, rx, ry, alpha) {
    g.save();
    g.globalAlpha = alpha == null ? 0.26 : alpha;
    g.fillStyle = "#1a0f0a";
    g.beginPath();
    g.ellipse(cx, cy, rx, ry, 0, 0, Math.PI * 2);
    g.fill();
    g.restore();
  }
  function mulberry32(a) {
    return function () {
      a |= 0; a = (a + 0x6D2B79F5) | 0;
      let t = Math.imul(a ^ (a >>> 15), 1 | a);
      t = (t + Math.imul(t ^ (t >>> 7), 61 | t)) ^ t;
      return ((t ^ (t >>> 14)) >>> 0) / 4294967296;
    };
  }

  /* ---------------- تخطيط المكتب ---------------- */
  const DESK_W = 64, DESK_H = 26;
  const DESK_POS = [
    { x: 40, y: 68 }, { x: 128, y: 68 }, { x: 216, y: 68 }, { x: 304, y: 68 }, { x: 392, y: 68 },
    { x: 40, y: 154 }, { x: 128, y: 154 }, { x: 216, y: 154 }, { x: 304, y: 154 }, { x: 392, y: 154 }
  ];

  const MEET = { x: 524, y: 34, w: 262, h: 148 };
  const MEET_TABLE = { x: 600, y: 86, w: 112, h: 44 };

  const SOFA = { x: 62, y: 214, w: 136, h: 38 };
  const CTABLE = { x: 96, y: 278, w: 78, h: 26 };
  const COUNTER = { x: 218, y: 206, w: 96, h: 32 };
  const SHELF = { x: 118, y: 420, w: 92, h: 26 };
  const PONG = { x: 400, y: 244, w: 170, h: 72 };
  const POOL = { x: 516, y: 364, w: 230, h: 86 };
  const RUG = { x: 40, y: 210, w: 258, h: 132 };

  function seatOf(i) {
    const d = DESK_POS[i];
    return { x: d.x + 42, y: d.y + 1 };
  }
  function screenOf(i) {
    const d = DESK_POS[i];
    return { x: d.x + 6, y: d.y - 17, w: 25, h: 15 };
  }

  /* ---------------- الأرضية ---------------- */
  function drawFloor(g) {
    const rnd = mulberry32(1337);
    for (let y = FLOOR.y0; y < FLOOR.y1; y += 12) {
      let x = FLOOR.x0;
      while (x < FLOOR.x1) {
        const w = Math.min(FLOOR.x1 - x, 34 + Math.floor(rnd() * 58));
        const r = rnd();
        rect(g, x, y, w - 1, 11, r < 0.34 ? C.floorA : r < 0.68 ? C.floorB : C.floorC);
        if (rnd() < 0.45) rect(g, x + 4, y + 4, Math.max(3, (w * 0.42) | 0), 1, C.grain);
        if (rnd() < 0.3) rect(g, x + 2, y + 7, Math.max(3, (w * 0.3) | 0), 1, C.grain);
        rect(g, x + w - 1, y, 1, 11, C.seam);
        x += w;
      }
      rect(g, FLOOR.x0, y + 11, FLOOR.x1 - FLOOR.x0, 1, C.seam);
    }
    const grd = g.createLinearGradient(0, WALL_TOP, 0, WALL_TOP + 24);
    grd.addColorStop(0, "rgba(60,30,15,.30)");
    grd.addColorStop(1, "rgba(60,30,15,0)");
    g.fillStyle = grd;
    g.fillRect(FLOOR.x0, WALL_TOP, FLOOR.x1 - FLOOR.x0, 24);
  }

  /* ---------------- الحيطة ---------------- */
  function drawWindow(g, x, y, w, h) {
    rect(g, x - 3, y - 3, w + 6, h + 6, C.wallLo);
    rect(g, x - 3, y - 3, w + 6, 1, "#6b4a3a");
    rect(g, x, y, w, h, "#2b3853");
    const rnd = mulberry32(x);
    for (let i = 0; i < 9; i++) {
      const sx = x + 3 + Math.floor(rnd() * (w - 6));
      const sy = y + 2 + Math.floor(rnd() * (h - 10));
      rect(g, sx, sy, 1, 1, rnd() < 0.3 ? "#f6e6cf" : "#5d6f96");
    }
    rect(g, x + w - 15, y + 3, 5, 5, "#f6e6cf");
    rect(g, x + w - 14, y + 3, 4, 4, "#fdf6e3");
    rect(g, x, y + h - 9, 15, 9, "#1e2740");
    rect(g, x + 17, y + h - 13, 11, 13, "#232d49");
    rect(g, x + 30, y + h - 8, 15, 8, "#1e2740");
    rect(g, x + 47, y + h - 15, 13, 15, "#232d49");
    rect(g, x + 4, y + h - 6, 2, 2, "#f2c14a");
    rect(g, x + 20, y + h - 10, 2, 2, "#f2c14a");
    rect(g, x + 51, y + h - 12, 2, 2, "#e8a13a");
    rect(g, x + (w >> 1), y, 1, h, C.wallLo);
    rect(g, x + 2, y + 2, w - 4, 1, "rgba(255,255,255,.10)");
  }

  function drawWall(g) {
    rect(g, 0, 0, W, WALL_TOP, C.wall);
    rect(g, 0, 0, W, 4, C.wallHi);
    rect(g, 0, WALL_TOP - 4, W, 4, C.wallLo);
    rect(g, 0, WALL_TOP, W, 2, C.trim);

    const rnd = mulberry32(99);
    for (let x = 0; x < W; x += 46) {
      rect(g, x, 4, 1, WALL_TOP - 8, "rgba(0,0,0,.07)");
      if (rnd() < 0.4) rect(g, x + 6, 8 + Math.floor(rnd() * 8), 22, 1, "rgba(255,255,255,.05)");
    }

    drawWindow(g, 100, 6, 86, 15);
    drawWindow(g, 296, 6, 86, 15);
    drawWindow(g, 636, 6, 86, 15);

    /* ساعة */
    rect(g, 220, 5, 13, 13, C.wallLo);
    rect(g, 222, 7, 9, 9, C.cream);
    rect(g, 226, 9, 1, 4, "#3d2a24");
    rect(g, 227, 12, 3, 1, "#3d2a24");
    rect(g, 226, 7, 1, 2, "#c25a44");

    /* بوستر */
    rect(g, 414, 4, 32, 18, "#3d2a24");
    rect(g, 416, 6, 28, 14, "#f2a44a");
    rect(g, 418, 8, 24, 5, "#c25a44");
    rect(g, 418, 14, 15, 2, "#3d2a24");
    rect(g, 418, 17, 9, 1, "#3d2a24");

    /* لوحة صغيرة */
    rect(g, 494, 7, 18, 11, "#3d2a24");
    rect(g, 496, 9, 14, 7, "#e8e2d4");
    rect(g, 498, 11, 8, 1, "#a08a6a");

    /* حيطة شمال ويمين */
    rect(g, 0, WALL_TOP, 8, FLOOR.y1 - WALL_TOP, "#5c3d35");
    rect(g, 792, WALL_TOP, 8, FLOOR.y1 - WALL_TOP, "#5c3d35");
    rect(g, 6, WALL_TOP, 2, FLOOR.y1 - WALL_TOP, "rgba(0,0,0,.18)");
    rect(g, 792, WALL_TOP, 2, FLOOR.y1 - WALL_TOP, "rgba(0,0,0,.18)");
    rect(g, 0, 474, W, 6, C.wallLo);
  }

  /* ---------------- نباتات ---------------- */
  function drawPlant(g, x, y, s) {
    s = s || 1;
    const potW = 12 * s, potH = 9 * s;
    shadowBlob(g, x, y + 1, potW * 0.7, 3 * s, 0.22);
    rect(g, x - potW / 2, y - potH, potW, potH, C.pot);
    rect(g, x - potW / 2, y - potH, potW, 2, "#cf7a52");
    rect(g, x - potW / 2, y - 2, potW, 2, C.potDk);
    const leaves = [
      [0, -3, 7, 9], [-5, -6, 6, 7], [5, -6, 6, 7],
      [-2, -11, 6, 8], [3, -10, 5, 7], [-6, -1, 5, 6]
    ];
    for (let i = 0; i < leaves.length; i++) {
      const L = leaves[i];
      rect(g, x + L[0] * s - (L[2] * s) / 2, y - potH + L[1] * s, L[2] * s, L[3] * s, i % 2 ? C.leaf : C.leafDk);
    }
    rect(g, x - 1, y - potH - 11 * s, 2, 5 * s, C.leafLt);
    rect(g, x - 4 * s, y - potH - 9 * s, 3 * s, 2, C.leafLt);
  }

  /* ---------------- كرسي ---------------- */
  function drawChair(g, x, y, col, col2) {
    col = col || "#4a4a58";
    col2 = col2 || "#5b5b6c";
    rect(g, x, y, 24, 13, "#2b2b35");
    rect(g, x + 1, y + 1, 22, 10, col);
    rect(g, x + 3, y + 2, 18, 4, col2);
    rect(g, x + 3, y + 13, 3, 4, "#33333d");
    rect(g, x + 18, y + 13, 3, 4, "#33333d");
  }

  /* ---------------- مكتب + مونيتور ---------------- */
  function drawDesk(g, i) {
    const d = DESK_POS[i];
    const x = d.x, y = d.y;

    drawChair(g, x + 30, y - 18, "#4a4a58", "#5b5b6c");

    rect(g, x + 2, y + DESK_H + 3, DESK_W - 4, 4, "rgba(40,20,10,.16)");
    rect(g, x + 4, y + DESK_H - 2, 5, 9, C.metalDk);
    rect(g, x + DESK_W - 9, y + DESK_H - 2, 5, 9, C.metalDk);

    /* سطح المكتب */
    rect(g, x, y, DESK_W, DESK_H, C.deskTop);
    rect(g, x, y, DESK_W, 3, C.deskHi);
    rect(g, x, y + DESK_H - 5, DESK_W, 5, C.deskLo);
    rect(g, x, y, 1, DESK_H, C.deskEdge);
    rect(g, x + DESK_W - 1, y, 1, DESK_H, C.deskEdge);
    rect(g, x + 1, y + DESK_H - 1, DESK_W - 2, 1, C.deskEdge);
    /* عروق خشب */
    rect(g, x + 6, y + 14, 50, 1, "rgba(140,100,60,.16)");

    /* كيبورد قدام الشخص */
    rect(g, x + 30, y + 1, 20, 5, "#3b3b47");
    rect(g, x + 31, y + 2, 18, 3, "#525263");
    for (let k = 0; k < 6; k++) rect(g, x + 32 + k * 3, y + 2, 2, 1, "#33333d");

    /* أوراق */
    rect(g, x + 6, y + 12, 15, 10, "#fdf7ea");
    rect(g, x + 7, y + 14, 12, 1, "#c9b492");
    rect(g, x + 7, y + 16, 9, 1, "#c9b492");
    rect(g, x + 7, y + 18, 11, 1, "#c9b492");

    /* كوباية */
    rect(g, x + 55, y + 9, 5, 6, "#e2645a");
    rect(g, x + 56, y + 10, 3, 4, "#7a2f2a");
    rect(g, x + 60, y + 11, 2, 2, "#e2645a");

    /* مونيتور: البازل بس، الشاشة بتترسم في الطبقة المتحركة */
    const sx = x + 6, sy = y - 17, sw = 25, sh = 15;
    rect(g, sx - 3, sy + sh + 4, 31, 3, "rgba(0,0,0,.16)");
    rect(g, sx - 3, sy - 3, sw + 6, sh + 6, C.bezel);
    rect(g, sx - 3, sy - 3, sw + 6, 2, C.bezelHi);
    rect(g, sx - 2, sy - 2, sw + 4, 1, "#4a4a5c");
    rect(g, sx + sw / 2 - 4, sy + sh + 3, 8, 3, C.bezel);
    rect(g, sx + 4, sy + sh + 6, sw - 8, 2, C.metalDk);
    /* ستيكي نوتس */
    rect(g, sx + sw + 5, sy + 1, 7, 7, "#f2e05a");
    rect(g, sx + sw + 5, sy + 9, 7, 6, "#8bc46a");
    rect(g, sx + sw + 6, sy + 3, 5, 1, "rgba(0,0,0,.14)");
  }

  /* ---------------- كنبة ---------------- */
  function drawSofa(g) {
    const s = SOFA;
    shadowBlob(g, s.x + s.w / 2, s.y + s.h + 3, s.w / 2, 5, 0.22);
    rect(g, s.x + 6, s.y + s.h - 1, 6, 5, "#6b4a30");
    rect(g, s.x + s.w - 12, s.y + s.h - 1, 6, 5, "#6b4a30");
    /* ظهر */
    rect(g, s.x, s.y, s.w, 13, C.sofaDk);
    rect(g, s.x, s.y, s.w, 3, C.sofa);
    rect(g, s.x + 2, s.y + 5, s.w - 4, 1, "rgba(255,255,255,.10)");
    /* قاعدة */
    rect(g, s.x + 4, s.y + 13, s.w - 8, s.h - 15, C.sofa);
    /* كراسي */
    rect(g, s.x + 8, s.y + 14, 56, 20, C.sofaLt);
    rect(g, s.x + 72, s.y + 14, 56, 20, C.sofaLt);
    rect(g, s.x + 9, s.y + 15, 54, 3, C.sofaHi);
    rect(g, s.x + 73, s.y + 15, 54, 3, C.sofaHi);
    rect(g, s.x + 10, s.y + 30, 52, 3, C.sofaDk);
    rect(g, s.x + 74, s.y + 30, 52, 3, C.sofaDk);
    rect(g, s.x + 66, s.y + 13, 4, 21, C.sofaDk);
    /* مسندات */
    rect(g, s.x, s.y + 11, 8, s.h - 12, C.sofaDk);
    rect(g, s.x + s.w - 8, s.y + 11, 8, s.h - 12, C.sofaDk);
    rect(g, s.x, s.y + 11, 8, 2, C.sofa);
    rect(g, s.x + s.w - 8, s.y + 11, 8, 2, C.sofa);
    /* وسادة */
    rect(g, s.x + 13, s.y + 3, 13, 9, "#f2c14a");
    rect(g, s.x + 14, s.y + 4, 11, 7, "#f6d97a");
    rect(g, s.x + 15, s.y + 6, 9, 1, "rgba(255,255,255,.5)");
  }

  function drawCoffeeTable(g) {
    const t = CTABLE;
    shadowBlob(g, t.x + t.w / 2, t.y + t.h + 2, t.w / 2, 4, 0.22);
    rect(g, t.x + 3, t.y + t.h - 4, 4, 7, C.woodDk);
    rect(g, t.x + t.w - 7, t.y + t.h - 4, 4, 7, C.woodDk);
    rect(g, t.x, t.y, t.w, t.h, C.wood);
    rect(g, t.x, t.y, t.w, 3, "#dc9a63");
    rect(g, t.x, t.y + t.h - 3, t.w, 3, C.woodDk);
    rect(g, t.x + 1, t.y + 1, t.w - 2, 1, "rgba(255,255,255,.14)");
    rect(g, t.x + 8, t.y + 9, 18, 12, "#e2645a");
    rect(g, t.x + 10, t.y + 11, 14, 8, C.cream);
    rect(g, t.x + 11, t.y + 13, 12, 1, "#c9b492");
    rect(g, t.x + 34, t.y + 10, 5, 5, "#5fd0c2");
    rect(g, t.x + 44, t.y + 12, 5, 5, "#8bc46a");
  }

  function drawCounter(g) {
    const c = COUNTER;
    shadowBlob(g, c.x + c.w / 2, c.y + c.h + 3, c.w / 2, 4, 0.22);
    rect(g, c.x, c.y, c.w, c.h, "#b08a5e");
    rect(g, c.x, c.y, c.w, 7, "#e8e2d4");
    rect(g, c.x, c.y, c.w, 2, "#f6f1e6");
    rect(g, c.x, c.y + c.h - 5, c.w, 5, "#8a6440");
    rect(g, c.x, c.y, 1, c.h, "#8a6440");
    rect(g, c.x + c.w - 1, c.y, 1, c.h, "#8a6440");
    for (let i = 0; i < 4; i++) rect(g, c.x + 6 + i * 22, c.y + 12, 16, 1, "rgba(0,0,0,.08)");
    /* ماكينة القهوة */
    rect(g, c.x + 8, c.y - 19, 30, 21, "#3b3b47");
    rect(g, c.x + 9, c.y - 18, 28, 8, "#4d4d5c");
    rect(g, c.x + 12, c.y - 16, 8, 4, "#e2645a");
    rect(g, c.x + 22, c.y - 16, 8, 4, "#5fd0c2");
    rect(g, c.x + 17, c.y - 8, 10, 6, "#2b2b35");
    rect(g, c.x + 20, c.y - 2, 4, 3, C.cream);
    rect(g, c.x + 20, c.y - 1, 4, 1, "#8a5a34");
    /* كراسي بار */
    function stool(sx) {
      shadowBlob(g, sx, c.y + 44, 6, 2.5, 0.2);
      rect(g, sx - 1, c.y + 30, 2, 12, "#3b3b47");
      rect(g, sx - 6, c.y + 40, 12, 2, "#3b3b47");
      rect(g, sx - 6, c.y + 27, 12, 5, "#4d4d5c");
      rect(g, sx - 5, c.y + 28, 10, 3, "#6b6b7d");
    }
    stool(c.x + 20);
    stool(c.x + 76);
    /* كوبايات */
    rect(g, c.x + 50, c.y - 6, 6, 6, "#e8e2d4");
    rect(g, c.x + 58, c.y - 6, 6, 6, "#e8e2d4");
    rect(g, c.x + 66, c.y - 5, 5, 5, "#e8e2d4");
    rect(g, c.x + 78, c.y - 11, 8, 11, "#9fd6e8");
    rect(g, c.x + 79, c.y - 9, 6, 8, "#7a5a3a");
    rect(g, c.x + 78, c.y - 11, 8, 1, "#c8ecf6");
  }

  /* ---------------- بينج بونج ---------------- */
  function drawPingPong(g) {
    const t = PONG;
    shadowBlob(g, t.x + t.w / 2, t.y + t.h + 4, t.w / 2, 6, 0.24);
    rect(g, t.x + 12, t.y + t.h - 2, 6, 10, C.metalDk);
    rect(g, t.x + t.w - 18, t.y + t.h - 2, 6, 10, C.metalDk);
    rect(g, t.x, t.y, t.w, t.h, "#3f7a5a");
    rect(g, t.x, t.y, t.w, 3, "#529a72");
    rect(g, t.x, t.y + t.h - 4, t.w, 4, "#2f5c44");
    rect(g, t.x, t.y, t.w, 1, "#e8e2d4");
    rect(g, t.x, t.y + t.h - 1, t.w, 1, "#e8e2d4");
    rect(g, t.x, t.y, 1, t.h, "#e8e2d4");
    rect(g, t.x + t.w - 1, t.y, 1, t.h, "#e8e2d4");
    rect(g, t.x + 1, t.y + (t.h >> 1), t.w - 2, 1, "rgba(246,230,207,.45)");
    /* شبكة */
    rect(g, t.x + t.w / 2 - 1, t.y - 2, 2, t.h + 4, "#8a8a96");
    for (let i = 0; i < 7; i++) rect(g, t.x + t.w / 2 - 1, t.y - 1 + i * 11, 2, 6, "#f6e6cf");
    /* مضارب */
    rect(g, t.x + 26, t.y + 22, 9, 11, "#8a5a34");
    rect(g, t.x + 25, t.y + 21, 11, 9, "#e2645a");
    rect(g, t.x + 26, t.y + 22, 9, 7, "#f07d70");
    rect(g, t.x + t.w - 36, t.y + 36, 9, 11, "#3b6fa8");
    rect(g, t.x + t.w - 37, t.y + 35, 11, 9, "#4fa3d1");
    rect(g, t.x + t.w - 36, t.y + 36, 9, 7, "#6fc0e4");
  }

  /* ---------------- بلياردو ---------------- */
  function drawPool(g) {
    const t = POOL;
    shadowBlob(g, t.x + t.w / 2, t.y + t.h + 4, t.w / 2, 6, 0.26);
    rect(g, t.x + 14, t.y + t.h - 2, 8, 10, C.woodDk);
    rect(g, t.x + t.w - 22, t.y + t.h - 2, 8, 10, C.woodDk);
    rect(g, t.x, t.y, t.w, t.h, C.rail);
    rect(g, t.x, t.y, t.w, 3, C.railLt);
    rect(g, t.x, t.y + t.h - 3, t.w, 3, C.woodDk);
    rect(g, t.x, t.y, 1, t.h, C.woodDk);
    rect(g, t.x + t.w - 1, t.y, 1, t.h, C.woodDk);
    rect(g, t.x + 7, t.y + 7, t.w - 14, t.h - 14, C.felt);
    rect(g, t.x + 7, t.y + 7, t.w - 14, 2, "#3a7d5d");
    rect(g, t.x + 7, t.y + t.h - 9, t.w - 14, 2, C.feltDk);
    /* جيوب */
    const pk = [[t.x + 9, t.y + 9], [t.x + t.w / 2, t.y + 8], [t.x + t.w - 11, t.y + 9],
    [t.x + 9, t.y + t.h - 11], [t.x + t.w / 2, t.y + t.h - 10], [t.x + t.w - 11, t.y + t.h - 11]];
    for (let i = 0; i < pk.length; i++) rect(g, pk[i][0] - 3, pk[i][1] - 3, 7, 7, "#1b1416");
    /* نقاط على الإطار */
    for (let i = 1; i < 5; i++) {
      rect(g, t.x + 8 + i * ((t.w - 16) / 5), t.y + 2, 1, 1, "#f6e6cf");
      rect(g, t.x + 8 + i * ((t.w - 16) / 5), t.y + t.h - 3, 1, 1, "#f6e6cf");
    }
    /* كرات */
    const balls = ["#f2c14a", "#3b6fa8", "#e2645a", "#a98be0", "#8bc46a", "#2b2b35", "#f6a04a"];
    for (let i = 0; i < 7; i++) {
      const bx = t.x + 40 + (i % 4) * 9 + (i > 3 ? 4 : 0);
      const by = t.y + 30 + Math.floor(i / 4) * 9;
      rect(g, bx, by, 5, 5, balls[i]);
      rect(g, bx, by, 2, 1, "rgba(255,255,255,.5)");
      rect(g, bx, by + 4, 5, 1, "rgba(0,0,0,.25)");
    }
    /* كورة بيضا + عصاية */
    rect(g, t.x + 30, t.y + 46, 5, 5, "#f6e6cf");
    rect(g, t.x + 31, t.y + 47, 2, 1, "rgba(255,255,255,.9)");
    rect(g, t.x + 150, t.y + 24, 44, 2, "#c9a06a");
    rect(g, t.x + 194, t.y + 24, 8, 2, "#3b3b47");
  }

  /* ---------------- سجادة ---------------- */
  function drawRug(g) {
    const r = RUG;
    rect(g, r.x, r.y, r.w, r.h, C.rug);
    rect(g, r.x + 2, r.y + 2, r.w - 4, r.h - 4, C.rug2);
    rect(g, r.x + 8, r.y + 8, r.w - 16, r.h - 16, C.rug);
    rect(g, r.x + 3, r.y + 3, r.w - 6, 1, C.rugEdge);
    rect(g, r.x + 3, r.y + r.h - 4, r.w - 6, 1, C.rugEdge);
    for (let y = r.y + 22; y < r.y + r.h - 16; y += 24) {
      for (let x = r.x + 22; x < r.x + r.w - 16; x += 24) {
        rect(g, x, y, 3, 3, C.rugLt);
        rect(g, x + 1, y + 1, 1, 1, "#9ed3d6");
      }
    }
  }

  /* ---------------- غرفة الاجتماعات ---------------- */
  function drawMeeting(g) {
    const m = MEET;
    /* سجادة أرضية */
    rect(g, m.x, m.y, m.w, m.h, C.carpet);
    rect(g, m.x + 5, m.y + 5, m.w - 10, m.h - 10, C.carpet2);
    for (let y = m.y + 12; y < m.y + m.h - 8; y += 14) {
      rect(g, m.x + 5, y, m.w - 10, 1, "rgba(0,0,0,.10)");
    }

    /* حيطة زجاج علوي/سفلي */
    function glass(x, y, w, h, vert) {
      rect(g, x - 1, y - 1, w + 2, h + 2, "rgba(30,52,64,.55)");
      rect(g, x, y, w, h, "rgba(168,220,238,.42)");
      if (vert) {
        rect(g, x + 1, y, 2, h, "rgba(226,246,255,.85)");
        rect(g, x + w - 2, y, 1, h, "rgba(226,246,255,.5)");
      } else {
        rect(g, x, y + 1, w, 2, "rgba(226,246,255,.85)");
        rect(g, x, y + h - 2, w, 1, "rgba(226,246,255,.5)");
      }
      if (!vert) rect(g, x, y + h, w, 3, "rgba(20,30,40,.18)");
      else rect(g, x + w, y, 3, h, "rgba(20,30,40,.18)");
    }
    glass(m.x, m.y, m.w, 6, false);
    glass(m.x, m.y + m.h - 6, m.w, 6, false);
    glass(m.x, m.y, 6, 96, true);
    glass(m.x, m.y + 122, 6, m.h - 122, true);
    for (let x = m.x + 44; x < m.x + m.w - 12; x += 46) {
      rect(g, x, m.y - 1, 3, 8, "#5f8fa4");
      rect(g, x, m.y + m.h - 7, 3, 8, "#5f8fa4");
    }
    rect(g, m.x, m.y, 7, 96, "#5f8fa4");
    rect(g, m.x, m.y + 122, 7, m.h - 122, "#5f8fa4");
    /* باب */
    rect(g, m.x - 1, m.y + 94, 7, 4, "#e8e2d4");
    rect(g, m.x - 1, m.y + 120, 7, 4, "#e8e2d4");
    rect(g, m.x - 4, m.y + 96, 4, 24, "rgba(150,210,232,.55)");
    rect(g, m.x - 4, m.y + 96, 1, 24, C.glassHi);
    rect(g, m.x - 3, m.y + 106, 2, 4, "#e8e2d4");
    /* انعكاس */
    rect(g, m.x + 14, m.y + 8, 56, 1, "rgba(255,255,255,.14)");
    rect(g, m.x + 46, m.y + 12, 34, 1, "rgba(255,255,255,.08)");

    /* ترابيزة */
    const t = MEET_TABLE;
    shadowBlob(g, t.x + t.w / 2, t.y + t.h + 3, t.w / 2, 5, 0.26);
    rect(g, t.x, t.y, t.w, t.h, "#cf9160");
    rect(g, t.x, t.y, t.w, 3, "#e2ab72");
    rect(g, t.x, t.y + t.h - 4, t.w, 4, C.woodDk);
    rect(g, t.x + 1, t.y + 1, t.w - 2, 1, "rgba(255,255,255,.16)");
    rect(g, t.x + 4, t.y + t.h - 1, 6, 4, C.woodDk);
    rect(g, t.x + t.w - 10, t.y + t.h - 1, 6, 4, C.woodDk);
    rect(g, t.x + 18, t.y + 16, 16, 10, "#3b3b47");
    rect(g, t.x + 19, t.y + 17, 14, 7, "#5fd0c2");
    rect(g, t.x + 19, t.y + 17, 14, 1, "#9be8dd");
    rect(g, t.x + 64, t.y + 17, 15, 10, C.paper);
    rect(g, t.x + 66, t.y + 19, 11, 1, "#c9b492");
    rect(g, t.x + 66, t.y + 22, 8, 1, "#c9b492");
    rect(g, t.x + 44, t.y + 20, 4, 4, "#e2645a");
    /* كراسي */
    const ch = [[602, 76], [646, 76], [690, 76], [602, 140], [646, 140], [690, 140]];
    for (let i = 0; i < ch.length; i++) drawChair(g, ch[i][0], ch[i][1], "#3f5b6b", "#527a8e");

    /* سبورة على الحيطة */
    rect(g, m.x + 196, m.y + 9, 52, 27, "#2b2b35");
    rect(g, m.x + 198, m.y + 11, 48, 23, "#e8e2d4");
    rect(g, m.x + 202, m.y + 15, 26, 1, "#a08a6a");
    rect(g, m.x + 202, m.y + 19, 34, 1, "#a08a6a");
    rect(g, m.x + 202, m.y + 23, 18, 1, "#a08a6a");
    rect(g, m.x + 228, m.y + 25, 14, 6, "#5fd0c2");
    /* نبات في الركن */
    drawPlant(g, m.x + m.w - 14, m.y + m.h - 8, 0.85);
  }

  /* ---------------- ديكور صغير ---------------- */
  function drawBeanbag(g, x, y) {
    shadowBlob(g, x, y + 1, 15, 6, 0.22);
    rect(g, x - 14, y - 15, 28, 15, "#5b3f7a");
    rect(g, x - 13, y - 14, 26, 12, "#7a5fa8");
    rect(g, x - 10, y - 12, 20, 8, "#9a7fc8");
    rect(g, x - 14, y - 4, 28, 4, "#4e3669");
  }
  function drawShelf(g) {
    const s = SHELF;
    shadowBlob(g, s.x + s.w / 2, s.y + s.h + 2, s.w / 2, 3, 0.22);
    rect(g, s.x, s.y, s.w, s.h, C.woodDk);
    rect(g, s.x + 2, s.y + 2, s.w - 4, s.h - 4, "#7a5330");
    const cols = ["#e2645a", "#5fd0c2", "#f2c14a", "#8bc46a", "#a98be0", "#4fa3d1", "#f06d9b"];
    for (let i = 0; i < 14; i++) {
      const bx = s.x + 4 + i * 6;
      const hh = 10 + ((i * 7) % 6);
      rect(g, bx, s.y + s.h - 3 - hh, 4, hh, cols[i % cols.length]);
      rect(g, bx, s.y + s.h - 3 - hh, 4, 1, "rgba(255,255,255,.35)");
    }
    rect(g, s.x + 2, s.y + 12, s.w - 4, 2, C.woodDk);
  }
  function drawCooler(g, x, y) {
    shadowBlob(g, x, y + 1, 7, 3, 0.22);
    rect(g, x - 5, y - 21, 10, 21, "#d8d3c6");
    rect(g, x - 4, y - 19, 8, 7, "#9fd6e8");
    rect(g, x - 3, y - 18, 6, 5, "#bfe8f4");
    rect(g, x - 5, y - 10, 10, 2, "#b8b2a4");
    rect(g, x - 2, y - 5, 4, 2, "#5fd0c2");
  }
  function drawTrash(g, x, y) {
    rect(g, x - 5, y - 11, 10, 11, "#4d4d5c");
    rect(g, x - 6, y - 12, 12, 3, "#6b6b7d");
    rect(g, x - 4, y - 8, 1, 6, "#3b3b47");
    rect(g, x + 2, y - 8, 1, 6, "#3b3b47");
  }
  function drawPrinter(g, x, y) {
    rect(g, x, y, 26, 16, "#4d4d5c");
    rect(g, x + 2, y + 2, 22, 5, "#3b3b47");
    rect(g, x + 4, y + 9, 18, 3, C.paper);
    rect(g, x + 3, y - 3, 20, 4, "#e8e2d4");
  }
  function drawLamp(g, x, y) {
    shadowBlob(g, x, y + 1, 7, 3, 0.2);
    rect(g, x - 1, y - 30, 2, 30, "#3b3b47");
    rect(g, x - 5, y - 1, 10, 3, "#3b3b47");
    rect(g, x - 9, y - 40, 18, 11, "#f2c14a");
    rect(g, x - 8, y - 39, 16, 8, "#f6d97a");
    rect(g, x - 7, y - 38, 14, 2, "#fff3c4");
  }

  /* ---------------- المشهد الثابت كله ---------------- */
  function buildStatic() {
    const cv = document.createElement("canvas");
    cv.width = W; cv.height = H;
    const g = cv.getContext("2d");
    g.imageSmoothingEnabled = false;

    drawFloor(g);
    drawWall(g);
    drawRug(g);
    drawMeeting(g);

    /* استراحة */
    drawSofa(g);
    drawCoffeeTable(g);
    drawCounter(g);
    drawShelf(g);
    drawBeanbag(g, 66, 374);
    drawLamp(g, 30, 344);
    drawPlant(g, 36, 208, 1);
    drawPlant(g, 306, 352, 0.9);
    drawPlant(g, 300, 436, 1.1);
    drawCooler(g, 340, 210);
    drawTrash(g, 190, 214);

    /* ألعاب */
    drawPingPong(g);
    drawPool(g);
    drawPlant(g, 372, 350, 0.85);
    drawPlant(g, 782, 212, 0.9);

    /* مكاتب */
    for (let i = 0; i < DESK_POS.length; i++) drawDesk(g, i);

    drawPrinter(g, 742, 190);

    return cv;
  }

  window.YAWMY_WORLD = {
    W, H, TILE, COLS, ROWS, FLOOR, C,
    DESK_POS, DESK_W, DESK_H, seatOf, screenOf,
    MEET, MEET_TABLE, SOFA, CTABLE, COUNTER, SHELF, PONG, POOL, RUG,
    rect, shadowBlob, mulberry32, buildStatic, drawPlant
  };
})();
/* ===========================================================
   يومي — المكتب  |  app.js (تكملة)
   الجزء الثاني: المحرك — الشبكة، المسارات، العمال، الحركة
   =========================================================== */
(function () {
  "use strict";
  const M = window.YAWMY_WORLD;
  const { W, H, TILE, COLS, ROWS, FLOOR, rect, shadowBlob, mulberry32 } = M;

  const CFG = window.YAWMY_CONFIG || {};
  const DATA = window.YAWMY_DATA;

  /* ---------------- الشبكة ---------------- */
  const blocked = new Uint8Array(COLS * ROWS);
  const at = (c, r) => r * COLS + c;
  const inb = (c, r) => c >= 0 && r >= 0 && c < COLS && r < ROWS;

  function blockRect(x, y, w, h, pad) {
    pad = pad || 0;
    const c0 = Math.floor((x - pad) / TILE), c1 = Math.floor((x + w + pad) / TILE);
    const r0 = Math.floor((y - pad) / TILE), r1 = Math.floor((y + h + pad) / TILE);
    for (let r = r0; r <= r1; r++) {
      for (let c = c0; c <= c1; c++) if (inb(c, r)) blocked[at(c, r)] = 1;
    }
  }
  function clearPoint(x, y, rad) {
    rad = rad == null ? 1 : rad;
    const c0 = Math.floor((x - rad) / TILE), c1 = Math.floor((x + rad) / TILE);
    const r0 = Math.floor((y - rad) / TILE), r1 = Math.floor((y + rad) / TILE);
    for (let r = r0; r <= r1; r++) {
      for (let c = c0; c <= c1; c++) if (inb(c, r)) blocked[at(c, r)] = 0;
    }
  }
  const walkable = (c, r) => inb(c, r) && !blocked[at(c, r)];

  /* ---------------- مواضع الاستراحة ---------------- */
  const SPOTS = [
    { id: "sofa1", x: 96, y: 250, dir: "down", kind: "sofa", say: "نايم على الكنبة ومش حاسس بحاجة" },
    { id: "sofa2", x: 162, y: 250, dir: "down", kind: "sofa", say: "قاعد على الكنبة بيتمدد" },
    { id: "coffee", x: 262, y: 252, dir: "up", kind: "coffee", say: "واقف بيشرب قهوة" },
    { id: "bean", x: 66, y: 374, dir: "down", kind: "relax", say: "قاعد على البين باج ومش مركز" },
    { id: "pongL", x: 386, y: 280, dir: "right", kind: "pingpong", say: "بيقلب بينج بونج" },
    { id: "pongR", x: 584, y: 280, dir: "left", kind: "pingpong", say: "بيقلب بينج بونج" },
    { id: "poolL", x: 500, y: 407, dir: "right", kind: "pool", say: "بيضرب بلياردو وبيفكر في الشغل" },
    { id: "poolT", x: 631, y: 348, dir: "down", kind: "pool", say: "واقف جنب البلياردو بيتفرج" },
    { id: "meet1", x: 611, y: 86, dir: "down", kind: "meeting", say: "قاعد في الاجتماع وبيسكت" },
    { id: "meet2", x: 655, y: 86, dir: "down", kind: "meeting", say: "بيقول رأيه ومحدش سامع" },
    { id: "meet3", x: 611, y: 156, dir: "up", kind: "meeting", say: "بيسأل هو الاجتماع خلص ولا لأ" },
    { id: "win", x: 700, y: 200, dir: "up", kind: "window", say: "واقف بيبص من الشباك" }
  ];
  SPOTS.forEach(s => { s.taken = null; });

  /* ---------------- بناء الشبكة ---------------- */
  function buildGrid() {
    blocked.fill(0);
    /* حواف */
    blockRect(0, 0, W, FLOOR.y0);
    blockRect(0, 0, FLOOR.x0, H);
    blockRect(FLOOR.x1, 0, W - FLOOR.x1, H);
    blockRect(0, FLOOR.y1, W, H - FLOOR.y1);

    /* مكاتب */
    for (let i = 0; i < M.DESK_POS.length; i++) {
      const d = M.DESK_POS[i];
      blockRect(d.x - 1, d.y - 1, M.DESK_W + 2, M.DESK_H + 7, 1);
    }
    /* غرفة الاجتماعات: حيطة زجاج + ترابيزة */
    blockRect(M.MEET.x, M.MEET.y, M.MEET.w, 4, 1);
    blockRect(M.MEET.x, M.MEET.y + M.MEET.h - 4, M.MEET.w, 4, 1);
    blockRect(M.MEET.x, M.MEET.y, 4, 96, 1);
    blockRect(M.MEET.x, M.MEET.y + 122, 4, M.MEET.h - 122, 1);
    blockRect(M.MEET_TABLE.x, M.MEET_TABLE.y, M.MEET_TABLE.w, M.MEET_TABLE.h, 2);

    /* أثاث */
    blockRect(M.SOFA.x, M.SOFA.y, M.SOFA.w, M.SOFA.h, 1);
    blockRect(M.CTABLE.x, M.CTABLE.y, M.CTABLE.w, M.CTABLE.h, 1);
    blockRect(M.COUNTER.x, M.COUNTER.y - 18, M.COUNTER.w, M.COUNTER.h + 18, 1);
    blockRect(M.SHELF.x, M.SHELF.y, M.SHELF.w, M.SHELF.h, 1);
    blockRect(M.PONG.x, M.PONG.y, M.PONG.w, M.PONG.h, 2);
    blockRect(M.POOL.x, M.POOL.y, M.POOL.w, M.POOL.h, 2);
    blockRect(30, 198, 14, 14, 1);
    blockRect(296, 336, 18, 18, 1);
    blockRect(292, 422, 18, 18, 1);
    blockRect(364, 340, 16, 16, 1);
    blockRect(772, 200, 16, 16, 1);
    blockRect(332, 190, 16, 22, 1);
    blockRect(183, 202, 14, 14, 1);
    blockRect(738, 184, 30, 22, 1);
    blockRect(52, 356, 30, 20, 1);
    blockRect(24, 302, 14, 44, 1);

    /* المواضع اللي حد بيقف فيها لازم تبقى مفتوحة */
    for (let i = 0; i < M.DESK_POS.length; i++) {
      const s = M.seatOf(i);
      clearPoint(s.x, s.y, 6);
      clearPoint(s.x, s.y + TILE, 6);
    }
    SPOTS.forEach(s => {
      clearPoint(s.x, s.y, 5);
      clearPoint(s.x, s.y + (s.dir === "up" ? TILE : -TILE), 5);
    });
    /* باب غرفة الاجتماعات */
    clearPoint(M.MEET.x + 4, 140, 8);
    clearPoint(M.MEET.x - 10, 140, 8);
  }

  /* ---------------- A* ---------------- */
  function nearestWalkable(c, r) {
    if (walkable(c, r)) return { c, r };
    for (let rad = 1; rad <= 4; rad++) {
      for (let dr = -rad; dr <= rad; dr++) {
        for (let dc = -rad; dc <= rad; dc++) {
          if (Math.abs(dr) !== rad && Math.abs(dc) !== rad) continue;
          if (walkable(c + dc, r + dr)) return { c: c + dc, r: r + dr };
        }
      }
    }
    return null;
  }
  function los(c0, r0, c1, r1) {
    let dc = Math.abs(c1 - c0), dr = Math.abs(r1 - r0);
    let sc = c0 < c1 ? 1 : -1, sr = r0 < r1 ? 1 : -1;
    let err = dc - dr, c = c0, r = r0;
    while (true) {
      if (!walkable(c, r)) return false;
      if (c === c1 && r === r1) return true;
      const e2 = 2 * err;
      if (e2 > -dr) { err -= dr; c += sc; }
      if (e2 < dc) { err += dc; r += sr; }
    }
  }
  function findPath(sx, sy, gx, gy) {
    const sc = Math.floor(sx / TILE), sr = Math.floor(sy / TILE);
    const gc = Math.floor(gx / TILE), gr = Math.floor(gy / TILE);
    const G = nearestWalkable(gc, gr);
    const S = nearestWalkable(sc, sr);
    if (!G || !S) return null;
    const N = COLS * ROWS;
    const g = new Float32Array(N).fill(Infinity);
    const f = new Float32Array(N).fill(Infinity);
    const from = new Int32Array(N).fill(-1);
    const open = new Uint8Array(N);
    const done = new Uint8Array(N);
    const si = at(S.c, S.r), gi = at(G.c, G.r);
    const hf = (i) => {
      const c = i % COLS, r = (i / COLS) | 0;
      return Math.abs(c - G.c) + Math.abs(r - G.r);
    };
    g[si] = 0; f[si] = hf(si); open[si] = 1;
    const heap = [si];
    const push = (v) => {
      heap.push(v);
      let i = heap.length - 1;
      while (i > 0) {
        const p = (i - 1) >> 1;
        if (f[heap[p]] <= f[heap[i]]) break;
        const t = heap[p]; heap[p] = heap[i]; heap[i] = t; i = p;
      }
    };
    const pop = () => {
      const top = heap[0], last = heap.pop();
      if (heap.length) {
        heap[0] = last;
        let i = 0;
        for (;;) {
          const l = i * 2 + 1, r = l + 1;
          let m = i;
          if (l < heap.length && f[heap[l]] < f[heap[m]]) m = l;
          if (r < heap.length && f[heap[r]] < f[heap[m]]) m = r;
          if (m === i) break;
          const t = heap[m]; heap[m] = heap[i]; heap[i] = t; i = m;
        }
      }
      return top;
    };
    let guard = 0;
    while (heap.length && guard++ < 6000) {
      const cur = pop();
      if (cur === gi) break;
      if (done[cur]) continue;
      done[cur] = 1;
      const c = cur % COLS, r = (cur / COLS) | 0;
      const nb = [[c + 1, r], [c - 1, r], [c, r + 1], [c, r - 1]];
      for (let k = 0; k < 4; k++) {
        const nc = nb[k][0], nr = nb[k][1];
        if (!walkable(nc, nr)) continue;
        const ni = at(nc, nr);
        const ng = g[cur] + 1;
        if (ng < g[ni]) {
          g[ni] = ng; f[ni] = ng + hf(ni); from[ni] = cur;
          push(ni);
        }
      }
    }
    if (from[gi] === -1 && gi !== si) return null;
    const tiles = [];
    let cur = gi;
    while (cur !== -1) { tiles.push(cur); cur = from[cur]; }
    tiles.reverse();
    /* تنعيم المسار */
    const pts = tiles.map(i => ({
      x: (i % COLS) * TILE + TILE / 2,
      y: (((i / COLS) | 0)) * TILE + TILE / 2
    }));
    const out = [];
    let i = 0;
    while (i < pts.length) {
      let j = pts.length - 1, found = i;
      for (; j > i; j--) {
        const a = pts[i], b = pts[j];
        if (los(Math.floor(a.x / TILE), Math.floor(a.y / TILE), Math.floor(b.x / TILE), Math.floor(b.y / TILE))) {
          found = j; break;
        }
      }
      out.push(pts[found]);
      i = found + 1;
    }
    if (out.length) out[out.length - 1] = { x: gx, y: gy };
    return out;
  }

  /* ---------------- حالة المكتب ---------------- */
  const state = {
    tasks: [],
    workers: [],
    hired: 0,
    t: 0,
    version: 0,
    effects: [],
    ball: { on: false, x: 0, y: 0, vx: 0, vy: 0, z: 0 },
    poolBall: { x: 0, y: 0 },
    steam: [],
    dust: [],
    endpoint: CFG.endpoint || null
  };

  const ROLE_LABEL = {
    transcribe: "تفريغ الكلام", separate: "فصل الأصوات", write: "الكتابة",
    analyze: "التحليل", edit: "المونتاج", carousel: "تصميم الكاروسيل",
    thumbnail: "تصميم الثمبنيل", publish: "النشر", research: "البحث",
    ecommerce: "المتجر"
  };
  const HIRE_NAMES = ["رامي", "هدى", "طارق", "نيرة", "شريف", "مريم"];
  const HIRE_COLORS = ["#4fa3d1", "#a98be0", "#f2a44a", "#5fd0c2", "#e2645a", "#8bc46a"];

  function makeWorker(cfg, idx) {
    const seat = cfg.desk_index != null ? M.seatOf(cfg.desk_index) : null;
    return {
      id: cfg.id,
      name: cfg.name,
      role: cfg.role,
      role_key: cfg.role_key,
      desk: cfg.desk_index != null ? cfg.desk_index : null,
      seat: seat,
      shirt: cfg.shirt || HIRE_COLORS[idx % HIRE_COLORS.length],
      pants: cfg.pants || "#33323c",
      skin: cfg.skin || "#e8b48c",
      hair: cfg.hair || "#2b2b33",
      idle_line: cfg.idle_line || "مستني شغل",
      work_line: cfg.work_line || "بيشتغل",
      x: seat ? seat.x : 300 + idx * 20,
      y: seat ? seat.y : 300,
      dir: "down",
      pose: "stand",
      mode: "idle",
      intent: "",
      path: null,
      pathI: 0,
      spot: null,
      taskId: null,
      anim: 0,
      walk: 0,
      line: "",
      labelDirty: true
    };
  }

  function taskOf(w) {
    if (!w.taskId) return null;
    return state.tasks.find(t => t.id === w.taskId) || null;
  }
  function workerById(id) { return state.workers.find(w => w.id === id) || null; }
  function isFree(w) { return !taskOf(w); }

  /* ---------------- حركة ---------------- */
  function goTo(w, x, y, mode) {
    const p = findPath(w.x, w.y, x, y);
    if (!p || !p.length) { w.mode = mode === "seat" ? "seat" : "idle"; return false; }
    w.path = p; w.pathI = 0; w.mode = "walk"; w.walkMode = mode;
    return true;
  }

  function stepWalk(w, dt) {
    if (!w.path) return;
    let budget = 62 * dt;
    while (budget > 0 && w.pathI < w.path.length) {
      const p = w.path[w.pathI];
      const dx = p.x - w.x, dy = p.y - w.y;
      const d = Math.hypot(dx, dy);
      if (d < 0.6) { w.pathI++; continue; }
      const move = Math.min(budget, d);
      w.x += (dx / d) * move;
      w.y += (dy / d) * move;
      budget -= move;
      if (Math.abs(dx) > Math.abs(dy)) w.dir = dx > 0 ? "right" : "left";
      else if (Math.abs(dy) > 0.4) w.dir = dy > 0 ? "down" : "up";
      if (move > 0.01) w.walk += move * 0.16;
    }
    if (w.pathI >= w.path.length) {
      w.path = null;
      if (w.walkMode === "seat") { w.mode = "seat"; w.pose = "sit"; w.dir = "down"; }
      else if (w.walkMode === "spot") { w.mode = "spot"; w.pose = "stand"; }
      else w.mode = "idle";
    }
  }

  /* ---------------- اختيار مكان في الاستراحة ---------------- */
  function pickSpot(w) {
    const free = SPOTS.filter(s => !s.taken);
    if (!free.length) { w.spot = null; w.mode = "idle"; w.intent = ""; return; }
    /* بينج بونج لو فيه حد مستني يبقى أحلى */
    const pong = free.filter(s => s.kind === "pingpong");
    const pool = free.filter(s => s.kind === "pool");
    const sofa = free.filter(s => s.kind === "sofa");
    const meet = free.filter(s => s.kind === "meeting");
    const r = Math.random();
    let pool2 = free;
    if (pong.length === 1 && r < 0.8) pool2 = pong;
    else if (pong.length === 2 && r < 0.55) pool2 = pong;
    else if (pool.length && r < 0.72) pool2 = pool;
    else if (sofa.length && r < 0.88) pool2 = sofa;
    else if (meet.length && r < 0.95) pool2 = meet;
    const s = pool2[(Math.random() * pool2.length) | 0];
    s.taken = w.id;
    w.spot = s.id;
    if (!goTo(w, s.x, s.y, "spot")) {
      s.taken = null; w.spot = null; w.mode = "idle"; w.intent = "";
      w.cool = state.t + 1.2;
    }
  }

  function releaseSpot(w) {
    if (!w.spot) return;
    const s = SPOTS.find(x => x.id === w.spot);
    if (s && s.taken === w.id) s.taken = null;
    w.spot = null;
  }

  /* ---------------- تصرفات ---------------- */
  function think(w) {
    if (w.cool && state.t < w.cool) return;
    const t = taskOf(w);
    if (t && t.status === "working") {
      if (w.mode === "seat") return;
      if (w.intent === "seat") return;
      releaseSpot(w);
      if (w.seat) {
        w.intent = "seat";
        if (!goTo(w, w.seat.x, w.seat.y, "seat")) { w.intent = ""; w.cool = state.t + 1.2; }
      }
      return;
    }
    /* مفيش شغل */
    if (w.mode === "seat" || w.intent === "seat") {
      w.intent = ""; w.pose = "stand";
      pickSpot(w);
      return;
    }
    if (w.mode === "spot" || w.mode === "walk" || w.intent === "spot") return;
    if (w.mode === "idle") pickSpot(w);
  }

  /* ---------------- توزيع المهام ---------------- */
  function startTask(t, w) {
    if (w.mode === "spot" || (w.mode === "walk" && w.walkMode === "spot")) releaseSpot(w);
    w.path = null; w.pathI = 0; w.mode = "idle"; w.intent = "";
    t.status = "working";
    t.assignee = w.id;
    t.startedAt = state.t;
    w.taskId = t.id;
    if (!t.duration) t.duration = 26 + Math.random() * 22;
    if (!t.progress || t.progress >= 1) t.progress = 0;
    state.version++;
  }
  function finishTask(t) {
    t.status = "done";
    t.progress = 1;
    t._doneLocal = true; /* اتقفلت هنا — لازم تتبلّغ للسيرفر */
    t.done_at = new Date().toISOString();
    const w = t.assignee ? workerById(t.assignee) : null;
    if (w && w.taskId === t.id) {
      w.taskId = null;
      w.intent = "";
      w.pose = "stand";
      w.mode = "seat";
      state.effects.push({ kind: "done", x: w.x, y: w.y - 34, t: 0 });
    }
    state.version++;
  }
  function reopenTask(t) {
    t.status = "waiting";
    t.progress = 0;
    t.done_at = null;
    state.version++;
  }

  function assignTo(t, workerId, manual) {
    const w = workerById(workerId);
    if (!w) return false;
    t.assignee = workerId;
    t.assignment = manual ? "manual" : "auto";
    if (isFree(w)) startTask(t, w);
    else { t.status = "waiting"; state.version++; }
    return true;
  }

  function autoAssign() {
    for (const t of state.tasks) {
      if (t.status !== "waiting" || t.kind !== "agent") continue;
      /* مهمة لسه بتتحفظ: السيرفر هو اللي بيختار السب-إيجنت، نستنى رده */
      if (t._pending && state.endpoint) continue;
      /* مهمة متسندة بالإيد ومستنية صاحبها يخلص */
      if (t.assignee) {
        const w = workerById(t.assignee);
        if (w && isFree(w)) startTask(t, w);
        continue;
      }
      if (t.assignment !== "auto") continue;
      /* عامل فاضي بنفس التخصص */
      let w = state.workers.find(x => isFree(x) && x.role_key === t.role_key && x.desk != null);
      if (!w) {
        /* مفيش حد بالتخصص ده: نجيب حد جديد لو فيه مكتب فاضي */
        w = hire(t.role_key);
        if (w) startTask(t, w);
        continue;
      }
      startTask(t, w);
    }
  }

  function hire(roleKey) {
    const used = state.workers.map(w => w.desk);
    let desk = -1;
    for (let i = 0; i < M.DESK_POS.length; i++) if (used.indexOf(i) === -1) { desk = i; break; }
    if (desk === -1) return null;
    const idx = state.hired++;
    const name = HIRE_NAMES[idx % HIRE_NAMES.length];
    const cfg = {
      id: "h" + (idx + 1), name: name,
      role: ROLE_LABEL[roleKey] || "شغل جديد",
      role_key: roleKey,
      desk_index: desk,
      shirt: HIRE_COLORS[(idx + 2) % HIRE_COLORS.length],
      idle_line: "لسه جاي على المكتب",
      work_line: "بيشتغل على حاجة جديدة"
    };
    const w = makeWorker(cfg, idx + 8);
    w.x = 770; w.y = 210;
    state.workers.push(w);
    state.version++;
    state.effects.push({ kind: "hire", x: w.x, y: w.y - 40, t: 0, name: name });
    return w;
  }

  /* ---------------- التحديث ---------------- */
  function update(dt) {
    state.t += dt;
    /* حركة */
    for (const w of state.workers) {
      if (w.mode === "walk") stepWalk(w, dt);
      w.anim += dt;
    }
    /* تفكير */
    for (const w of state.workers) {
      if (w.mode === "walk") continue;
      const tk = taskOf(w);
      if (tk && tk.status === "working") {
        if (w.mode !== "seat") think(w);
      } else if (w.mode === "seat" || w.mode === "idle" || w.intent === "seat") {
        think(w);
      }
    }
    /* تقدّم الشغل */
    for (const w of state.workers) {
      const t = taskOf(w);
      if (!t || t.status !== "working") continue;
      if (w.mode !== "seat") continue;
      const d = t.duration || 30;
      t.progress = Math.min(1, (t.progress || 0) + dt / d);
      if (t.progress >= 1) finishTask(t);
    }
    autoAssign();

    /* تأثيرات */
    for (let i = state.effects.length - 1; i >= 0; i--) {
      state.effects[i].t += dt;
      if (state.effects[i].t > 2.2) state.effects.splice(i, 1);
    }

    /* كرة البينج بونج */
    const pl = state.workers.filter(w => w.mode === "spot" && w.spot &&
      (w.spot === "pongL" || w.spot === "pongR"));
    if (pl.length) {
      const b = state.ball;
      b.on = true;
      if (!b.x) { b.x = 490; b.y = 280; b.vx = 90; b.vy = 0; }
      b.x += b.vx * dt; b.y += b.vy * dt;
      const L = 402, R = 568;
      if (b.x < L) { b.x = L; b.vx = Math.abs(b.vx); b.vy = (Math.random() - 0.5) * 60; }
      if (b.x > R) { b.x = R; b.vx = -Math.abs(b.vx); b.vy = (Math.random() - 0.5) * 60; }
      if (b.y < 252) { b.y = 252; b.vy = Math.abs(b.vy); }
      if (b.y > 308) { b.y = 308; b.vy = -Math.abs(b.vy); }
    } else { state.ball.on = false; state.ball.x = 0; }

    /* بخار القهوة */
    if (Math.random() < dt * 1.6) {
      state.steam.push({ x: 236 + Math.random() * 6, y: 190, life: 0 });
    }
    for (let i = state.steam.length - 1; i >= 0; i--) {
      const s = state.steam[i];
      s.life += dt; s.y -= dt * 9;
      if (s.life > 1.6) state.steam.splice(i, 1);
    }

    /* غبار في الهوا */
    if (!state.dust.length) {
      const rnd = mulberry32(42);
      for (let i = 0; i < 26; i++) {
        state.dust.push({ x: rnd() * W, y: rnd() * H, s: 0.4 + rnd(), p: rnd() * 6 });
      }
    }
    for (const d of state.dust) {
      d.y -= d.s * dt * 4;
      d.x += Math.sin(state.t * 0.5 + d.p) * dt * 3;
      if (d.y < 0) { d.y = H; d.x = Math.random() * W; }
    }
  }

  /* تصدير */
  window.YAWMY_ENGINE = {
    M, CFG, DATA, state, SPOTS, ROLE_LABEL,
    buildGrid, findPath, walkable, makeWorker, taskOf, workerById, isFree,
    goTo, stepWalk, think, pickSpot, releaseSpot, startTask, finishTask,
    reopenTask, assignTo, autoAssign, hire, update, blockRect, at, inb
  };
})();
/* ===========================================================
   يومي — المكتب  |  app.js (تكملة ٢)
   الجزء الثالث: رسم الشخصيات والشاشات والحركة
   =========================================================== */
(function () {
  "use strict";
  const M = window.YAWMY_WORLD;
  const E = window.YAWMY_ENGINE;
  const { rect, shadowBlob } = M;
  const state = E.state;

  const ACCENT = {
    transcribe: "#5fd0c2", separate: "#a98be0", write: "#f2a44a",
    analyze: "#8bc46a", edit: "#e2645a", carousel: "#8bc46a",
    thumbnail: "#f06d9b", publish: "#7f9de0", ecommerce: "#e0b44a",
    research: "#6cc0e0"
  };

  function shade(hex, amt) {
    const n = parseInt(hex.slice(1), 16);
    let r = (n >> 16) & 255, g = (n >> 8) & 255, b = n & 255;
    r = Math.max(0, Math.min(255, r + amt));
    g = Math.max(0, Math.min(255, g + amt));
    b = Math.max(0, Math.min(255, b + amt));
    return "rgb(" + r + "," + g + "," + b + ")";
  }

  /* ---------------- الشخصية ---------------- */
  function poseOf(w) {
    if (w.mode === "seat") return "sit";
    if (w.mode === "spot" && w.spot) {
      const s = E.SPOTS.find(x => x.id === w.spot);
      if (!s) return "stand";
      if (s.kind === "sofa" || s.kind === "relax" || s.kind === "meeting") return "sit";
    }
    return "stand";
  }

  function drawHead(g, x, top, w, dir) {
    const HH = 12;
    rect(g, x - 7, top - 1, 14, HH + 2, "#241c22");
    rect(g, x - 6, top, 12, HH - 1, w.skin);
    rect(g, x - 6, top + HH - 3, 12, 1, "rgba(0,0,0,.10)");
    const hair = w.hair;
    rect(g, x - 6, top, 12, 4, hair);
    rect(g, x - 6, top + 3, 1, 4, hair);
    rect(g, x + 5, top + 3, 1, 4, hair);
    const st = w.hairStyle || 0;
    if (st === 1) rect(g, x - 6, top + 3, 5, 2, hair);
    if (st === 2) { rect(g, x - 7, top + 2, 2, 7, hair); rect(g, x + 5, top + 2, 2, 7, hair); }
    if (st === 3) { rect(g, x - 2, top - 2, 5, 2, hair); rect(g, x - 1, top - 3, 3, 1, hair); }
    if (dir === "up") {
      rect(g, x - 6, top, 12, 7, hair);
    } else {
      const ex = dir === "left" ? -1 : dir === "right" ? 1 : 0;
      rect(g, x - 4 + ex, top + 6, 2, 2, "#241a1c");
      rect(g, x + 2 + ex, top + 6, 2, 2, "#241a1c");
      rect(g, x - 4 + ex, top + 6, 1, 1, "#f6e6cf");
      rect(g, x + 2 + ex, top + 6, 1, 1, "#f6e6cf");
      if (dir === "down") rect(g, x - 1, top + 9, 3, 1, "rgba(36,26,28,.35)");
    }
  }

  function drawPerson(g, w) {
    const x = Math.round(w.x), y = Math.round(w.y);
    const sit = poseOf(w) === "sit";
    const legH = sit ? 0 : 10;
    const TH = 13, HH = 12;
    const legTop = y - legH;
    const torsoTop = legTop - TH;
    const headTop = torsoTop - HH;

    shadowBlob(g, x, y - 1, sit ? 9 : 8, sit ? 4 : 3.4, 0.24);

    const pants = w.pants, shirt = w.shirt;
    const shirtDk = shade(shirt, -34);

    /* رجلين */
    if (sit) {
      /* قاعد: الجسم بيقف عند حرف المكتب، والإيد على الكيبورد */
    } else {
      const sw = Math.floor(w.walk) % 2;
      const lOff = w.mode === "walk" ? (sw ? 1 : 0) : 0;
      const rOff = w.mode === "walk" ? (sw ? 0 : 1) : 0;
      rect(g, x - 6, legTop + lOff, 5, legH - lOff, pants);
      rect(g, x + 1, legTop + rOff, 5, legH - rOff, pants);
      rect(g, x - 6, y - 2, 5, 2, "#241c22");
      rect(g, x + 1, y - 2, 5, 2, "#241c22");
    }

    /* دراعين */
    if (sit) {
      const tap = Math.floor(w.anim * 7) % 2;
      rect(g, x - 8, torsoTop + 5, 3, 12, shirtDk);
      rect(g, x + 6, torsoTop + 5, 3, 12, shirtDk);
      rect(g, x - 8, torsoTop + 17 - tap, 3, 2, w.skin);
      rect(g, x + 6, torsoTop + 17 - (1 - tap), 3, 2, w.skin);
    } else {
      const sw = Math.floor(w.walk) % 2;
      const aOff = w.mode === "walk" ? (sw ? 1 : -1) : 0;
      rect(g, x - 9, torsoTop + 2 + aOff, 3, 9, shirtDk);
      rect(g, x + 7, torsoTop + 2 - aOff, 3, 9, shirtDk);
      rect(g, x - 9, torsoTop + 11 + aOff, 3, 2, w.skin);
      rect(g, x + 7, torsoTop + 11 - aOff, 3, 2, w.skin);
    }

    /* جسم */
    rect(g, x - 8, torsoTop - 1, 16, TH + 2, "#241c22");
    rect(g, x - 7, torsoTop, 14, TH, shirt);
    rect(g, x - 7, torsoTop, 14, 2, shade(shirt, 26));
    rect(g, x - 7, torsoTop + TH - 3, 14, 3, shirtDk);
    rect(g, x - 2, torsoTop, 5, 2, shade(shirt, -14));

    drawHead(g, x, headTop, w, w.dir);

    /* حاجات في الإيد */
    if (w.mode === "spot" && w.spot) {
      const s = E.SPOTS.find(o => o.id === w.spot);
      if (s && s.kind === "pingpong") {
        const swing = Math.sin(w.anim * 6) * 3;
        const px = s.dir === "right" ? x + 8 : x - 9;
        rect(g, px, torsoTop + 3 + swing, 3, 6, "#8a5a34");
        rect(g, px - 1, torsoTop + swing, 5, 5, "#e2645a");
      }
      if (s && s.kind === "coffee") {
        const sip = (Math.sin(w.anim * 1.6) > 0.75) ? 1 : 0;
        rect(g, x + 5, torsoTop + 6 - sip * 4, 4, 4, "#f6e6cf");
        rect(g, x + 6, torsoTop + 7 - sip * 4, 2, 2, "#7a4a2a");
      }
      if (s && s.kind === "pool") {
        const push = Math.sin(w.anim * 2) * 2;
        rect(g, x + 6, torsoTop + 7, 2, 2, w.skin);
        g.save();
        g.strokeStyle = "#c9a06a";
        g.lineWidth = 2;
        g.beginPath();
        g.moveTo(x + 7, torsoTop + 8);
        g.lineTo(x + 26 + push, torsoTop + 12);
        g.stroke();
        g.restore();
      }
      if (s && s.kind === "sofa") {
        const zz = (Math.sin(w.anim * 0.9) + 1) / 2;
        if (zz > 0.7) {
          g.fillStyle = "rgba(246,230,207," + (0.25 + zz * 0.5) + ")";
          g.font = "7px monospace";
          g.fillText("z", x + 8, headTop - 2 - zz * 3);
        }
      }
    }
  }

  /* ---------------- شاشة المكتب ---------------- */
  function drawScreen(g, i, w, active, t) {
    const s = M.screenOf(i);
    const x = s.x, y = s.y, ww = s.w, hh = s.h;
    rect(g, x, y, ww, hh, "#101a22");
    if (!active) {
      rect(g, x + 2, y + 2, ww - 4, hh - 4, "#182530");
      rect(g, x + 3, y + 3, 1, 1, "#2c4152");
      return;
    }
    const acc = ACCENT[w.role_key] || "#5fd0c2";
    rect(g, x, y, ww, hh, "#132430");
    /* لمعة الشاشة على المكتب */
    g.save();
    g.globalAlpha = 0.10;
    rect(g, x - 3, y + hh, ww + 6, 9, acc);
    g.restore();

    const rk = w.role_key;
    if (rk === "transcribe" || rk === "separate") {
      for (let k = 0; k < 11; k++) {
        const h2 = 2 + Math.round(Math.abs(Math.sin(t * 3.1 + k * 0.8)) * (hh - 7));
        rect(g, x + 2 + k * 2, y + hh - 3 - h2, 1, h2, k % 2 ? acc : shade(acc, -50));
      }
      if (rk === "separate") rect(g, x + 2, y + 3, ww - 4, 1, "#a98be0");
    } else if (rk === "write") {
      const prog = (t * 0.55) % 1.6;
      for (let k = 0; k < 4; k++) {
        const len = Math.max(0, Math.min(1, prog * 2 - k * 0.4));
        rect(g, x + 3, y + 3 + k * 3, Math.round((ww - 6) * len), 1, k === 0 ? acc : "#9fb6c4");
      }
      if (Math.floor(t * 2) % 2) rect(g, x + 3 + Math.round((ww - 6) * Math.min(1, prog * 2)), y + 3, 1, 2, "#f6e6cf");
    } else if (rk === "analyze") {
      for (let k = 0; k < 5; k++) {
        const h2 = 3 + Math.round((0.5 + 0.5 * Math.sin(t * 1.6 + k)) * (hh - 8));
        rect(g, x + 3 + k * 4, y + hh - 3 - h2, 3, h2, k === 4 ? acc : "#7fb06a");
      }
      rect(g, x + 2, y + hh - 3, ww - 4, 1, "#3d5b45");
    } else if (rk === "edit") {
      const off = Math.floor(t * 6) % 4;
      for (let k = 0; k < 4; k++) {
        rect(g, x + 2 + k * 6, y + 4, 5, 7, k === off ? acc : "#3c4a58");
        rect(g, x + 2 + k * 6, y + 12, 5, 1, "#2b3644");
      }
      rect(g, x + 2, y + hh - 3, ww - 4, 2, "#233240");
      rect(g, x + 2 + ((t * 9) % (ww - 6)), y + hh - 3, 1, 2, "#f6e6cf");
    } else if (rk === "carousel") {
      const slide = (Math.sin(t * 1.1) + 1) / 2 * 6;
      for (let k = 0; k < 3; k++) {
        rect(g, x + 2 + k * 7 - slide + 4, y + 4, 6, 8, k === 1 ? acc : "#3f5b45");
      }
      rect(g, x + 2, y + 13, ww - 4, 1, "#2b3644");
    } else if (rk === "thumbnail") {
      rect(g, x + 2, y + 3, ww - 4, hh - 6, "#3b2331");
      rect(g, x + 4, y + 5, 8, 6, acc);
      rect(g, x + 14, y + 6, 7, 2, "#f6e6cf");
      rect(g, x + 14, y + 10, 5, 1, "#c9b492");
      if (Math.floor(t * 3) % 2) rect(g, x + ww - 5, y + 4, 2, 2, "#f6e6cf");
    } else {
      const pr = (t * 0.4) % 1;
      rect(g, x + 2, y + 5, ww - 4, 3, "#233240");
      rect(g, x + 2, y + 5, Math.round((ww - 4) * pr), 3, acc);
      rect(g, x + ww / 2 - 2, y + 10, 4, 1, "#9fb6c4");
      rect(g, x + ww / 2 - 1, y + 11, 2, 1, "#9fb6c4");
      rect(g, x + ww / 2, y + 12, 1, 1, "#9fb6c4");
    }
    rect(g, x, y, ww, 1, "rgba(255,255,255,.10)");
  }

  /* ---------------- تأثيرات ---------------- */
  function drawEffects(g) {
    for (const e of state.effects) {
      const k = e.t / 2.2;
      g.save();
      g.globalAlpha = Math.max(0, 1 - k);
      if (e.kind === "done") {
        const yy = e.y - k * 18;
        rect(g, e.x - 6, yy - 2, 12, 9, "#8bc46a");
        rect(g, e.x - 6, yy - 2, 12, 1, "#a8d98c");
        g.strokeStyle = "#1f3a18";
        g.lineWidth = 2;
        g.beginPath();
        g.moveTo(e.x - 3, yy + 2);
        g.lineTo(e.x - 1, yy + 5);
        g.lineTo(e.x + 3, yy - 1);
        g.stroke();
      } else if (e.kind === "hire") {
        const yy = e.y - k * 10;
        g.fillStyle = "#f2a44a";
        g.font = "bold 9px 'Noto Sans Arabic', sans-serif";
        g.textAlign = "center";
        g.fillText("وظفنا " + e.name, e.x - 20, yy);
      }
      g.restore();
    }
  }

  /* ---------------- الكرة والغبار ---------------- */
  function drawBall(g) {
    const b = state.ball;
    if (!b.on) return;
    shadowBlob(g, b.x, 296, 3, 1.4, 0.2);
    rect(g, b.x - 1, b.y - 1, 3, 3, "#f6e6cf");
    rect(g, b.x - 1, b.y - 1, 1, 1, "#ffffff");
  }
  function drawDust(g) {
    g.save();
    for (const d of state.dust) {
      g.globalAlpha = 0.10 + 0.12 * Math.abs(Math.sin(d.p + state.t * 0.6));
      rect(g, d.x, d.y, 1, 1, "#ffe6c0");
    }
    g.restore();
  }
  function drawSteam(g) {
    g.save();
    for (const s of state.steam) {
      g.globalAlpha = Math.max(0, 0.35 - s.life * 0.2);
      rect(g, s.x + Math.sin(s.life * 3) * 2, s.y, 2, 2, "#e8e2d4");
    }
    g.restore();
  }

  /* ---------------- المشهد ---------------- */
  function drawScene(ctx, bg, t) {
    ctx.imageSmoothingEnabled = false;
    ctx.drawImage(bg, 0, 0);

    /* الشاشات */
    for (let i = 0; i < M.DESK_POS.length; i++) {
      const w = state.workers.find(o => o.desk === i);
      const active = !!(w && w.mode === "seat" && E.taskOf(w));
      if (w) drawScreen(ctx, i, w, active, t);
      else {
        const s = M.screenOf(i);
        rect(ctx, s.x, s.y, s.w, s.h, "#101a22");
        rect(ctx, s.x + 2, s.y + 2, s.w - 4, s.h - 4, "#182530");
      }
    }

    drawSteam(ctx);

    /* الشخصيات مرتبة بالعمق */
    const list = state.workers.slice().sort((a, b) => a.y - b.y);
    for (const w of list) drawPerson(ctx, w);

    drawBall(ctx);
    drawEffects(ctx);
    drawDust(ctx);

    /* ضوء دافي */
    const grd = ctx.createRadialGradient(300, 150, 60, 300, 150, 700);
    grd.addColorStop(0, "rgba(255,196,120,.10)");
    grd.addColorStop(1, "rgba(20,10,30,.20)");
    ctx.fillStyle = grd;
    ctx.fillRect(0, 0, M.W, M.H);
  }

  window.YAWMY_DRAW = { drawScene, drawPerson, poseOf, shade, ACCENT };
})();
/* ===========================================================
   يومي — المكتب  |  app.js (تكملة ٣)
   الجزء الرابع: اللافتات، الواجهة، التشغيل
   =========================================================== */
(function () {
  "use strict";
  const M = window.YAWMY_WORLD;
  const E = window.YAWMY_ENGINE;
  const D = window.YAWMY_DRAW;
  const state = E.state;

  const $ = (id) => document.getElementById(id);
  const esc = (s) => String(s == null ? "" : s)
    .replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;").replace(/'/g, "&#39;");

  const STATUS_AR = { working: "شغال", waiting: "في الطابور", done: "خلص" };
  const SRC_AR = { telegram: "تليجرام", whatsapp: "واتساب", manual: "بالإيد" };
  /* نفس قواعد السيرفر (config/office.php) لو اتبعتت في YAWMY_CONFIG.roleKeywords —
     ده تخمين فوري بس، والسيرفر هو اللي بيقرر في الآخر */
  const ROLE_GUESS = (function () {
    const rk = (window.YAWMY_CONFIG || {}).roleKeywords;
    if (rk && typeof rk === "object") {
      const out = [];
      for (const k in rk) for (const w of rk[k] || []) out.push([String(w).toLowerCase(), k]);
      if (out.length) return out;
    }
    return [
      ["تفريغ", "transcribe"], ["تحويل", "transcribe"],
      ["فصل", "separate"], ["صوت", "separate"],
      ["سكريبت", "write"], ["كتاب", "write"], ["محتوى", "write"],
      ["تحليل", "analyze"], ["أرقام", "analyze"], ["ارقام", "analyze"],
      ["مونتاج", "edit"], ["فيديو", "edit"],
      ["كاروسيل", "carousel"],
      ["ثمبنيل", "thumbnail"], ["غلاف", "thumbnail"],
      ["نشر", "publish"], ["بوست", "write"],
      ["متجر", "ecommerce"], ["منتج", "ecommerce"], ["أوردر", "ecommerce"]
    ];
  })();

  /* ---------------- اللافتات فوق الشخصيات ---------------- */
  const labels = new Map();

  function ensureLabels() {
    const host = $("labels");
    for (const w of state.workers) {
      if (labels.has(w.id)) continue;
      const el = document.createElement("div");
      el.className = "who";
      el.innerHTML = '<span class="nm"></span><span class="pb"><i></i></span><span class="say"></span>';
      host.appendChild(el);
      labels.set(w.id, {
        el, nm: el.querySelector(".nm"),
        pb: el.querySelector(".pb"), pbi: el.querySelector(".pb i"),
        say: el.querySelector(".say"), lastSay: null, lastCls: null, lastW: -1
      });
    }
  }

  function lineFor(w) {
    const t = E.taskOf(w);
    if (t && t.status === "working") return w.work_line;
    if (w.mode === "walk") return w.walkMode === "seat" ? "رايح على مكتبه" : "نازل الاستراحة";
    if (w.mode === "spot" && w.spot) {
      const s = E.SPOTS.find(x => x.id === w.spot);
      return s ? s.say : "قاعد";
    }
    return "مستني شغل";
  }

  function updateLabels() {
    for (const w of state.workers) {
      const L = labels.get(w.id);
      if (!L) continue;
      const t = E.taskOf(w);
      const working = !!(t && t.status === "working");
      const headTop = w.y - (D.poseOf(w) === "sit" ? 25 : 35);
      L.el.style.left = (w.x / M.W) * 100 + "%";
      L.el.style.top = ((headTop - 3) / M.H) * 100 + "%";

      const cls = "who " + (working ? "is-working" : "is-lounge");
      if (cls !== L.lastCls) { L.el.className = cls; L.lastCls = cls; }
      if (L.nm.textContent !== w.name) L.nm.textContent = w.name;

      const say = lineFor(w);
      if (say !== L.lastSay) { L.say.textContent = say; L.lastSay = say; }

      const pr = working ? Math.round((t.progress || 0) * 100) : -1;
      if (pr !== L.lastW) {
        L.pb.style.display = working ? "block" : "none";
        L.pbi.style.width = Math.max(0, pr) + "%";
        L.lastW = pr;
      }
    }
  }

  /* ---------------- العدادات ---------------- */
  function counts() {
    let working = 0, waiting = 0, done = 0;
    for (const t of state.tasks) {
      if (t.status === "working") working++;
      else if (t.status === "waiting") waiting++;
      else done++;
    }
    return { working, waiting, done };
  }
  let lastCounts = "";
  function updateCounters() {
    const c = counts();
    const k = c.working + "/" + c.waiting + "/" + c.done;
    if (k === lastCounts) return;
    lastCounts = k;
    $("cnt-working").textContent = c.working;
    $("cnt-queued").textContent = c.waiting;
    $("cnt-done").textContent = c.done;
  }

  /* ---------------- رف المهام ---------------- */
  function whoPill(t) {
    const w = t.assignee ? E.workerById(t.assignee) : null;
    if (w) {
      return '<span class="who-pill"><i class="av" style="background:' + w.shirt + '"></i>' +
        esc(w.name) + ' <span style="opacity:.6">· ' + esc(w.role) + "</span></span>";
    }
    if (t.kind === "self") return '<span class="who-pill">مستنياك انت</span>';
    return '<span class="who-pill" style="opacity:.8">توزيع تلقائي</span>';
  }

  function actionsFor(t) {
    const out = [];
    if (t.status === "waiting" || t.status === "working") {
      let opts = '<option value="">توزيع تلقائي</option>';
      for (const w of state.workers) {
        if (t.kind === "self" && !w.desk) continue;
        opts += '<option value="' + w.id + '"' + (t.assignee === w.id ? " selected" : "") + ">" +
          esc(w.name) + "</option>";
      }
      out.push('<select class="btn take" data-assign="' + t.id + '">' + opts + "</select>");
    }
    if (t.kind === "self" && !t.assignee && t.status === "waiting") {
      out.push('<button class="btn ok" data-close="' + t.id + '">خلصتها ✓</button>');
    }
    if (t.status === "working") {
      out.push('<button class="btn" data-close="' + t.id + '">اقفلها</button>');
    }
    if (t.status === "done") {
      out.push('<button class="btn" data-reopen="' + t.id + '">رجّعها للطابور</button>');
    }
    return out.length ? '<div class="task-acts">' + out.join("") + "</div>" : "";
  }

  function renderTasks() {
    const host = $("task-list");
    const f = state.filter || "all";
    const order = { working: 0, waiting: 1, done: 2 };
    let items = state.tasks.filter(t => f === "all" || t.status === f);
    items = items.slice().sort((a, b) => order[a.status] - order[b.status]);

    if (!items.length) {
      host.innerHTML = '<div class="empty">مفيش مهام هنا</div>';
      return;
    }
    host.innerHTML = items.map(t => {
      const pct = Math.round((t.progress || 0) * 100);
      const bar = t.status === "working"
        ? '<div class="bar"><i style="width:' + pct + '%"></i></div>' : "";
      return '<article class="task st-' + t.status + '" data-task="' + t.id + '">' +
        '<div class="task-top"><h3 class="task-title">' + esc(t.title) + "</h3>" +
        '<span class="chip st-' + t.status + '">' + STATUS_AR[t.status] + "</span></div>" +
        '<div class="task-meta">' +
        '<span class="kind k-' + t.kind + '">' + (t.kind === "agent" ? "المساعد" : "أنا") + "</span>" +
        '<span class="kind">' + (SRC_AR[t.source] || "بالإيد") + "</span>" +
        whoPill(t) + "</div>" + bar + actionsFor(t) + "</article>";
    }).join("");
    updateBars();
  }

  function updateBars() {
    for (const t of state.tasks) {
      if (t.status !== "working") continue;
      const el = document.querySelector('[data-task="' + t.id + '"] .bar i');
      if (el) el.style.width = Math.round((t.progress || 0) * 100) + "%";
    }
  }

  function renderFoot() {
    const c = counts();
    const free = state.workers.filter(E.isFree).length;
    const empty = M.DESK_POS.length - state.workers.filter(w => w.desk != null).length;
    $("shelf-foot").innerHTML =
      "<span>فاضيين: " + free + " من " + state.workers.length + "</span>" +
      "<span>مكاتب فاضية: " + empty + "</span>";
    return c;
  }

  function refreshUI() {
    updateCounters();
    renderTasks();
    renderFoot();
    fillWorkerSelect();
  }

  /* ---------------- الاتصال بالسيرفر ----------------
     كل حاجة بتتظبط من window.YAWMY_CONFIG في index.html:
       endpoint, pollMs, tokenMeta, token,
       authHeader ("Authorization"), authScheme ("Bearer"),
       tasksPath ("/api/office/tasks"), taskPath ("/api/office/tasks/{id}")
  */
  const CFGX = window.YAWMY_CONFIG || {};
  const warned = {};

  function warnOnce(key, msg) {
    if (warned[key]) return;
    warned[key] = true;
    toast(msg);
  }

  function getToken() {
    if (CFGX.token) return String(CFGX.token);
    const name = CFGX.tokenMeta || "office-token";
    const m = document.querySelector('meta[name="' + name + '"]');
    return m ? (m.getAttribute("content") || "").trim() : "";
  }

  function apiHeaders() {
    const h = { Accept: "application/json", "Content-Type": "application/json" };
    const tok = getToken();
    if (tok) {
      const name = CFGX.authHeader || "Authorization";
      const scheme = CFGX.authScheme === undefined ? "Bearer" : CFGX.authScheme;
      h[name] = scheme ? scheme + " " + tok : tok;
    }
    return h;
  }

  /* المسارات النسبية بتتحل على أصل الـ endpoint، وإلا على أصل الصفحة */
  function resolveUrl(p) {
    if (/^https?:\/\//i.test(p)) return p;
    let base = "";
    const ep = state.endpoint || "";
    const m = ep.match(/^(https?:\/\/[^/]+)/i);
    if (m) base = m[1];
    else if (location.origin && location.origin !== "null") base = location.origin;
    if (!base) return p;
    return base.replace(/\/$/, "") + (p.charAt(0) === "/" ? p : "/" + p);
  }

  function tasksUrl() {
    return resolveUrl(CFGX.tasksPath || "/api/office/tasks");
  }
  function taskUrl(id) {
    const tpl = CFGX.taskPath || "/api/office/tasks/{id}";
    return resolveUrl(tpl.replace("{id}", encodeURIComponent(id)));
  }

  /* في وضع الموك مفيش سيرفر: بترجع نجاح فاضي عشان السلوك القديم يفضل زي ما هو */
  function apiWrite(method, url, body) {
    if (!state.endpoint) return Promise.resolve(null);
    return fetch(url, {
      method: method,
      headers: apiHeaders(),
      credentials: "same-origin",
      body: body ? JSON.stringify(body) : undefined
    }).then(function (res) {
      if (!res.ok) throw new Error("HTTP " + res.status);
      return res.json().then(function (j) { return j; }).catch(function () { return null; });
    });
  }

  function rawWorkerId(id) {
    if (!id) return null;
    const m = /^w(\d+)$/.exec(String(id));
    return m ? Number(m[1]) : id;
  }

  function taskPayload(t) {
    return {
      title: t.title,
      kind: t.kind,
      /* التخصص بيتبعت بس لو المستخدم اختار موظف بإيده — غير كده السيرفر بيوزّع */
      role_key: t.assignment === "manual" ? (t.role_key || null) : null,
      source: t.source || "manual",
      status: t.status,
      assignment: t.assignment || "auto",
      assignee: t.assignee || null,
      worker_id: rawWorkerId(t.assignee),
      progress: Math.round((t.progress || 0) * 100) / 100
    };
  }

  /* المكوّن */
  function fillWorkerSelect() {
    const sel = $("c-who");
    const cur = sel.value;
    let html = '<option value="">توزيع تلقائي</option>';
    for (const w of state.workers) {
      html += '<option value="' + w.id + '">' + esc(w.name) + " — " + esc(w.role) + "</option>";
    }
    if (sel.innerHTML !== html) {
      sel.innerHTML = html;
      sel.value = cur && state.workers.some(w => w.id === cur) ? cur : "";
    }
  }

  function guessRole(title) {
    /* الكلمة اللي بتيجي الأول في العنوان بتكسب — نفس منطق OfficeRouter */
    const t = String(title).toLowerCase();
    let best = null, pos = Infinity;
    for (const g of ROLE_GUESS) {
      const i = t.indexOf(g[0]);
      if (i !== -1 && i < pos) { pos = i; best = g[1]; }
    }
    return best || (window.YAWMY_CONFIG || {}).fallbackRole || "research";
  }

  let toastTimer = null;
  function toast(msg) {
    const el = $("toast");
    el.textContent = msg;
    el.classList.add("is-on");
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => el.classList.remove("is-on"), 2600);
  }

  function addTask(title, kind, workerId) {
    const w = workerId ? E.workerById(workerId) : null;
    const t = {
      id: "n" + (++state.seq),
      title: title,
      kind: kind,
      role_key: w ? w.role_key : guessRole(title),
      source: "manual",
      status: "waiting",
      assignment: w ? "manual" : "auto",
      assignee: w ? w.id : null,
      progress: 0,
      duration: kind === "self" ? null : 24 + Math.random() * 20,
      created_at: new Date().toISOString(),
      done_at: null,
      note: null,
      _pending: true
    };
    state.tasks.unshift(t);
    if (w) E.assignTo(t, w.id, true);
    state.version++;
    refreshUI();
    toast(w ? "المهمة اتبعتت لـ " + w.name : (kind === "self" ? "المهمة بقت على رفك" : "المهمة في الطابور"));

    if (!state.endpoint) return;
    apiWrite("POST", tasksUrl(), taskPayload(t)).then(function (saved) {
      t._pending = false;
      if (saved && saved.id) {
        const old = t.id;
        t.id = saved.id;
        for (const ww of state.workers) if (ww.taskId === old) ww.taskId = saved.id;
      }
      if (saved) {
        const merged = normalizeTask(saved);
        for (const k in merged) if (k !== "_pending") t[k] = merged[k];
      }
      state.version++; refreshUI();
    }).catch(function () {
      state.tasks = state.tasks.filter(function (x) { return x !== t; });
      for (const ww of state.workers) {
        if (ww.taskId === t.id) { ww.taskId = null; ww.intent = ""; ww.mode = "seat"; }
      }
      state.version++; refreshUI();
      toast("مقدرتش أحفظ المهمة — رجعت زي ما كانت");
    });
  }

  function normalizeTask(t) {
    const o = Object.assign({}, t);
    o.progress = typeof o.progress === "number" ? o.progress : (parseFloat(o.progress) || 0);
    o.duration = (o.duration == null || o.duration === "") ? null : Number(o.duration);
    return o;
  }

  /* تغيير حالة مهمة (قفل / إرجاع) مع رجوع لورا لو الحفظ فشل */
  function setTaskStatus(t, status) {
    const prev = { status: t.status, progress: t.progress, done_at: t.done_at };
    if (status === "done") { E.finishTask(t); t._doneLocal = false; }
    else E.reopenTask(t);
    refreshUI();
    if (!state.endpoint) {
      toast(status === "done" ? "المهمة اتقفلت" : "رجعت للطابور");
      return;
    }
    const body = status === "done"
      ? { status: "done", progress: 1 }
      : { status: "waiting", progress: 0 };
    apiWrite("PATCH", taskUrl(t.id), body).then(function () {
      toast(status === "done" ? "المهمة اتقفلت" : "رجعت للطابور");
    }).catch(function () {
      t.status = prev.status;
      t.progress = prev.progress;
      t.done_at = prev.done_at;
      if (prev.status === "working" && t.assignee) {
        const w = E.workerById(t.assignee);
        if (w && !w.taskId) w.taskId = t.id;
      }
      state.version++; refreshUI();
      toast("مقدرتش أحفظ التغيير — رجعت زي ما كانت");
    });
  }

  /* تغيير المسؤول مع رجوع لورا لو الحفظ فشل */
  function reassign(t, workerId) {
    const prev = { assignee: t.assignee, assignment: t.assignment, status: t.status };
    if (!workerId) {
      t.assignee = null; t.assignment = "auto"; t.status = "waiting";
    } else {
      E.assignTo(t, workerId, true);
    }
    state.version++; refreshUI();
    const w2 = workerId ? E.workerById(workerId) : null;
    const okMsg = workerId ? "مسندة لـ " + (w2 ? w2.name : "؟") : "رجعت للتوزيع التلقائي";

    if (!state.endpoint) { toast(okMsg); return; }
    apiWrite("PATCH", taskUrl(t.id), {
      assignee: t.assignee,
      worker_id: rawWorkerId(t.assignee),
      assignment: t.assignment,
      status: t.status
    }).then(function () {
      toast(okMsg);
    }).catch(function () {
      for (const ww of state.workers) {
        if (ww.taskId === t.id && ww.id !== prev.assignee) { ww.taskId = null; ww.intent = ""; }
      }
      t.assignee = prev.assignee;
      t.assignment = prev.assignment;
      t.status = prev.status;
      if (prev.status === "working" && prev.assignee) {
        const w = E.workerById(prev.assignee);
        if (w && !w.taskId) w.taskId = t.id;
      }
      state.version++; refreshUI();
      toast("مقدرتش أغيّر المسؤول — رجعت زي ما كانت");
    });
  }

  /* ---------------- الأحداث ---------------- */
  function wire() {
    $("tabs").addEventListener("click", (e) => {
      const b = e.target.closest(".tab");
      if (!b) return;
      state.filter = b.dataset.filter;
      for (const el of $("tabs").querySelectorAll(".tab")) el.classList.toggle("is-on", el === b);
      renderTasks();
    });

    $("c-kind").addEventListener("click", (e) => {
      const b = e.target.closest(".seg-btn");
      if (!b) return;
      state.cKind = b.dataset.kind;
      for (const el of $("c-kind").querySelectorAll(".seg-btn")) el.classList.toggle("is-on", el === b);
    });

    $("composer").addEventListener("submit", (e) => {
      e.preventDefault();
      const input = $("c-title");
      const title = input.value.trim();
      if (!title) { input.focus(); return; }
      addTask(title, state.cKind || "agent", $("c-who").value || null);
      input.value = "";
      $("c-who").value = "";
    });

    $("task-list").addEventListener("click", (e) => {
      const c = e.target.closest("[data-close]");
      if (c) {
        const t = state.tasks.find(x => x.id === c.dataset.close);
        if (t) setTaskStatus(t, "done");
        return;
      }
      const r = e.target.closest("[data-reopen]");
      if (r) {
        const t = state.tasks.find(x => x.id === r.dataset.reopen);
        if (t) setTaskStatus(t, "waiting");
      }
    });

    $("task-list").addEventListener("change", (e) => {
      const s = e.target.closest("[data-assign]");
      if (!s) return;
      const t = state.tasks.find(x => x.id === s.dataset.assign);
      if (!t) return;
      reassign(t, s.value || null);
    });
  }

  /* ---------------- التشغيل ---------------- */
  let bgCanvas = null, ctx = null, last = 0, uiClock = 0, lastVer = -1;

  function applyData(data) {
    state.tasks = (data.tasks || []).map(t => Object.assign({}, t));
    state.workers = (data.workers || []).map((cfg, i) => {
      const w = E.makeWorker(cfg, i);
      w.hairStyle = i % 4;
      return w;
    });
    state.seq = 100;
    state.filter = "all";
    state.cKind = "agent";

    for (const t of state.tasks) {
      if (t.status === "working" && t.assignee) {
        const w = E.workerById(t.assignee);
        if (w) w.taskId = t.id;
      }
    }
    /* ترتيب البداية: اللي معاه شغل على مكتبه، والباقي بينزل الاستراحة */
    const spawns = [[70, 192], [150, 192], [230, 192], [310, 192],
    [390, 192], [470, 194], [560, 194], [650, 196], [740, 198]];
    const OPENING = ["pongL", "pongR", "sofa1", "coffee", "poolL", "bean", "sofa2", "meet1"];
    let si = 0, oi = 0;
    for (const w of state.workers) {
      const t = E.taskOf(w);
      if (t && t.status === "working" && w.seat) {
        w.mode = "seat"; w.pose = "sit"; w.dir = "down";
        w.x = w.seat.x; w.y = w.seat.y;
      } else {
        const p = spawns[si++ % spawns.length];
        w.x = p[0]; w.y = p[1]; w.mode = "idle"; w.pose = "stand";
        const want = E.SPOTS.find(o => o.id === OPENING[oi++]);
        if (want && !want.taken && E.goTo(w, want.x, want.y, "spot")) {
          want.taken = w.id; w.spot = want.id;
        }
      }
    }
  }

  /* تحديث العمال من غير ما نرجّعهم لباب المكتب */
  function syncWorkers(list) {
    const seen = {};
    list.forEach(function (cfg, i) {
      seen[cfg.id] = true;
      let w = state.workers.find(function (x) { return x.id === cfg.id; });
      if (!w) {
        w = E.makeWorker(cfg, i);
        w.hairStyle = i % 4;
        w.x = 756; w.y = 212; w.mode = "idle"; w.pose = "stand";
        state.workers.push(w);
        state.effects.push({ kind: "hire", x: w.x, y: w.y - 40, t: 0, name: w.name });
        return;
      }
      w.name = cfg.name || w.name;
      w.role = cfg.role || w.role;
      w.role_key = cfg.role_key || w.role_key;
      w.shirt = cfg.shirt || w.shirt;
      w.pants = cfg.pants || w.pants;
      w.skin = cfg.skin || w.skin;
      w.hair = cfg.hair || w.hair;
      w.idle_line = cfg.idle_line || w.idle_line;
      w.work_line = cfg.work_line || w.work_line;
      const desk = cfg.desk_index == null ? null : Number(cfg.desk_index);
      if (desk !== w.desk) {
        w.desk = desk;
        w.seat = (desk != null && desk >= 0 && desk < M.DESK_POS.length) ? M.seatOf(desk) : null;
        if (w.mode === "seat" || w.intent === "seat") { w.mode = "idle"; w.intent = ""; }
      }
    });
    for (let i = state.workers.length - 1; i >= 0; i--) {
      const w = state.workers[i];
      if (!seen[w.id]) {
        if (w.spot) E.releaseSpot(w);
        state.workers.splice(i, 1);
      }
    }
  }

  function mergeTask(local, remote) {
    const r = normalizeTask(remote);
    /* المهمة بدأت هنا والسيرفر لسه ما اتبلّغش: متقلبهاش طابور (ده اللي كان بيرجّع
       كل الموظفين يقوموا ويقعدوا تاني مع كل تحديث) — إلا لو اتسندت لحد تاني */
    if (local.status === "working" && r.status === "waiting" &&
        (!r.assignee || r.assignee === local.assignee)) {
      r.status = "working";
      r.assignee = local.assignee;
      r.startedAt = local.startedAt;
    }
    /* خلصت هنا والبلاغ لسه في السكة */
    if (local.status === "done" && (local._doneLocal || local._doneSending) && r.status !== "done") {
      r.status = "done"; r.progress = 1; r.done_at = local.done_at;
      r._doneLocal = local._doneLocal; r._doneSending = local._doneSending;
    }
    if (local.status === "working" && r.status === "working") {
      r.progress = Math.max(local.progress || 0, r.progress || 0);
      r._sentAt = local._sentAt;
    }
    r._pending = false;
    return r;
  }

  function applyRemote(data) {
    if (!data) return;
    syncWorkers(data.workers || []);
    const incoming = data.tasks || [];
    const ids = {};
    incoming.forEach(function (t) { ids[t.id] = true; });
    const next = incoming.map(function (t) {
      const local = state.tasks.find(function (x) { return x.id === t.id; });
      return local ? mergeTask(local, t) : normalizeTask(t);
    });
    /* سيب المهام اللي لسه بتترفع للسيرفر */
    for (const t of state.tasks) if (t._pending && !ids[t.id]) next.push(t);
    state.tasks = next;

    for (const w of state.workers) w.taskId = null;
    for (const t of state.tasks) {
      if (t.status === "working" && t.assignee) {
        const w = E.workerById(t.assignee);
        if (w && !w.taskId) w.taskId = t.id;
      }
    }
    state.version++;
  }

  function signature(data) {
    const t = (data.tasks || []).map(function (x) {
      return [x.id, x.status, x.assignee, x.kind].join(":");
    }).join("|");
    const w = (data.workers || []).map(function (x) {
      return [x.id, x.desk_index, x.name, x.role_key].join(":");
    }).join("|");
    return t + "#" + w;
  }

  function loop(now) {
    if (!last) last = now;
    let dt = (now - last) / 1000;
    last = now;
    if (dt > 0.06) dt = 0.06;
    if (dt < 0) dt = 0;

    E.update(dt);
    D.drawScene(ctx, bgCanvas, state.t);
    updateLabels();

    uiClock += dt;
    if (uiClock > 0.25) {
      uiClock = 0;
      updateCounters();
      updateBars();
      renderFoot();
      if (state.version !== lastVer) { lastVer = state.version; renderTasks(); }
    }

    /* بلّغ السيرفر بالتقدّم — مرة كل ٨ ثواني للمهمة، ومش بنكرر المحاولة لو فشلت */
    if (state.endpoint) {
      for (const t of state.tasks) {
        /* مهمة خلصت في المحاكاة: نبلّغ مرة واحدة عشان متترجعش للطابور مع أول تحديث */
        if (t._doneLocal && !t._pending && String(t.id).charAt(0) !== "n") {
          t._doneLocal = false;
          t._doneSending = true;
          apiWrite("PATCH", taskUrl(t.id), { status: "done" }).then(function () {
            t._doneSending = false;
          }).catch(function () {
            t._doneSending = false;
            warnOnce("done", "مش قادر أحفظ إن المهمة خلصت");
          });
          continue;
        }
        if (t.status !== "working" || t._pending || t._progressBlocked) continue;
        if (String(t.id).charAt(0) === "n") continue;
        if (state.t - (t._sentAt || 0) < 8) continue;
        t._sentAt = state.t;
        const val = Math.round((t.progress || 0) * 100) / 100;
        apiWrite("PATCH", taskUrl(t.id), { status: "working", progress: val }).catch(function () {
          t._progressBlocked = true;
          warnOnce("progress", "مش قادر أحفظ التقدّم — الشغل شغال عادي");
        });
      }
    }
    requestAnimationFrame(loop);
  }

  function tickClock() {
    const d = new Date();
    const hh = String(d.getHours()).padStart(2, "0");
    const mm = String(d.getMinutes()).padStart(2, "0");
    $("now").textContent = hh + ":" + mm;
  }

  function boot() {
    E.buildGrid();
    bgCanvas = M.buildStatic();
    const canvas = $("office");
    ctx = canvas.getContext("2d");
    ctx.imageSmoothingEnabled = false;

    /* لو فيه endpoint بنعتمد على السيرفر لوحده — مفيش داتا وهمية تظهر في الإنتاج */
    if (CFGX.endpoint) applyData({ workers: [], tasks: [] });
    else applyData(window.YAWMY_DATA || { workers: [], tasks: [] });
    ensureLabels();
    wire();
    refreshUI();
    tickClock();
    setInterval(tickClock, 20000);

    /* القراءة من الـ API لو فيه endpoint متظبط */
    if (CFGX.endpoint) {
      state.endpoint = CFGX.endpoint;
      let got = false;
      const pull = () => {
        fetch(state.endpoint, {
          headers: apiHeaders(),
          credentials: "same-origin"
        }).then(function (r) {
          if (!r.ok) throw new Error("HTTP " + r.status);
          return r.json();
        }).then(function (json) {
          got = true;
          const sig = signature(json);
          if (sig === state.lastSig) return;
          state.lastSig = sig;
          applyRemote(json);
          ensureLabels();
          refreshUI();
        }).catch(function () {
          if (!got) warnOnce("pull", "مش قادر أجيب بيانات المكتب — بجرّب تاني");
        });
      };
      pull();
      setInterval(pull, CFGX.pollMs || 6000);
    }

    requestAnimationFrame(loop);
  }

  if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", boot);
  else boot();
})();
