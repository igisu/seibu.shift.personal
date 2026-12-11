const assert = require('node:assert/strict');
const { execFileSync } = require('node:child_process');
const { chromium } = require('playwright-core');

const base = process.env.PERSONAL_TEST_URL || 'http://127.0.0.1:8766';
const socket = process.env.PERSONAL_TEST_DB_SOCKET;
assert.match(base, /^http:\/\/127\.0\.0\.1:\d+$/, 'Use a local fixture instance');
assert.ok(socket, 'Set PERSONAL_TEST_DB_SOCKET to the disposable MariaDB instance');

const sql = (statement) => execFileSync(process.env.MARIADB_BIN || 'mariadb', [
    '--no-defaults', '--protocol=socket', '--socket=' + socket, '-uroot',
    '--batch', '--raw', '--skip-column-names', 'personal_fixture', '-e', statement,
], { encoding: 'utf8' }).trim();

const latest = '9007199254740993';
const older = '9007199254740992';
const other = '9007199254740994';
const scope = '#staff-notifications';
const pathFor = (id) => '/notifications/' + id + '/read';
const snapshot = () => sql('SELECT * FROM t_staff_notifications ORDER BY notification_id');

async function login(page, user) {
    await page.goto(base + '/login');
    await page.locator('#login-id').fill(user);
    await page.locator('#login-pw').fill('fake-pw');
    await Promise.all([
        page.waitForURL(base + '/'),
        page.getByRole('button', { name: 'ログイン', exact: true }).click(),
    ]);
}

async function main() {
    const browser = await chromium.launch({ executablePath: process.env.CHROMIUM_BIN || '/usr/bin/chromium' });
    try {
        const context = await browser.newContext();
        const page = await context.newPage();
        const notifications = page.locator(scope);
        const buttons = notifications.locator('button');
        const unexpected = [];
        const runtimeErrors = [];
        page.on('request', (req) => {
            if (['xhr', 'fetch'].includes(req.resourceType())) unexpected.push(req.url());
        });
        page.on('pageerror', (error) => runtimeErrors.push(error.message));

        const initial = snapshot();
        assert.deepEqual(initial.split('\n').map((line) => line.split('\t').slice(0, 2)), [
            [older, '101'], [latest, '101'], [other, '102'], ['9007199254740995', '101'],
        ], 'Use the disposable notification fixture');
        await login(page, 'fake-a');
        assert.deepEqual(await buttons.evaluateAll((nodes) => nodes.map((b) => new URL(b.dataset.readUrl).pathname)),
            [pathFor(latest), pathFor(older)]);
        assert.equal(await notifications.locator('time').first().textContent(), '2026-12-11 09:00:00');
        assert.equal(await notifications.locator('p').first().textContent(), '2027年02月 シフトタイプ「架空シフト」のシフトが新規公開されました');
        assert.match(await notifications.locator('p').last().textContent(), /<img src=x>/);
        assert.equal(await notifications.locator('img').count(), 0);
        assert.equal(await page.locator('.main-menu + ' + scope + ' + script + .month-links').count(), 1);
        assert.ok(await page.locator('.shift-calendar').isVisible());
        assert.match(await page.locator('.shift-detail').textContent(), /架空担当/);
        await page.locator('.month-links .next').click();
        await buttons.first().waitFor();
        assert.equal(await buttons.count(), 2);
        assert.deepEqual(unexpected, []);
        assert.equal(snapshot(), initial);
        console.log('PASS TEST-011/012/021 (HOME, month, escaping, tie break, no XHR; calendar and shift detail)');

        const token = await page.locator('#loggedin-csrf').getAttribute('content');
        const headers = { 'X-CSRF-TOKEN': token, 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json' };
        const post = (id, options = {}) => context.request.post(base + pathFor(id), { headers, ...options });
        const forbidden = await post(other, { data: { staff_no: 102 } });
        const nonexistent = await post('123');
        assert.equal(forbidden.status(), 404);
        assert.equal(nonexistent.status(), 404);
        assert.deepEqual(await forbidden.json(), await nonexistent.json());
        for (const id of ['abc', '0', '9223372036854775808']) {
            assert.equal((await post(id)).status(), 400);
        }
        assert.equal((await context.request.get(base + pathFor(latest))).status(), 404);
        const badToken = await post(latest, { headers: { ...headers, 'X-CSRF-TOKEN': 'invalid' }, maxRedirects: 0 });
        assert.equal(badToken.status(), 403);
        assert.equal(snapshot(), initial);
        console.log('PASS TEST-014/019 (ownership, nonexistent, invalid ID, GET, and CSRF)');

        const one = buttons.first();
        const row = notifications.locator('[data-notification]').first();
        const retained = async () => {
            await row.locator('[data-notification-error]').waitFor({ state: 'visible' });
            assert.equal(await buttons.count(), 2);
            assert.ok(await one.isEnabled());
            assert.equal(await row.evaluate((node) => node.getAnimations().length), 0);
        };

        sql("CREATE TRIGGER test_confirmation_failure BEFORE UPDATE ON t_staff_notifications FOR EACH ROW SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='fixture write error'");
        try {
            const [failed] = await Promise.all([
                page.waitForResponse((response) => response.url().endsWith(pathFor(latest))),
                one.click(),
            ]);
            assert.equal(failed.status(), 503);
            await retained();
            assert.equal(snapshot(), initial);
        } finally {
            sql('DROP TRIGGER test_confirmation_failure');
        }

        const url = base + pathFor(latest);
        const failTransport = (route) => route.abort('failed');
        const nonJson = (route) => route.fulfill({ status: 200, contentType: 'text/html', body: '<p>invalid</p>' });
        for (const failure of [failTransport, nonJson]) {
            await page.route(url, failure);
            await one.click();
            await retained();
            await page.unroute(url, failure);
        }

        // Keep a request pending until the application aborts it.
        let timeoutRoute;
        await page.route(url, (route) => { timeoutRoute = route; });
        await one.click();
        await retained();
        await timeoutRoute.abort().catch(() => {});
        await page.unroute(url);
        assert.equal(snapshot(), initial);

        // Expire the server-side login while leaving the HOME page and its CSRF token open.
        sql('DELETE FROM t_auth_my WHERE staff_no = 101');
        await one.click();
        await retained();
        assert.ok(await row.getByRole('link', { name: 'ログイン画面へ' }).isVisible());
        assert.equal(snapshot(), initial);
        await login(page, 'fake-a');
        assert.equal(await buttons.count(), 2);
        await context.clearCookies();
        const [expired] = await Promise.all([
            page.waitForResponse((response) => response.url().endsWith(pathFor(latest))),
            one.click(),
        ]);
        assert.equal(expired.status(), 403);
        await retained();
        assert.ok(await row.getByRole('link', { name: 'ログイン画面へ' }).isVisible());
        assert.equal(snapshot(), initial);
        await row.getByRole('link', { name: 'ログイン画面へ' }).click();
        assert.equal(new URL(page.url()).pathname, '/login');
        await login(page, 'fake-a');
        assert.equal(await buttons.count(), 2);
        console.log('PASS TEST-015/020 (DB failure, transport, timeout, non-JSON, expired login and recovery)');

        // The server commits but the client loses the response. While held, a second click
        // must issue no extra request and must not start a dismissal.
        let release;
        let committed;
        const gate = new Promise((resolve) => { release = resolve; });
        const serverCommit = new Promise((resolve) => { committed = resolve; });
        let requests = 0;
        const loseResponse = async (route) => {
            requests++;
            const response = await route.fetch();
            committed(response.status());
            await gate;
            await route.abort();
        };
        await page.route(url, loseResponse);
        await page.evaluate(() => { window.navigationSentinel = true; });
        await one.click();
        try {
            assert.equal(await serverCommit, 200);
            assert.ok(await one.isDisabled());
            await one.dispatchEvent('click');
            assert.equal(requests, 1);
            assert.equal(await buttons.count(), 2);
            assert.equal(await row.evaluate((node) => node.getAnimations().length), 0);
        } finally {
            release();
        }
        await retained();
        await page.unroute(url, loseResponse);
        const afterCommit = snapshot();
        const beforeRows = initial.split('\n').map((line) => line.split('\t'));
        const afterRows = afterCommit.split('\n').map((line) => line.split('\t'));
        assert.notEqual(afterRows[1][4], 'NULL');
        assert.equal(afterRows[1][4], afterRows[1][7]);
        assert.equal(afterRows[1][8], '架空スタッフA');
        beforeRows[1][4] = afterRows[1][4];
        beforeRows[1][7] = afterRows[1][7];
        beforeRows[1][8] = afterRows[1][8];
        assert.deepEqual(afterRows, beforeRows);

        await page.evaluate(() => {
            const animate = Element.prototype.animate;
            Element.prototype.animate = function (...args) {
                const animation = animate.apply(this, args);
                if (this.matches('[data-notification]')) {
                    window.dismissal = animation;
                    animation.pause();
                    animation.currentTime = 150;
                }
                return animation;
            };
        });
        const sibling = notifications.locator('[data-notification]').last();
        const before = await sibling.boundingBox();
        await one.click();
        await page.waitForFunction(() => Boolean(window.dismissal));
        assert.equal(await page.evaluate(() => window.dismissal.effect.getTiming().duration), 300);
        const mid = await row.evaluate((node) => {
            const css = getComputedStyle(node);
            return { opacity: Number(css.opacity), y: new DOMMatrix(css.transform).m42 };
        });
        assert.ok(mid.opacity > 0 && mid.opacity < 1 && mid.y < 0);
        assert.ok((await sibling.boundingBox()).y < before.y);
        await page.evaluate(() => window.dismissal.finish());
        await page.waitForFunction(() => document.querySelectorAll('[data-notification]').length === 1);
        assert.equal(snapshot(), afterCommit);
        assert.equal(await page.evaluate(() => window.navigationSentinel), true);

        await page.emulateMedia({ reducedMotion: 'reduce' });
        await buttons.first().click();
        await notifications.waitFor({ state: 'hidden' });
        assert.equal(await page.evaluate(() => window.navigationSentinel), true);
        await page.reload();
        assert.equal(await notifications.count(), 0);
        await page.goto(base + '/logout');
        await login(page, 'fake-a');
        assert.equal(await notifications.count(), 0);
        const second = await browser.newPage();
        await login(second, 'fake-b');
        assert.equal(await second.locator(scope + ' button').count(), 1);
        assert.match(await second.locator(scope).textContent(), /別スタッフ用/);
        await second.close();
        console.log('PASS TEST-013/017/019/021/022 (DB commit before animation, exact BIGINT, retry audit, no reload; separate staff)');

        await page.locator('.btn-mysetting').click();
        assert.match(await page.locator('#content').textContent(), /架空担当/);
        await page.goto(base + '/holiday');
        assert.equal(await page.locator('#holiday-index').count(), 1);
        await page.goto(base + '/holiday/add');
        const holiday = page.locator('button.request-state.can-request').first();
        for (const message of ['希望休の申請に成功しました', '希望休申請を取り下げました']) {
            const [response] = await Promise.all([
                page.waitForResponse((res) => res.url().includes('/api/holiday/')),
                holiday.click(),
            ]);
            assert.equal(response.status(), 200);
            assert.equal((await response.json()).header.result, true);
            await page.waitForFunction((text) => document.querySelector('#holiday-result').textContent.includes(text), message);
        }
        assert.deepEqual(runtimeErrors, []);
        console.log('PASS Personal regression (login, logout, settings, holiday request and withdrawal)');
    } finally {
        await browser.close();
    }
}

main().catch((error) => {
    console.error(error);
    process.exitCode = 1;
});
