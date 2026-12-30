/* Runs in the page head: sets dark mode and hides the page while another language loads, so nothing flashes. */
(function (d, s) {
	var c = {}, m, l;
	try { c = JSON.parse(document.getElementById('rc-config').textContent); } catch (e) {}
	try { m = s.getItem('rc-mode'); l = s.getItem('rc-lang'); } catch (e) {}
	m = m || c.mode0 || 'light';
	if (m === 'auto') { m = matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'; }
	if (m === 'dark') { d.dataset.mode = 'dark'; }
	l = l || c.lang0 || 'en';
	if (l !== 'en' && (c.langs || []).indexOf(l) > 0) {
		d.dataset.wait = 1;
		if (l === 'ar') { d.dir = 'rtl'; }
		setTimeout(function () { delete d.dataset.wait; }, 2500);
	}
})(document.documentElement, window.localStorage || { getItem: function () { return null; } });
