(function(){
  const $ = (sel, root=document) => root.querySelector(sel);
  const $$ = (sel, root=document) => Array.from(root.querySelectorAll(sel));

  const splash = $('#splash-screen');
  if (splash) {
    const bar = $('#splash-bar');
    const pct = $('#splash-pct');
    let progress = 0;
    const tick = setInterval(() => {
      progress = Math.min(progress + (progress < 70 ? 2 : progress < 90 ? 1 : 0.5), 100);
      if (bar) bar.style.width = progress + '%';
      if (pct) pct.textContent = Math.round(progress) + '%';
      if (progress >= 100) clearInterval(tick);
    }, 40);
    setTimeout(() => {
      splash.classList.add('done');
      setTimeout(() => splash.remove(), 520);
    }, 1900);
  }

  $$('.logout-btn').forEach(btn => {
    btn.addEventListener('click', () => btn.closest('.logout-wrap').classList.toggle('open'));
  });
  document.addEventListener('click', (e) => {
    if (!e.target.closest('.logout-wrap')) {
      $$('.logout-wrap.open').forEach(el => el.classList.remove('open'));
    }
  });

  $$('[data-confirm]').forEach(form => {
    form.addEventListener('submit', e => {
      if (!confirm(form.getAttribute('data-confirm'))) e.preventDefault();
    });
  });

  $$('[data-hint-open]').forEach(btn => {
    btn.addEventListener('click', () => {
      const id = btn.getAttribute('data-hint-open');
      const modal = document.getElementById('hint-modal-' + id);
      if (modal) modal.classList.remove('hidden');
    });
  });
  $$('[data-close-modal]').forEach(btn => {
    btn.addEventListener('click', () => btn.closest('.modal-backdrop').classList.add('hidden'));
  });

  const addHint = $('#add-hint-row');
  if (addHint) {
    addHint.addEventListener('click', () => {
      const list = $('#hint-rows');
      const index = list.children.length + 1;
      const row = document.createElement('div');
      row.className = 'hint-input-row';
      row.innerHTML = `<input class="input" name="hint_text[]" placeholder="Hint ${index} text"><input class="input" name="hint_cost[]" type="number" min="0" value="15" placeholder="pts">`;
      list.appendChild(row);
    });
  }

  const copyBtn = $('#copy-qr');
  if (copyBtn) {
    copyBtn.addEventListener('click', async () => {
      const text = copyBtn.getAttribute('data-copy') || '';
      try { await navigator.clipboard.writeText(text); } catch(e) {}
      const old = copyBtn.textContent;
      copyBtn.textContent = 'COPIED!';
      setTimeout(() => copyBtn.textContent = old, 1600);
    });
  }

  const qrGrid = $('#qr-grid');
  if (qrGrid) {
    const value = qrGrid.getAttribute('data-value') || '';
    const size = 25;
    function hash(x, y) {
      let h = 2166136261;
      const s = value + ':' + x + ':' + y;
      for (let i = 0; i < s.length; i++) { h ^= s.charCodeAt(i); h += (h<<1)+(h<<4)+(h<<7)+(h<<8)+(h<<24); }
      return Math.abs(h >>> 0);
    }
    function finder(x,y) {
      const zones = [[0,0],[18,0],[0,18]];
      for (const [zx,zy] of zones) {
        if (x>=zx && x<zx+7 && y>=zy && y<zy+7) {
          const bx=x-zx, by=y-zy;
          return bx===0||by===0||bx===6||by===6||(bx>=2&&bx<=4&&by>=2&&by<=4);
        }
      }
      return null;
    }
    for (let y=0;y<size;y++) {
      for (let x=0;x<size;x++) {
        const cell = document.createElement('span');
        const f = finder(x,y);
        const on = f === null ? ((hash(x,y) + x*y + x + y) % 5 < 2) : f;
        cell.className = 'qr-cell' + (on ? ' on' : '');
        qrGrid.appendChild(cell);
      }
    }
  }

  const dlQr = $('#download-qr');
  if (dlQr) {
    dlQr.addEventListener('click', () => {
      const grid = $('#qr-grid');
      if (!grid) return;
      html2canvasFallback(grid);
    });
  }

  function html2canvasFallback(grid) {
    const canvas = document.createElement('canvas');
    const size = 500, cells = 25, cell = size / cells;
    canvas.width = size; canvas.height = size;
    const ctx = canvas.getContext('2d');
    ctx.fillStyle = '#fff'; ctx.fillRect(0,0,size,size);
    $$('.qr-cell', grid).forEach((el, i) => {
      if (el.classList.contains('on')) {
        const x = i % cells, y = Math.floor(i / cells);
        ctx.fillStyle = '#010101'; ctx.fillRect(x*cell, y*cell, cell, cell);
      }
    });
    const a = document.createElement('a');
    a.href = canvas.toDataURL('image/png');
    a.download = 'circuitctf-qr.png';
    a.click();
  }
})();
