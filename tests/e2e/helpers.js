// Shared helpers for the ccenter smoke tests.
const { execFileSync } = require('node:child_process');
const path = require('node:path');

const cfg = {
  base: process.env.BASE_URL || 'http://localhost:8083',
  project: process.env.COMPOSE_PROJECT || 'ccenter-83',
  admin: process.env.ADMIN_NAME || 'admin',
  pass: process.env.ADMIN_PASS || 'Admin-pass-123',
  composeDir: path.resolve(__dirname, '..'),
};

function compose(args, input) {
  return execFileSync('docker', ['compose', '-p', cfg.project, ...args],
    { cwd: cfg.composeDir, encoding: 'utf8', input, stdio: ['pipe', 'pipe', 'pipe'] });
}

const phpLog = () => compose(['exec', '-T', 'web', 'cat', '/var/log/php_errors.log']);
const clearPhpLog = () => compose(['exec', '-T', 'web', 'sh', '-c', ': > /var/log/php_errors.log']);
const dropAdminMenuCache = () => compose(['exec', '-T', 'web', 'sh', '-c', 'rm -f /var/www/html/cache/adminmenu_*.php']);
const rawSql = (q) => compose(['exec', '-T', 'db', 'mariadb', '-uroot', '-proot', 'icms', '-N', '-B', '--raw', '-e', q]).trim();
// Protector is installed by the 2.0.4 installer but not by the 2.1 one: leave out statements on its tables when they are missing.
let hasProtector;
function sql(q) {
  if (/protector_access/.test(q)) {
    if (hasProtector === undefined) hasProtector = rawSql("SHOW TABLES LIKE 'icms_protector_access'") !== '';
    if (!hasProtector) q = q.split(';').filter((s) => !/protector_access/.test(s)).join(';');
    if (!q.trim().replace(/;/g, '').trim()) return '';
  }
  return rawSql(q);
}

// Log lines that point at module code or at its compiled templates (core/Protector noise is ignored on purpose).
function moduleLogLines() {
  return phpLog().split('\n').filter((l) => l.includes('/modules/ccenter/') || /db%3Accenter_|\/ccenter_[a-z_]+\.html/.test(l));
}

// Click and wait until the resulting navigation has really happened
// (page.waitForLoadState('load') alone resolves immediately on the page that is still loaded).
async function clickAndSettle(page, selector) {
  const navigated = page.waitForEvent('framenavigated', { timeout: 20000 }).catch(() => null);
  await page.click(selector);
  await navigated;
  await page.waitForLoadState('load');
}

// Poll until fn() returns a truthy value (used for state that is written while a redirect page is shown).
async function eventually(fn, { timeout = 10000, interval = 250 } = {}) {
  const end = Date.now() + timeout;
  let last;
  for (;;) {
    try { last = await fn(); if (last) return last; } catch (e) { last = e; }
    if (Date.now() > end) throw new Error(`condition not met within ${timeout}ms (last: ${last && last.message ? last.message : last})`);
    await new Promise((r) => setTimeout(r, interval));
  }
}

// A member without administrator rights. It gets the password hash of the administrator (same password).
function createUser(name, groupIds = [2]) {
  const uid = sql(`SELECT uid FROM icms_users WHERE uname='${name}'`);
  if (uid) return Number(uid);
  // a copy of the administrator's row (it has every column filled in) as an ordinary member
  sql(`CREATE TEMPORARY TABLE cc_new_user AS SELECT * FROM icms_users WHERE uid=1;
       UPDATE cc_new_user SET uid=(SELECT MAX(uid)+1 FROM icms_users), uname='${name}', login_name='${name}', email='${name}@example.com', level=1, user_regdate=UNIX_TIMESTAMP();
       INSERT INTO icms_users SELECT * FROM cc_new_user`);
  const id = Number(sql(`SELECT uid FROM icms_users WHERE uname='${name}'`));
  for (const g of groupIds) sql(`INSERT INTO icms_groups_users_link (groupid,uid) VALUES (${g},${id})`);
  return id;
}

async function login(page, user = cfg.admin, pass = cfg.pass) {
  await page.goto(cfg.base + '/user.php');
  await page.fill('input[name=uname]', user);
  await page.fill('input[name=pass]', pass);
  await clickAndSettle(page, 'input[type=submit][value*=ogin], button[type=submit]');
}

// Run the module update from the ImpressCMS module administration; returns the page text.
// (Template files are stored in the database, so changed templates only take effect after an update.)
async function updateModule(page, dirname = 'ccenter') {
  await page.goto(`${cfg.base}/modules/system/admin.php?fct=modulesadmin&op=update&module=${dirname}`);
  await Promise.all([page.waitForLoadState('load'), page.click('input[name=confirm_submit]')]);
  return (await page.innerText('body')).replace(/\s+/g, ' ');
}

module.exports = { createUser, clickAndSettle, eventually, updateModule, cfg, compose, phpLog, clearPhpLog, dropAdminMenuCache, sql, moduleLogLines, login };
