/* BilMaster: калькулятор бильярдной — размер комнаты → размер стола, 3D-модель (CSS 3D, без библиотек) */
(() => {
  const SHORT_CUE = 1.2;          // укороченный кий, м
  const H_TABLE = 0.8;            // высота стола, м
  const RAIL = 0.17;              // борт + резина с каждой стороны, м
  const fmt = (v) => v.toFixed(1).replace('.', ',');
  const fmt2 = (v) => v.toFixed(2).replace(/0$/, '').replace('.', ',');
  const cm = (v) => Math.round(v * 100);

  function init(root) {
    const D = JSON.parse(root.querySelector('script[type="application/json"]').textContent);
    const $ = (s) => root.querySelector(s);
    const inL = $('[name=L]'), inW = $('[name=W]'), rL = $('[name=rL]'), rW = $('[name=rW]');
    const world = $('.rc-world'), scene = $('.rc-scene');
    let game = D.default_game, rot = { x: 58, z: -32 };

    // синхронизация чисел и ползунков
    const pair = (num, rng) => {
      num.addEventListener('input', () => { rng.value = num.value; calc(); });
      rng.addEventListener('input', () => { num.value = rng.value; calc(); });
    };
    pair(inL, rL); pair(inW, rW);
    root.querySelectorAll('[data-game]').forEach((b) => b.addEventListener('click', () => {
      game = b.dataset.game;
      root.querySelectorAll('[data-game]').forEach((x) => x.setAttribute('aria-pressed', String(x === b)));
      calc();
    }));

    // поворот 3D-сцены мышью / пальцем
    let drag = null;
    scene.addEventListener('pointerdown', (e) => { drag = { x: e.clientX, y: e.clientY, r: { ...rot } }; scene.setPointerCapture(e.pointerId); });
    scene.addEventListener('pointermove', (e) => {
      if (!drag) return;
      rot.z = drag.r.z + (e.clientX - drag.x) * 0.4;
      rot.x = Math.max(25, Math.min(75, drag.r.x - (e.clientY - drag.y) * 0.3));
      world.style.transform = `rotateX(${rot.x}deg) rotateZ(${rot.z}deg)`;
    });
    ['pointerup', 'pointercancel'].forEach((ev) => scene.addEventListener(ev, () => { drag = null; }));
    scene.addEventListener('keydown', (e) => {
      const step = { ArrowLeft: [-10, 0], ArrowRight: [10, 0], ArrowUp: [0, -5], ArrowDown: [0, 5] }[e.key];
      if (!step) return;
      e.preventDefault();
      rot.z += step[0]; rot.x = Math.max(25, Math.min(75, rot.x + step[1]));
      world.style.transform = `rotateX(${rot.x}deg) rotateZ(${rot.z}deg)`;
    });

    function evaluate(L, W) {
      const g = D.games[game];
      const out = [];
      for (const [ft, [fl, fw]] of Object.entries(g.sizes).sort((a, b) => b[0] - a[0])) {
        const needL = fl + 2 * g.cue, needW = fw + 2 * g.cue;
        const okL = L >= needL, okW = W >= needW;
        const shortL = L >= fl + 2 * SHORT_CUE, shortW = W >= fw + 2 * SHORT_CUE;
        let st = 'no';
        if (okL && okW) st = 'ok';
        else if ((okL || shortL) && (okW || shortW)) st = 'short';
        out.push({ ft: +ft, fl, fw, needL, needW, okL, okW, st, marginL: L - needL, marginW: W - needW });
      }
      return out;
    }

    function render3d(L, W, pick) {
      const box = scene.getBoundingClientRect();
      const k = Math.min(box.width, box.height * 1.25) / (Math.hypot(L, W) * 1.05);  // px на метр
      const px = (m) => `${(m * k).toFixed(1)}px`;
      const g = D.games[game];
      const f = pick || { fl: 0, fw: 0 };
      const tl = f.fl + 2 * RAIL, tw = f.fw + 2 * RAIL;
      world.style.setProperty('--L', px(L)); world.style.setProperty('--W', px(W));
      world.style.setProperty('--wallH', px(2.6));
      world.style.setProperty('--tl', px(tl)); world.style.setProperty('--tw', px(tw)); world.style.setProperty('--th', px(H_TABLE));
      world.style.setProperty('--fl', px(f.fl)); world.style.setProperty('--fw', px(f.fw));
      world.style.setProperty('--zl', px(f.fl + 2 * g.cue)); world.style.setProperty('--zw', px(f.fw + 2 * g.cue));
      world.style.setProperty('--sl', px(f.fl + 2 * SHORT_CUE)); world.style.setProperty('--sw', px(f.fw + 2 * SHORT_CUE));
      world.style.setProperty('--cue', px(g.cue));
      world.dataset.state = pick ? pick.st : 'none';
      $('.rc-dimL').textContent = fmt(L) + ' м';
      $('.rc-dimW').textContent = fmt(W) + ' м';
      world.style.transform = `rotateX(${rot.x}deg) rotateZ(${rot.z}deg)`;
    }

    function calc() {
      let L = parseFloat(String(inL.value).replace(',', '.')) || 0;
      let W = parseFloat(String(inW.value).replace(',', '.')) || 0;
      if (W > L) [L, W] = [W, L];                       // стол ставим вдоль длинной стены
      const res = evaluate(L, W);
      const ok = res.find((r) => r.st === 'ok');
      const sh = res.find((r) => r.st === 'short');
      const best = ok || sh || null;
      const g = D.games[game];
      const out = $('.rc-result');
      if (!best) {
        const min = res[res.length - 1];
        out.innerHTML = `<b class="rc-big rc-no">Нужна комната побольше</b><p>Для самого компактного стола ${min.ft} футов (${g.name.toLowerCase()}) нужно не меньше <b>${fmt(min.fl + 2 * SHORT_CUE)} × ${fmt(min.fw + 2 * SHORT_CUE)} м</b> с укороченным кием. Посмотрите <a href="${D.links.transformers}">столы-трансформеры и мини-столы</a> или <a href="${D.links.zamer}">вызовите мастера на замер</a>.</p>`;
        render3d(L, W, null);
        return;
      }
      const link = D.links.grid[game]?.[best.ft];
      let note = '';
      if (best.st === 'short') {
        const side = !best.okW && best.okL ? 'у длинных бортов (удар поперёк стола)' : !best.okL && best.okW ? 'у коротких бортов (удар вдоль стола)' : 'у части бортов';
        note = `<p class="rc-warn">Стена мешает полному удару ${side}: до кия ${cm(g.cue)} см не хватает ${-cm(Math.min(best.marginL, best.marginW))} см. Решение — <b>укороченный кий 120–140 см</b> для таких ударов. <a href="${D.links.short_cues}">Подобрать кий →</a></p>`;
      }
      const bigger = ok && sh && sh.ft > ok.ft ? `<p class="rc-alt">Если готовы играть укороченным кием у стены — поместится и <a href="${D.links.grid[game]?.[sh.ft] || D.links.tables}">стол ${sh.ft} футов</a>.</p>` : '';
      const chips = res.filter((r) => r.st !== 'no').map((r) => {
        const u = D.links.grid[game]?.[r.ft] || D.links.tables;
        return `<a class="rc-chip ${r.st === 'ok' ? 'is-ok' : 'is-short'}" href="${u}">${r.ft} фт${r.st === 'short' ? ' *' : ''}</a>`;
      }).join('');
      out.innerHTML = `<span class="rc-lbl">Вам подойдёт</span><b class="rc-big">Стол ${best.ft} футов</b>
        <p>Игровое поле ${fmt2(best.fl)} × ${fmt2(best.fw)} м. Нужна комната от <b>${fmt(best.needL)} × ${fmt(best.needW)} м</b> (кий ${cm(g.cue)} см с каждой стороны). У вас ${fmt(L)} × ${fmt(W)} м.</p>
        ${note}${bigger}<div class="rc-chips">${chips}</div>
        <div class="rc-cta"><a class="bm-btn bm-btn--pop" href="${link || D.links.tables}">Смотреть столы ${best.ft} футов</a><a class="bm-btn bm-btn--line" href="${D.links.zamer}">Бесплатный замер</a></div>`;
      render3d(L, W, best);
    }

    new ResizeObserver(calc).observe(scene);
    calc();
  }

  document.querySelectorAll('.bm-rc').forEach(init);
})();
