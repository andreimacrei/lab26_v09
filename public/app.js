const $ = id => document.getElementById(id);
$('calculator')?.addEventListener('submit', async event => {
    event.preventDefault();
    $('calc-error').textContent = '';
    try {
        const data = {metriPatrati: Number($('metri').value), laDomiciliu: $('domiciliu').checked, vizite: Number($('vizite').value)};
        const res = await fetch('/api/comenzi-covoare', {method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify(data)});
        const result = await res.json();
        if (!res.ok) throw new Error(result.error || `HTTP ${res.status}`);
        $('total').textContent = `${result.cost} lei`;
        $('detalii').textContent = `${data.metriPatrati} m² · ${data.vizite} vizite · ${data.laDomiciliu ? 'cu transport' : 'fără transport'}`;
    } catch (e) { $('calc-error').textContent = e.message; $('total').textContent = '—'; }
});
$('health')?.addEventListener('click', async () => {
    try { const res = await fetch('/health'); $('health-result').textContent = `HTTP ${res.status}\n${JSON.stringify(await res.json(),null,2)}`; }
    catch (e) { $('health-result').textContent = e.message; }
});
