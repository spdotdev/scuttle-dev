// Particle picture: a fixed set of dots that morph into a shape. Starts on our logo; hovering a card
// morphs the dots into that card's shape. Shapes are sampled from drawn outlines, so one code path handles them all.
// The morph is a timed tween (about 1.3 s): every dot leaves from where it is now, after its own small delay, along a
// curved path, and settles with an ease-in-out, so the picture visibly flows from one image into the next. A new
// hover in mid-flight starts from the dots' current places. Moving off the cards flows the dots back into the logo.
(function () {
  var canvas = document.getElementById('pt');
  if (!canvas || !canvas.getContext) return;
  var ctx = canvas.getContext('2d');
  var N = 900;                       // dots, the same count for every shape so the morph is one-to-one
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var accent = getComputedStyle(document.documentElement).getPropertyValue('--acc').trim() || '#0d9488';
  var dots = [], targets = {}, current = 'logo', W = 0, H = 0, raf = 0, t0 = 0, DUR = 1300, SIDE = 400;
  var cards = document.querySelectorAll('[data-shape]');
  var logoImg = new Image();
  logoImg.src = canvas.getAttribute('data-logo') || '/vendor/splotnikov/logo.svg';

  // Outline of each shape, drawn on a unit square (0..1) and scaled to the canvas.
  var draw = {
    logo: function (c, s) {
      // The scuttle.dev mark drawn directly: three layered rounded squares, viewBox 22 8 92 74, fitted to the square.
      var k = s / 92, oy = (s - 74 * k) / 2;
      function sq(x, y) {
        c.beginPath();
        if (c.roundRect) { c.roundRect((x - 22) * k, (y - 8) * k + oy, 36 * k, 36 * k, 8 * k); } else { c.rect((x - 22) * k, (y - 8) * k + oy, 36 * k, 36 * k); }
        c.lineWidth = 5.5 * k; c.strokeStyle = '#000'; c.stroke();
      }
      sq(30, 38); sq(50, 27); sq(70, 16);
    },
    agents: function (c, s) {
      var pts = [[0.5, 0.2], [0.22, 0.75], [0.78, 0.75]];
      c.lineWidth = s * 0.03; c.strokeStyle = '#000';
      c.beginPath(); c.moveTo(pts[0][0] * s, pts[0][1] * s); c.lineTo(pts[1][0] * s, pts[1][1] * s); c.lineTo(pts[2][0] * s, pts[2][1] * s); c.closePath(); c.stroke();
      pts.forEach(function (p) { c.beginPath(); c.arc(p[0] * s, p[1] * s, s * 0.11, 0, Math.PI * 2); c.fillStyle = '#000'; c.fill(); });
    },
    modern: function (c, s) {
      c.fillStyle = '#000';
      [0.22, 0.46, 0.7].forEach(function (y, i) {
        c.beginPath(); c.moveTo(0.1 * s, (y + 0.1) * s); c.lineTo(0.5 * s, y * s); c.lineTo(0.9 * s, (y + 0.1) * s); c.lineTo(0.5 * s, (y + 0.2) * s); c.closePath(); c.fill();
      });
    },
    security: function (c, s) {
      c.fillStyle = '#000'; c.beginPath();
      c.moveTo(0.5 * s, 0.1 * s); c.lineTo(0.85 * s, 0.22 * s); c.lineTo(0.85 * s, 0.5 * s);
      c.quadraticCurveTo(0.85 * s, 0.8 * s, 0.5 * s, 0.92 * s); c.quadraticCurveTo(0.15 * s, 0.8 * s, 0.15 * s, 0.5 * s);
      c.lineTo(0.15 * s, 0.22 * s); c.closePath(); c.fill();
    },
    architecture: function (c, s) {
      c.fillStyle = '#000';
      [[0.1, 0.1], [0.6, 0.1], [0.1, 0.6], [0.6, 0.6]].forEach(function (p) { c.fillRect(p[0] * s, p[1] * s, s * 0.3, s * 0.3); });
    }
  };

  // Sample a shape: draw it on a scratch canvas, keep the pixels that are filled, and spread N points over them.
  function sample(name, size) {
    var off = document.createElement('canvas'); off.width = size; off.height = size;
    var c = off.getContext('2d'); c.clearRect(0, 0, size, size);
    draw[name](c, size);
    var d = c.getImageData(0, 0, size, size).data, pts = [];
    for (var y = 0; y < size; y += 2) for (var x = 0; x < size; x += 2) if (d[(y * size + x) * 4 + 3] > 20) pts.push([x / size, y / size]);
    if (!pts.length) pts.push([0.5, 0.5]);
    var out = [];
    for (var i = 0; i < N; i++) out.push(pts[Math.floor((i * pts.length) / N)]);
    return out;
  }

  function layout() {
    var r = canvas.getBoundingClientRect(), dpr = Math.min(window.devicePixelRatio || 1, 2);
    W = Math.max(1, Math.round(r.width)); H = Math.max(1, Math.round(r.height));
    canvas.width = W * dpr; canvas.height = H * dpr; ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    var side = Math.min(W, H) * 0.9, ox = (W - side) / 2, oy = (H - side) / 2; SIDE = side;
    targets = {};
    Object.keys(draw).forEach(function (k) {
      targets[k] = sample(k, 160).map(function (p) { return [ox + p[0] * side, oy + p[1] * side]; });
    });
    var first = !dots.length;
    if (first) dots = targets.logo.map(function (t) { return { x: t[0] + (Math.random() - 0.5) * W, y: t[1] + (Math.random() - 0.5) * H, t: t, sx: 0, sy: 0, dl: 0, am: 0 }; });
    dots.forEach(function (d, i) { d.t = targets[current][i]; });
    if (!reduce) begin(first ? 1700 : 500);   // first: the dots gather into the logo; later: they settle again after a resize
    if (reduce) { dots.forEach(function (d) { d.x = d.t[0]; d.y = d.t[1]; }); paint(); }
  }

  function paint() {
    ctx.clearRect(0, 0, W, H);
    ctx.fillStyle = accent;
    for (var i = 0; i < dots.length; i++) { ctx.fillRect(dots[i].x, dots[i].y, 2, 2); }
  }

  function ease(x) { return x < 0.5 ? 4 * x * x * x : 1 - Math.pow(-2 * x + 2, 3) / 2; }

  // Start a tween from where every dot is now to its new target: a delay of its own and a sideways bow of its own.
  function begin(dur) {
    DUR = dur || 1300; t0 = performance.now();
    dots.forEach(function (d) {
      d.sx = d.x; d.sy = d.y;
      d.dl = Math.random() * 0.3;                       // share of the time this dot waits before it leaves
      d.am = (Math.random() - 0.5) * 0.5 * SIDE;        // how far its path bows to the side
    });
    if (!raf) raf = requestAnimationFrame(step);
  }

  function step(now) {
    var p = Math.min(1, ((now || performance.now()) - t0) / DUR);
    for (var i = 0; i < dots.length; i++) {
      var d = dots[i], local = Math.min(1, Math.max(0, (p - d.dl) / (1 - d.dl))), e = ease(local);
      var dx = d.t[0] - d.sx, dy = d.t[1] - d.sy, len = Math.sqrt(dx * dx + dy * dy) || 1;
      var bow = Math.sin(Math.PI * e) * d.am * Math.min(1, len / (SIDE * 0.5));
      d.x = d.sx + dx * e + (-dy / len) * bow;
      d.y = d.sy + dy * e + (dx / len) * bow;
    }
    paint();
    raf = p < 1 ? requestAnimationFrame(step) : 0;
  }

  function morph(name) {
    if (!targets[name] || name === current) return;
    current = name;
    dots.forEach(function (d, i) { d.t = targets[name][i]; });
    cards.forEach(function (c) { c.classList.toggle('on', c.getAttribute('data-shape') === name); });
    if (reduce) { dots.forEach(function (d) { d.x = d.t[0]; d.y = d.t[1]; }); paint(); return; }
    begin(1300);
  }

  cards.forEach(function (card) {
    var name = card.getAttribute('data-shape');
    card.addEventListener('mouseenter', function () { morph(name); });
    // Touch and pen: a tap morphs like a hover (iOS may fire no emulated mouseenter on a plain div). Passive, so scrolling is untouched.
    card.addEventListener('pointerdown', function (e) { if (e.pointerType === 'touch' || e.pointerType === 'pen') morph(name); }, { passive: true });
  });
  // Leaving the four cards flows the dots back into the logo.
  var cardBox = cards.length ? cards[0].parentNode : null;
  if (cardBox) {
    cardBox.addEventListener('mouseleave', function () { morph('logo'); });
    // A tap anywhere outside the cards flows the dots back into the logo (the touch twin of mouseleave); a tap on another card just switches.
    document.addEventListener('pointerdown', function (e) { if ((e.pointerType === 'touch' || e.pointerType === 'pen') && !cardBox.contains(e.target)) morph('logo'); }, { passive: true });
  }
  logoImg.onload = function () { layout(); };
  var rz; window.addEventListener('resize', function () { clearTimeout(rz); rz = setTimeout(layout, 150); });
  layout();
})();
