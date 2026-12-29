(function () {
  const box = document.createElement('div');
  box.innerHTML = `<button id="cb" class="chat-fab" aria-label="Open assistant"><i class="fa-solid fa-wand-magic-sparkles"></i></button>
  <div id="cp" class="chat-panel" hidden><div class="chat-head">Assistant<button id="cx" class="btn-close btn-close-white" aria-label="Close"></button></div>
  <div id="cl" class="chat-log"></div>
  <form id="cf" class="chat-form"><input id="ci" class="form-control" placeholder="Type your answer" autocomplete="off"><button class="btn btn-brand" aria-label="Send"><i class="fa-solid fa-paper-plane"></i></button></form></div>`;
  document.body.appendChild(box);
  const $ = id => document.getElementById(id), log = $('cl');
  let started = false;
  function add(text, who) { const d = document.createElement('div'); d.className = 'msg ' + who; d.textContent = text; log.appendChild(d); log.scrollTop = log.scrollHeight; }
  function chips(opts) {
    log.querySelectorAll('.chips').forEach(c => c.remove());
    if (!opts.length) return;
    const c = document.createElement('div'); c.className = 'chips';
    opts.forEach(o => { const b = document.createElement('button'); b.type = 'button'; b.className = 'btn btn-sm btn-outline-secondary'; b.textContent = o.label; b.onclick = () => send(o.value, o.label); c.appendChild(b); });
    log.appendChild(c); log.scrollTop = log.scrollHeight;
  }
  async function send(value, label) {
    if (value !== '') add(label || value, 'me');
    log.querySelectorAll('.chips').forEach(c => c.remove());
    const fd = new FormData(); fd.append('csrf', CSRF); fd.append('msg', value);
    try {
      const r = await (await fetch('chat_api.php', { method: 'POST', body: fd })).json();
      add(r.reply, 'bot'); chips(r.options);
      if (/^Created|^Assigned/.test(r.reply)) setTimeout(() => location.reload(), 2500);
    } catch (e) { add('Something went wrong. Reload the page and try again.', 'bot'); }
  }
  $('cb').onclick = () => { $('cp').hidden = false; $('cb').hidden = true; if (!started) { started = true; send(''); } $('ci').focus(); };
  $('cx').onclick = () => { $('cp').hidden = true; $('cb').hidden = false; };
  $('cf').onsubmit = ev => { ev.preventDefault(); const v = $('ci').value.trim(); if (v) { $('ci').value = ''; send(v); } };
})();
