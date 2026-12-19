'use strict';

// Run only against an isolated test database. No redirects or external URLs.
const assert = require('node:assert/strict');
const { randomUUID } = require('node:crypto');
const root = process.argv[2] || '';
const reviewerEmail = process.env.TEST_REVIEWER_EMAIL;
const reviewerPassword = process.env.TEST_REVIEWER_PASSWORD;

function session() {
  let cookie = '';
  let token;

  async function request(path, fields, status) {
    const method = fields ? 'POST' : 'GET';
    const label = `${method} api/${path}`;
    const headers = { Accept: 'application/json' };
    if (cookie) headers.Cookie = cookie;
    if (fields) assert.ok(token, 'Missing form token');
    const response = await fetch(root + 'api/' + path, {
      method, headers, redirect: 'error', signal: AbortSignal.timeout(10000),
      body: fields ? new URLSearchParams({ ...fields, token }) : undefined,
    });
    for (const value of response.headers.getSetCookie()) {
      if (value.startsWith('empty_place=')) cookie = value.split(';')[0];
    }
    assert.equal(response.status, status, `${label} returned HTTP ${response.status}, expected ${status}`);
    const result = await response.json().catch(() => { throw new Error(`${label} did not return JSON`); });
    assert.equal(result.ok, status === 200, label);
    if ('token' in result) token = result.token;
    return result.data;
  }

  return {
    get: (path, status = 200) => request(path, null, status),
    post: (path, fields) => request(path, fields, 200),
    async login(email, password, nickname) {
      await this.get('login.php');
      if (nickname) {
        await this.post('login.php?signup=1', { email, password, nickname });
      } else {
        await this.post('login.php', { email, password });
      }
      assert.ok((await this.get('account.php')).email === email, 'Unexpected signed-in account');
    },
    async logout() {
      await this.post('account.php', { action: 'logout' });
      await this.get('account.php', 401);
    },
  };
}

async function run() {
  const address = /^http:\/\/127\.0\.0\.1:([1-9]\d{0,4})\/$/.exec(root);
  if (!address || Number(address[1]) > 65535) {
    throw new Error('Use a disposable local server at http://127.0.0.1:PORT/');
  }
  if (!reviewerEmail || !reviewerPassword) {
    throw new Error('Set TEST_REVIEWER_EMAIL and TEST_REVIEWER_PASSWORD for a test reviewer');
  }

  const reviewer = session(), author = session(), reader = session();
  const tag = randomUUID();
  const email = `writer-${tag}@example.test`;
  const password = randomUUID();
  await reviewer.login(reviewerEmail, reviewerPassword);
  await reviewer.get('admin.php');
  await author.login(email, password, 'Test author');
  await author.logout();
  await author.login(email, password);
  await reader.login(`reader-${tag}@example.test`, randomUUID(), 'Test reader');
  await reader.get('admin.php', 403);
  console.log('PASS registration, login, session separation and reviewer permissions');

  const [theme] = (await author.get('write.php')).themes;
  assert.ok(theme, 'Import at least one theme before testing');
  const story = {
    title: `D4 ${tag}`, theme_id: theme.theme_id, before_text: '桌上的杯子',
    changed_text: `静静地 ${tag}`, remains_text: '窗边的光',
    object_status: 'kept', memory_source: 'experienced', anonymous_display: '1',
  };
  await author.post('write.php', { ...story, intent: 'draft' });
  const [draft] = (await author.get('my-archive.php')).stories;
  assert.equal(draft.title, story.title);
  assert.equal(draft.visibility, 'private');
  const id = draft.memory_id;
  const query = `?s=${id}`;
  const detail = 'story.php' + query;
  const search = 'explore.php?' + new URLSearchParams({
    q: story.changed_text, theme: theme.name, status: story.object_status,
  });
  await reader.get(detail, 404);
  await reviewer.get(detail, 404);
  await session().get(detail, 404);
  assert.equal((await reader.get(search)).count, 0);
  await author.post('write.php' + query, { ...story, intent: 'review' });
  await reader.get(detail, 404);
  assert.equal((await reviewer.get(detail)).story.visibility, 'in_review');
  console.log('PASS private drafts and review submission');

  async function approve() {
    const { queue } = await reviewer.get('admin.php');
    assert.ok(queue.some(item => item.memory_id === id), 'Story missing from review queue');
    await reviewer.post('admin.php', { id, action: 'approve' });
    const published = await session().get(detail);
    assert.equal(published.story.visibility, 'public');
    assert.equal(published.story.display_name, 'Anonymous member');
    assert.ok(!('author_id' in published.story));
    return published;
  }
  await approve();
  const results = await session().get(search);
  assert.equal(results.count, 1);
  assert.equal(results.stories[0].memory_id, id);
  await reader.post(detail, { action: 'save' });
  assert.equal((await reader.get('saved.php')).saved[0].title, story.title);
  console.log('PASS publication, anonymous reading, full-text search, filters and bookmarks');

  const note = 'We found the cup again.';
  await author.post('notes.php' + query, { note_text: note, memory_source: 'family' });
  await reader.get(detail, 404);
  assert.equal((await reader.get('saved.php')).saved[0].title, null);
  assert.equal((await approve()).notes[0].note_text, note);
  await reader.post('saved.php', { memory_id: id });
  assert.equal((await reader.get('saved.php')).saved.length, 0);
  console.log('PASS notes, second review and bookmark privacy');

  await author.post('my-archive.php', { memory_id: id, action: 'withdraw' });
  await session().get(detail, 404);
  await author.post('my-archive.php', { memory_id: id, action: 'delete' });
  await author.get(detail, 404);
  await author.logout();
  await reader.logout();
  await reviewer.logout();
  console.log('PASS withdrawal, deletion and logout');
}

run().catch(error => {
  console.error('FAIL', error.message);
  process.exitCode = 1;
});
